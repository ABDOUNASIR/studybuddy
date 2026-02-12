<?php
class MentorRequestsModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getStats($mentorId) {
        $stats = [
            'pending' => 0,
            'weekly_accepted' => 0,
            'acceptance_rate' => 100,
            'avg_delay' => '2h'
        ];

        // En attente
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'pending'");
        $stmt->execute([$mentorId]);
        $stats['pending'] = $stmt->fetchColumn();

        // Acceptées cette semaine
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'confirmed' AND YEARWEEK(updated_at, 1) = YEARWEEK(NOW(), 1)");
        $stmt->execute([$mentorId]);
        $stats['weekly_accepted'] = $stmt->fetchColumn();

        // Taux d'acceptation
        $stmt = $this->db->prepare("SELECT status FROM bookings WHERE mentor_id = ? AND status IN ('confirmed', 'rejected')");
        $stmt->execute([$mentorId]);
        $all = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if (count($all) > 0) {
            $confirmed = count(array_filter($all, fn($s) => $s === 'confirmed'));
            $stats['acceptance_rate'] = round(($confirmed / count($all)) * 100);
        }

        return $stats;
    }

    public function getPendingRequests($mentorId) {
        $sql = "SELECT 
                    b.id, u.id as student_id, u.first_name, u.last_name, u.avatar, 
                    s.name as subject, b.description as message, 
                    b.session_date, b.start_time, b.end_time, b.modality,
                    b.created_at, 'Débutant' as level_label 
                FROM bookings b
                JOIN users u ON b.student_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status = 'pending'
                ORDER BY b.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRequestHistory($mentorId) {
        $sql = "SELECT 
                    b.id, u.first_name, u.last_name, u.avatar, 
                    s.name as subject, b.status, b.updated_at
                FROM bookings b
                JOIN users u ON b.student_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status IN ('confirmed', 'rejected', 'completed')
                ORDER BY b.updated_at DESC LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentProfile($studentId) {
        $stmt = $this->db->prepare("SELECT first_name, last_name, avatar, university, field_of_study, bio FROM users WHERE id = ?");
        $stmt->execute([$studentId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateRequest($requestId, $mentorId, $status) {
        $stmt = $this->db->prepare("UPDATE bookings SET status = ?, updated_at = NOW() WHERE id = ? AND mentor_id = ?");
        return $stmt->execute([$status, $requestId, $mentorId]);
    }
}
?>