<?php
class MentorMessageModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // 1. Récupérer les conversations (Menu gauche)
    public function getConversations($userId) {
        $sql = "
            SELECT 
                c.id as conversation_id, 
                c.type, c.name as group_name,
                u.id as other_user_id,
                u.first_name, u.last_name, u.avatar,
                (SELECT content FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message,
                (SELECT message_type FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_type,
                (SELECT created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_time
            FROM conversations c
            JOIN conversation_participants cp ON c.id = cp.conversation_id
            -- Jointure pour trouver l'autre participant (si privé)
            LEFT JOIN conversation_participants cp2 ON c.id = cp2.conversation_id AND cp2.user_id != :uid
            LEFT JOIN users u ON cp2.user_id = u.id
            WHERE cp.user_id = :uid
            GROUP BY c.id
            ORDER BY last_time DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Récupérer les messages d'une conversation
    public function getMessages($conversationId) {
        $sql = "SELECT m.*, u.first_name, u.last_name, u.avatar 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE m.conversation_id = ? 
                ORDER BY m.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$conversationId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Envoyer un message
    public function sendMessage($conversationId, $senderId, $type, $content, $fileData = null) {
        $sql = "INSERT INTO messages (conversation_id, sender_id, message_type, content, file_path, file_name, file_size, file_mime_type) 
                VALUES (:cid, :sid, :type, :content, :path, :name, :size, :mime)";
        $params = [
            ':cid' => $conversationId, ':sid' => $senderId, ':type' => $type, ':content' => $content,
            ':path' => $fileData['path'] ?? null, ':name' => $fileData['name'] ?? null,
            ':size' => $fileData['size'] ?? null, ':mime' => $fileData['type'] ?? null
        ];
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // 4. Récupérer TOUS les contacts (Pour la modale "Nouvelle conversation")
    public function getAllContacts($excludeId) {
        $sql = "SELECT id, first_name, last_name, role, avatar, university 
                FROM users 
                WHERE id != :uid AND is_active = 1 
                ORDER BY role DESC, first_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $excludeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Créer une nouvelle conversation privée
    public function createPrivateConversation($user1, $user2) {
        // Vérifier si existe déjà
        $sql = "SELECT c.id FROM conversations c
                JOIN conversation_participants cp1 ON c.id = cp1.conversation_id
                JOIN conversation_participants cp2 ON c.id = cp2.conversation_id
                WHERE c.type = 'private' AND cp1.user_id = ? AND cp2.user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user1, $user2]);
        if ($id = $stmt->fetchColumn()) return $id;

        // Sinon créer
        $this->db->beginTransaction();
        $this->db->query("INSERT INTO conversations (type) VALUES ('private')");
        $id = $this->db->lastInsertId();
        $stmt = $this->db->prepare("INSERT INTO conversation_participants (conversation_id, user_id) VALUES (?, ?)");
        $stmt->execute([$id, $user1]);
        $stmt->execute([$id, $user2]);
        $this->db->commit();
        return $id;
    }
}
?>