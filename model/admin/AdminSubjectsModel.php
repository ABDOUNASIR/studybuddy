<?php
class AdminSubjectsModel {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function getSubjects() {
        return $this->db->query("SELECT * FROM subjects ORDER BY category, name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addSubject($name, $category) {
        $stmt = $this->db->prepare("INSERT INTO subjects (name, category) VALUES (?, ?)");
        return $stmt->execute([$name, $category]);
    }

    public function deleteSubject($id) {
        $stmt = $this->db->prepare("DELETE FROM subjects WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>