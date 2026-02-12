<?php
class AdminDashboardModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getStats() {
        $stats = [];
        
        // Total Users
        $stats['users_total'] = $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        
        // Mentors en attente de validation
        $stats['pending_mentors'] = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND is_verified = 1")->fetchColumn();
        
        // Sessions réalisées ce mois
        $stats['sessions_month'] = $this->db->query("SELECT COUNT(*) FROM bookings WHERE status = 'completed' AND MONTH(session_date) = MONTH(CURDATE())")->fetchColumn();
        
        // Signalements ouverts
        $stats['open_reports'] = $this->db->query("SELECT COUNT(*) FROM reports WHERE status = 'pending'")->fetchColumn();

        return $stats;
    }

    public function getRecentUsers() {
        return $this->db->query("SELECT id, first_name, last_name, role, created_at, is_verified FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentReports() {
        $sql = "SELECT r.id, r.title, r.created_at, u.first_name, u.last_name 
                FROM reports r 
                JOIN users u ON r.reporter_id = u.id 
                WHERE r.status = 'pending' 
                ORDER BY r.created_at DESC LIMIT 5";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>