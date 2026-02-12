<?php
class AdminUsersModel {
    private $db;
    public function __construct($db) { $this->db = $db; }

    public function getUsers($search = '', $role = '', $offset = 0) {
        $sql = "SELECT id, first_name, last_name, email, role, is_active, created_at, last_login_at 
                FROM users WHERE 1=1";
        $params = [];

        if ($search) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $params = ["%$search%", "%$search%", "%$search%"];
        }
        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }

        $sql .= " ORDER BY created_at DESC LIMIT 20 OFFSET ?";
        $params[] = (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toggleStatus($userId, $status) {
        $stmt = $this->db->prepare("UPDATE users SET is_active = ? WHERE id = ?");
        return $stmt->execute([$status, $userId]);
    }

    public function deleteUser($userId) {
        // Suppression en cascade via FK ou soft delete
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$userId]);
    }

    public function changeRole($userId, $newRole) {
        $allowed = ['student','mentor','admin','super_admin'];
        if (!in_array($newRole, $allowed)) return false;
        $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
        return $stmt->execute([$newRole, $userId]);
    }

    public function resetPassword($userId, $newPassword) {
        // Hash and set new password; downstream code may add pepper/salt if needed
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hash, $userId]);
    }

    public function getUserById($userId) {
        $stmt = $this->db->prepare("SELECT id, email, first_name, last_name, role FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>