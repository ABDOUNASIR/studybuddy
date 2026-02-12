<?php
class StudentMentorProfileModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    /**
     * Récupère toutes les informations publiques d'un mentor
     */
    public function getMentorProfile($mentorId, $studentId) {
        // 1. Informations principales, Statistiques et Statut Favori
        $sql = "SELECT 
                    u.id, u.first_name, u.last_name, u.university, u.field_of_study, u.year_of_study,
                    u.avatar, u.bio, u.teaching_approach, u.city, u.country,
                    -- Statistiques Bénévolat
                    COALESCE(vs.total_sessions, 0) as total_sessions, 
                    COALESCE(vs.total_hours, 0) as total_hours, 
                    COALESCE(vs.total_students_helped, 0) as total_students_helped, 
                    COALESCE(vs.average_rating, 0) as average_rating,
                    -- Vérification si favori pour l'étudiant connecté
                    (SELECT COUNT(*) FROM favorites WHERE student_id = :sid AND mentor_id = u.id) as is_favorite,
                    -- Liste des matières concaténées
                    GROUP_CONCAT(DISTINCT s.name SEPARATOR ', ') as subjects_list
                FROM users u
                LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
                LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
                LEFT JOIN subjects s ON ms.subject_id = s.id
                WHERE u.id = :mid AND u.role = 'mentor' AND u.is_active = 1
                GROUP BY u.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':mid' => $mentorId, ':sid' => $studentId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si le mentor n'existe pas ou n'est pas actif
        if (!$profile) return null;

        // 2. Récupérer les Badges
        $stmtBadges = $this->db->prepare("
            SELECT b.name, b.icon, b.description, b.color 
            FROM user_badges ub 
            JOIN badges b ON ub.badge_id = b.id 
            WHERE ub.user_id = ? 
            ORDER BY ub.awarded_at DESC
        ");
        $stmtBadges->execute([$mentorId]);
        $profile['badges'] = $stmtBadges->fetchAll(PDO::FETCH_ASSOC);

        // 3. Récupérer les Avis (Commentaires + Notes)
        $stmtReviews = $this->db->prepare("
            SELECT r.rating, r.comment, r.created_at, 
                   u.first_name, u.last_name, u.avatar 
            FROM reviews r
            JOIN users u ON r.author_id = u.id
            JOIN bookings b ON r.booking_id = b.id
            WHERE b.mentor_id = ? AND r.is_approved = 1
            ORDER BY r.created_at DESC
            LIMIT 10 -- On limite les avis affichés pour la performance
        ");
        $stmtReviews->execute([$mentorId]);
        $profile['reviews'] = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);

        // 4. Récupérer les Disponibilités actives
        $stmtAvail = $this->db->prepare("
            SELECT day_of_week, start_time, end_time, availability_type, specific_date, modality 
            FROM availabilities 
            WHERE user_id = ? AND is_active = 1
            ORDER BY FIELD(day_of_week, 'monday','tuesday','wednesday','thursday','friday','saturday','sunday'), start_time
        ");
        $stmtAvail->execute([$mentorId]);
        $profile['availabilities'] = $stmtAvail->fetchAll(PDO::FETCH_ASSOC);

        return $profile;
    }

    /**
     * Ajoute ou retire un mentor des favoris
     * Retourne true si ajouté, false si retiré
     */
    public function toggleFavorite($studentId, $mentorId) {
        // Vérifier si la relation existe déjà
        $check = $this->db->prepare("SELECT id FROM favorites WHERE student_id = ? AND mentor_id = ?");
        $check->execute([$studentId, $mentorId]);
        
        if ($check->fetch()) {
            // Si existe, on supprime (Retirer des favoris)
            $del = $this->db->prepare("DELETE FROM favorites WHERE student_id = ? AND mentor_id = ?");
            $del->execute([$studentId, $mentorId]);
            return false; 
        } else {
            // Si n'existe pas, on crée (Ajouter aux favoris)
            $ins = $this->db->prepare("INSERT INTO favorites (student_id, mentor_id, created_at) VALUES (?, ?, NOW())");
            $ins->execute([$studentId, $mentorId]);
            return true; 
        }
    }

    /**
     * Soumettre un signalement contre un mentor
     */
    public function submitReport($reporterId, $reportedId, $type, $description) {
        $sql = "INSERT INTO reports (reporter_id, reported_user_id, report_type, title, description, status, created_at) 
                VALUES (?, ?, ?, 'Signalement Profil', ?, 'pending', NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$reporterId, $reportedId, $type, $description]);
    }

    /**
     * Soumettre un avis et une note
     * Vérifie d'abord qu'une session a bien été complétée entre les deux
     */
    public function submitReview($studentId, $mentorId, $rating, $comment) {
        // 1. Trouver la dernière session terminée (completed) pour lier l'avis
        $stmtBooking = $this->db->prepare("
            SELECT id FROM bookings 
            WHERE student_id = ? AND mentor_id = ? AND status = 'completed' 
            ORDER BY session_date DESC 
            LIMIT 1
        ");
        $stmtBooking->execute([$studentId, $mentorId]);
        $bookingId = $stmtBooking->fetchColumn();

        if (!$bookingId) {
            throw new Exception("Vous ne pouvez noter ce mentor que si vous avez terminé une session avec lui.");
        }

        // 2. Vérifier si un avis existe déjà pour cette session
        $checkReview = $this->db->prepare("SELECT id FROM reviews WHERE booking_id = ? AND author_id = ?");
        $checkReview->execute([$bookingId, $studentId]);
        if ($checkReview->fetch()) {
            throw new Exception("Vous avez déjà laissé un avis pour votre dernière session.");
        }

        // 3. Insérer l'avis
        $sql = "INSERT INTO reviews (booking_id, author_id, author_role, rating, comment, is_approved, created_at) 
                VALUES (?, ?, 'student', ?, ?, 1, NOW())"; 
        // Note: is_approved = 1 par défaut pour l'instant, ou 0 si vous avez un système de modération
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$bookingId, $studentId, $rating, $comment]);
    }
}
?>