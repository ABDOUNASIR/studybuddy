<?php
class StudentHistoryModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getStats($studentId) {
        $stats = [
            'total_sessions' => 0,
            'total_hours' => 0,
            'avg_rating' => 0,
            'unique_mentors' => 0
        ];

        // Sessions terminées
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE student_id = ? AND status = 'completed'");
        $stmt->execute([$studentId]);
        $stats['total_sessions'] = $stmt->fetchColumn();

        // Heures totales
        $stmt = $this->db->prepare("SELECT SUM(duration_minutes) FROM bookings WHERE student_id = ? AND status = 'completed'");
        $stmt->execute([$studentId]);
        $minutes = $stmt->fetchColumn() ?: 0;
        $stats['total_hours'] = round($minutes / 60, 1);

        // Note moyenne donnée par l'étudiant
        $stmt = $this->db->prepare("SELECT AVG(rating) FROM reviews WHERE author_id = ? AND author_role = 'student'");
        $stmt->execute([$studentId]);
        $avg = $stmt->fetchColumn();
        $stats['avg_rating'] = $avg ? round($avg, 1) : 'N/A';

        // Mentors différents
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT mentor_id) FROM bookings WHERE student_id = ? AND status = 'completed'");
        $stmt->execute([$studentId]);
        $stats['unique_mentors'] = $stmt->fetchColumn();

        return $stats;
    }

    public function getHistory($studentId, $filters, $offset = 0, $limit = 10) {
        $sql = "SELECT 
                    b.id, b.session_date, b.start_time, b.duration_minutes, b.status, 
                    b.objectives, b.modality, b.meeting_link,
                    u.first_name as mentor_first_name, u.last_name as mentor_last_name, u.avatar,
                    s.name as subject_name,
                    r.rating, r.comment
                FROM bookings b
                JOIN users u ON b.mentor_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                LEFT JOIN reviews r ON b.id = r.booking_id AND r.author_role = 'student'
                WHERE b.student_id = :sid 
                -- On exclut les demandes en attente ou futures confirmées (c'est l'historique)
                AND (b.status IN ('completed', 'cancelled', 'rejected', 'no_show') OR (b.status = 'confirmed' AND b.session_date < CURDATE()))
        ";

        $params = [':sid' => $studentId];

        // --- FILTRES ---
        
        // Période
        if (!empty($filters['period'])) {
            switch ($filters['period']) {
                case 'month': $sql .= " AND b.session_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)"; break;
                case '3months': $sql .= " AND b.session_date >= DATE_SUB(NOW(), INTERVAL 3 MONTH)"; break;
                case 'year': $sql .= " AND b.session_date >= DATE_SUB(NOW(), INTERVAL 1 YEAR)"; break;
            }
        }

        // Matière
        if (!empty($filters['subject'])) {
            $sql .= " AND s.name LIKE :subject";
            $params[':subject'] = '%' . $filters['subject'] . '%';
        }

        // Statut
        if (!empty($filters['status'])) {
            $sql .= " AND b.status = :status";
            $params[':status'] = $filters['status'];
        }

        // Note
        if (!empty($filters['rating']) && $filters['rating'] > 0) {
            $sql .= " AND r.rating >= :rating";
            $params[':rating'] = $filters['rating'];
        }

        // Type (En ligne / Présentiel)
        if (!empty($filters['type'])) {
            $sql .= " AND b.modality = :modality";
            $params[':modality'] = $filters['type'];
        }

        // Tri
        $sort = $filters['sort'] ?? 'recent';
        switch ($sort) {
            case 'oldest': $sql .= " ORDER BY b.session_date ASC"; break;
            case 'rating': $sql .= " ORDER BY r.rating DESC"; break;
            case 'duration': $sql .= " ORDER BY b.duration_minutes DESC"; break;
            default: $sql .= " ORDER BY b.session_date DESC, b.start_time DESC";
        }

        $sql .= " LIMIT :limit OFFSET :offset";
        
        // PDO bindParam pour limit/offset
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) $stmt->bindValue($key, $val);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSessionDetails($sessionId) {
        $sql = "SELECT b.*, u.first_name, u.last_name, s.name as subject_name, r.rating, r.comment
                FROM bookings b
                JOIN users u ON b.mentor_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                LEFT JOIN reviews r ON b.id = r.booking_id AND r.author_role = 'student'
                WHERE b.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$sessionId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>