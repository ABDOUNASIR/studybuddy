<?php
class SearchMentorModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function searchMentors($filters = []) {
        $sql = "
            SELECT 
                u.id, u.first_name, u.last_name, u.university, u.avatar, u.bio,
                vs.total_hours, vs.total_students_helped, vs.average_rating,
                GROUP_CONCAT(DISTINCT s.name) as subjects_list,
                GROUP_CONCAT(DISTINCT ms.expertise_level) as levels_list
            FROM users u
            JOIN mentor_subjects ms ON u.id = ms.user_id
            JOIN subjects s ON ms.subject_id = s.id
            LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
            WHERE u.role = 'mentor' AND u.is_verified = 1 AND u.is_active = 1
        ";

        $params = [];

        // Filtre Recherche textuelle
        if (!empty($filters['search'])) {
            $sql .= " AND (u.first_name LIKE :search OR u.last_name LIKE :search OR u.university LIKE :search OR s.name LIKE :search)";
            $params[':search'] = "%" . $filters['search'] . "%";
        }

        // Filtre Matière
        if (!empty($filters['subject'])) {
            // Note: 'subject' peut être un ID ou un slug (ex: 'maths')
            // Ici on simplifie en cherchant par nom partiel si c'est un texte
            $sql .= " AND s.name LIKE :subject";
            $params[':subject'] = "%" . $filters['subject'] . "%";
        }

        // Filtre Expertise
        if (!empty($filters['expertise']) && is_array($filters['expertise'])) {
            // ['beginner', 'expert'] -> "'beginner','expert'"
            $levels = implode("','", $filters['expertise']);
            $sql .= " AND ms.expertise_level IN ('$levels')"; 
        }

        // Filtre Note Min
        if (!empty($filters['rating']) && $filters['rating'] > 0) {
            $sql .= " AND vs.average_rating >= :rating";
            $params[':rating'] = $filters['rating'];
        }

        $sql .= " GROUP BY u.id";

        // Filtre Disponibilité (Plus complexe, nécessite sous-requête ou post-traitement)
        // Ici, on récupère les dispos dans une étape suivante pour chaque mentor trouvé
        
        // Tri
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'rating': $sql .= " ORDER BY vs.average_rating DESC"; break;
                case 'experience': $sql .= " ORDER BY vs.total_hours DESC"; break;
                default: $sql .= " ORDER BY vs.total_sessions DESC"; // Pertinence par défaut
            }
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Enrichir avec les disponibilités pour chaque mentor
        foreach ($mentors as &$mentor) {
            $mentor['availabilities'] = $this->getMentorAvailabilities($mentor['id']);
        }

        return $mentors;
    }

    private function getMentorAvailabilities($mentorId) {
        // Récupère les créneaux actifs
        $sql = "SELECT id, day_of_week, start_time, end_time, availability_type, specific_date, modality 
            FROM availabilities 
            WHERE user_id = ? AND is_active = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSubjectsList() {
        $stmt = $this->db->query("SELECT id, name, category FROM subjects ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>