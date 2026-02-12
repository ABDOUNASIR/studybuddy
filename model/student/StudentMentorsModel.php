<?php
class StudentMentorsModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function searchMentors($filters = [], $offset = 0, $limit = 12) {
        $sql = "SELECT 
                    u.id, u.first_name, u.last_name, u.university, u.avatar, u.bio,
                    vs.total_hours, vs.total_students_helped, vs.average_rating,
                    -- Vérification si favori
                    (SELECT COUNT(*) FROM favorites f WHERE f.student_id = :sid AND f.mentor_id = u.id) as is_favorite,
                    -- Matières
                    GROUP_CONCAT(DISTINCT s.name) as subjects_list,
                    -- Statut (Online si connecté récemment)
                    CASE WHEN u.last_login_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE) THEN 'online' ELSE 'offline' END as status
                FROM users u
                JOIN mentor_subjects ms ON u.id = ms.user_id
                JOIN subjects s ON ms.subject_id = s.id
                LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
                WHERE u.role = 'mentor' AND u.is_verified = 1 AND u.is_active = 1";

        $params = [':sid' => $filters['student_id']];

        // --- FILTRES ---
        if (!empty($filters['search'])) {
            $sql .= " AND (u.first_name LIKE :search OR u.last_name LIKE :search OR s.name LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['subject'])) {
            $sql .= " AND s.name LIKE :subject";
            $params[':subject'] = '%' . $filters['subject'] . '%';
        }
        if (!empty($filters['university'])) {
            $sql .= " AND u.university LIKE :uni";
            $params[':uni'] = '%' . $filters['university'] . '%';
        }
        if (!empty($filters['rating'])) {
            $sql .= " AND vs.average_rating >= :rating";
            $params[':rating'] = $filters['rating'];
        }
        // Filtre disponibilité (simple: a des créneaux actifs)
        if (!empty($filters['availability']) && $filters['availability'] === 'available') {
            $sql .= " AND EXISTS (SELECT 1 FROM availabilities a WHERE a.user_id = u.id AND a.is_active = 1)";
        }

        $sql .= " GROUP BY u.id";

        // --- TRI ---
        $sort = $filters['sort'] ?? 'relevance';
        switch ($sort) {
            case 'rating': $sql .= " ORDER BY vs.average_rating DESC"; break;
            case 'experience': $sql .= " ORDER BY vs.total_hours DESC"; break;
            case 'recent': $sql .= " ORDER BY u.created_at DESC"; break;
            default: $sql .= " ORDER BY vs.total_students_helped DESC"; // Pertinence par défaut
        }

        $sql .= " LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) $stmt->bindValue($key, $val);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        $mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Enrichir avec 2 prochaines disponibilités pour chaque mentor
        foreach ($mentors as &$m) {
            $m['next_slots'] = $this->getNextSlots($m['id']);
        }

        return $mentors;
    }

    private function getNextSlots($mentorId) {
        $stmt = $this->db->prepare("SELECT day_of_week, start_time, end_time, availability_type, specific_date 
                                    FROM availabilities WHERE user_id = ? AND is_active = 1 LIMIT 2");
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMentorDetails($mentorId) {
        $sql = "SELECT u.first_name, u.last_name, u.university, u.bio, u.avatar,
                       vs.total_hours, vs.total_students_helped, vs.average_rating
                FROM users u 
                LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
                WHERE u.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function toggleFavorite($studentId, $mentorId) {
        // Vérifier si existe
        $check = $this->db->prepare("SELECT id FROM favorites WHERE student_id = ? AND mentor_id = ?");
        $check->execute([$studentId, $mentorId]);
        if ($check->fetch()) {
            $this->db->prepare("DELETE FROM favorites WHERE student_id = ? AND mentor_id = ?")->execute([$studentId, $mentorId]);
            return 'removed';
        } else {
            $this->db->prepare("INSERT INTO favorites (student_id, mentor_id) VALUES (?, ?)")->execute([$studentId, $mentorId]);
            return 'added';
        }
    }

    public function getGlobalStats() {
        return [
            'active_mentors' => $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'mentor' AND is_active = 1")->fetchColumn(),
            'subjects_count' => $this->db->query("SELECT COUNT(*) FROM subjects")->fetchColumn(),
            'avg_rating' => $this->db->query("SELECT AVG(average_rating) FROM volunteer_stats")->fetchColumn(),
            'online_now' => $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'mentor' AND last_login_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)")->fetchColumn()
        ];
    }
}
?>