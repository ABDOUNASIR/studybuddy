<?php
// model/DashboardModel.php

class DashboardModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // 1. Récupérer les statistiques globales de l'étudiant
    public function getStudentStats($studentId) {
        $stats = [];

        // Sessions à venir
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE student_id = ? AND status IN ('confirmed', 'pending') AND session_date >= CURDATE()");
        $stmt->execute([$studentId]);
        $stats['upcoming'] = $stmt->fetchColumn();

        // Sessions ce mois-ci
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE student_id = ? AND MONTH(session_date) = MONTH(CURRENT_DATE()) AND YEAR(session_date) = YEAR(CURRENT_DATE())");
        $stmt->execute([$studentId]);
        $stats['monthly'] = $stmt->fetchColumn();

        // Mentors favoris
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM favorites WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $stats['favorites'] = $stmt->fetchColumn();

        // Heures d'aide reçues (Total des sessions terminées)
        $stmt = $this->db->prepare("SELECT SUM(duration_minutes) FROM bookings WHERE student_id = ? AND status = 'completed'");
        $stmt->execute([$studentId]);
        $minutes = $stmt->fetchColumn() ?: 0;
        $stats['hours'] = round($minutes / 60, 1);

        return $stats;
    }

    // 2. Récupérer les prochaines sessions
    public function getUpcomingSessions($studentId, $limit = 5) {
        $sql = "SELECT 
                    b.id, b.session_date, b.start_time, b.duration_minutes, 
                    b.meeting_link, b.status,
                    s.name as subject_name,
                    u.first_name as mentor_first_name, u.last_name as mentor_last_name, u.avatar
                FROM bookings b
                JOIN users u ON b.mentor_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.student_id = :sid 
                AND b.session_date >= CURDATE()
                AND b.status IN ('confirmed', 'pending')
                ORDER BY b.session_date ASC, b.start_time ASC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':sid', $studentId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Récupérer les notifications non lues
    public function getNotifications($userId) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>