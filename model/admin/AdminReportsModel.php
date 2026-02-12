<?php
class AdminReportsModel {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function getReports() {
        $sql = "SELECT r.*, u1.first_name as reporter, u2.first_name as reported 
                FROM reports r 
                JOIN users u1 ON r.reporter_id = u1.id 
                JOIN users u2 ON r.reported_user_id = u2.id 
                ORDER BY r.created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resolveReport($id, $status) {
        $stmt = $this->db->prepare("UPDATE reports SET status = ?, resolved_at = NOW() WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
?>