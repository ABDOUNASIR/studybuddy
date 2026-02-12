<?php
class AdminValidationModel {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function getPendingMentors() {
        // On cherche les utilisateurs 'mentor' mais 'is_verified' = 0
        $sql = "SELECT id, first_name, last_name, email, university, cv_path, student_card_path, created_at 
                FROM users WHERE role = 'student' AND is_verified = 1";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function validateMentor($id) {
        $stmt = $this->db->prepare("UPDATE users SET role = 'mentor' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function rejectMentor($id) {
        // Rejet = On remet en étudiant ou on supprime, ici on remet en étudiant
        $stmt = $this->db->prepare("UPDATE users SET role = 'student' WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>