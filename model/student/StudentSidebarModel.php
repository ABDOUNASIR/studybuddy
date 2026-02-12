<?php
// model/student/StudentSidebarModel.php

class StudentSidebarModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getSidebarData($studentId) {
        $data = [
            'counts' => [
                'upcoming' => 0,
                'messages' => 0,
                'notifications' => 0,
                'favorites' => 0
            ],
            'activity' => [
                'weekly_sessions' => 0
            ]
        ];

        try {
            // 1. Sessions à venir (Confirmées et futures)
            $stmt = $this->db->prepare("
                SELECT COUNT(*) FROM bookings 
                WHERE student_id = ? AND status = 'confirmed' 
                AND CONCAT(session_date, ' ', start_time) >= NOW()
            ");
            $stmt->execute([$studentId]);
            $data['counts']['upcoming'] = $stmt->fetchColumn();

            // 2. Messages non lus
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM messages WHERE recipient_id = ? AND is_read = 0");
            $stmt->execute([$studentId]);
            $data['counts']['messages'] = $stmt->fetchColumn();

            // 3. Notifications non lues
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
            $stmt->execute([$studentId]);
            $data['counts']['notifications'] = $stmt->fetchColumn();

            // 4. Nombre de favoris
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM favorites WHERE student_id = ?");
            $stmt->execute([$studentId]);
            $data['counts']['favorites'] = $stmt->fetchColumn();

            // 5. Activité (Sessions cette semaine)
            $stmt = $this->db->prepare("
                SELECT COUNT(*) FROM bookings 
                WHERE student_id = ? AND status IN ('confirmed', 'completed')
                AND YEARWEEK(session_date, 1) = YEARWEEK(CURDATE(), 1)
            ");
            $stmt->execute([$studentId]);
            $data['activity']['weekly_sessions'] = $stmt->fetchColumn();

        } catch (Exception $e) {
            error_log("Erreur Sidebar Etudiant : " . $e->getMessage());
        }

        return $data;
    }
}
?>