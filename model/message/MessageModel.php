<?php
// model/MessageModel.php

class MessageModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // 1. Récupérer la liste des conversations existantes
    public function getConversations($userId) {
        $sql = "
            SELECT 
                u.id as user_id, u.first_name, u.last_name, u.avatar, u.role,
                m.content, m.message_type, m.created_at, m.is_read, m.sender_id,
                (SELECT COUNT(*) FROM messages WHERE recipient_id = :uid AND sender_id = u.id AND is_read = 0) as unread_count
            FROM users u
            JOIN messages m ON (
                (m.sender_id = :uid AND m.recipient_id = u.id) OR 
                (m.sender_id = u.id AND m.recipient_id = :uid)
            )
            WHERE m.id IN (
                SELECT MAX(id) 
                FROM messages 
                WHERE sender_id = :uid OR recipient_id = :uid 
                GROUP BY CASE WHEN sender_id = :uid THEN recipient_id ELSE sender_id END
            )
            ORDER BY m.created_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Récupérer les messages d'une conversation
    public function getMessages($userId, $contactId) {
        $sql = "SELECT * FROM messages 
                WHERE (sender_id = :uid AND recipient_id = :cid) 
                   OR (sender_id = :cid AND recipient_id = :uid)
                ORDER BY created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId, ':cid' => $contactId]);
        
        // Marquer comme lu
        $update = $this->db->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND recipient_id = ?");
        $update->execute([$contactId, $userId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Envoyer un message
    public function sendMessage($senderId, $recipientId, $type, $content, $fileData = null) {
        $sql = "INSERT INTO messages (sender_id, recipient_id, message_type, content, file_path, file_name, file_size, file_mime_type) 
                VALUES (:sid, :rid, :type, :content, :fpath, :fname, :fsize, :fmime)";
        
        $params = [
            ':sid' => $senderId,
            ':rid' => $recipientId,
            ':type' => $type,
            ':content' => $content,
            ':fpath' => $fileData ? $fileData['path'] : null,
            ':fname' => $fileData ? $fileData['name'] : null,
            ':fsize' => $fileData ? $fileData['size'] : null,
            ':fmime' => $fileData ? $fileData['type'] : null
        ];

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // 4. Récupérer TOUS les utilisateurs pour la liste de contacts (Nouvelle fonctionnalité)
    public function getAllContacts($excludeId) {
        $sql = "SELECT *
                FROM users 
                WHERE id != :exclude AND is_active = 1
                ORDER BY role ASC, first_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':exclude' => $excludeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>