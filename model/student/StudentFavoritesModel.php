<?php
// model/student/StudentFavoritesModel.php

class StudentFavoritesModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getFavorites($studentId, $filters = []) {
        $sql = "SELECT 
                    f.id as favorite_id, f.notes,
                    u.id, u.first_name, u.last_name, u.university, u.avatar,
                    vs.total_hours, vs.total_students_helped, vs.average_rating,
                    -- Statut : On vérifie s'il a une session en cours ou s'il est actif récemment (exemple simple)
                    CASE 
                        WHEN u.last_login_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE) THEN 'online'
                        ELSE 'offline'
                    END as status,
                    -- Matières
                    GROUP_CONCAT(DISTINCT s.name) as subjects_list,
                    -- Dernière session
                    (SELECT MAX(b.session_date) FROM bookings b WHERE b.mentor_id = u.id AND b.student_id = f.student_id AND b.status = 'completed') as last_session_date
                FROM favorites f
                JOIN users u ON f.mentor_id = u.id
                LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
                LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
                LEFT JOIN subjects s ON ms.subject_id = s.id
                WHERE f.student_id = :sid
                GROUP BY u.id";

        // Filtres (Optionnel, à enrichir selon besoin)
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'rating': $sql .= " ORDER BY vs.average_rating DESC"; break;
                case 'sessions': $sql .= " ORDER BY vs.total_sessions DESC"; break;
                case 'name': $sql .= " ORDER BY u.last_name ASC"; break;
                default: $sql .= " ORDER BY f.created_at DESC";
            }
        } else {
            $sql .= " ORDER BY f.created_at DESC";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':sid', $studentId, PDO::PARAM_INT);
        $stmt->execute();
        $mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Enrichir avec disponibilités
        foreach ($mentors as &$m) {
            $m['availabilities'] = $this->getAvailabilities($m['id']);
            // Calcul isAvailable (si au moins 1 créneau actif)
            $m['isAvailable'] = count($m['availabilities']) > 0;
        }

        return $mentors;
    }

    private function getAvailabilities($mentorId) {
        $stmt = $this->db->prepare("SELECT day_of_week, start_time, end_time, availability_type, specific_date 
                                    FROM availabilities WHERE user_id = ? AND is_active = 1 LIMIT 3");
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function removeFavorite($studentId, $mentorId) {
        $stmt = $this->db->prepare("DELETE FROM favorites WHERE student_id = ? AND mentor_id = ?");
        return $stmt->execute([$studentId, $mentorId]);
    }

    public function getStats($studentId) {
        // Stats globales pour le header
        $stats = [
            'total' => 0,
            'online' => 0,
            'sessions_count' => 0,
            'avg_rating' => 0
        ];

        // Total favoris
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM favorites WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $stats['total'] = $stmt->fetchColumn();

        // En ligne (ceux connectés récemment)
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT f.mentor_id) FROM favorites f JOIN users u ON f.mentor_id = u.id WHERE f.student_id = ? AND u.last_login_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
        $stmt->execute([$studentId]);
        $stats['online'] = $stmt->fetchColumn();

        // Sessions avec ces mentors
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings b JOIN favorites f ON b.mentor_id = f.mentor_id WHERE b.student_id = ? AND f.student_id = ? AND b.status = 'completed'");
        $stmt->execute([$studentId, $studentId]);
        $stats['sessions_count'] = $stmt->fetchColumn();

        // Note moyenne donnée à ces mentors
        $stmt = $this->db->prepare("SELECT AVG(rating) FROM reviews r JOIN favorites f ON r.booking_id IN (SELECT id FROM bookings WHERE mentor_id = f.mentor_id) WHERE f.student_id = ?");
        $stmt->execute([$studentId]);
        $avg = $stmt->fetchColumn();
        $stats['avg_rating'] = $avg ? round($avg, 1) : 'N/A';

        return $stats;
    }
}
?>