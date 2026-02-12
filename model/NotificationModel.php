<?php
// model/NotificationModel.php

class NotificationModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Récupérer toutes les notifications d'un utilisateur
    public function getAll($userId, $limit = 50) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :uid 
                ORDER BY created_at DESC 
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Compter les non-lues
    public function getUnreadCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    // Marquer une notification comme lue
    public function markAsRead($notificationId, $userId) {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        return $stmt->execute([$notificationId, $userId]);
    }

    // Tout marquer comme lu
    public function markAllAsRead($userId) {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }

    // Supprimer une notification
    public function delete($notificationId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
        return $stmt->execute([$notificationId, $userId]);
    }

    // Créer une notification
    // type: one of the enum values in the notifications table
    public function create($userId, $type, $title, $message, $actionUrl = null, $actionLabel = null, $referenceId = null, $referenceType = null) {
        $sql = "INSERT INTO notifications (user_id, type, title, message, action_url, action_label, reference_id, reference_type, is_read, created_at)
                VALUES (:uid, :type, :title, :message, :action_url, :action_label, :reference_id, :reference_type, 0, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':type', $type, PDO::PARAM_STR);
        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':message', $message, PDO::PARAM_STR);
        $stmt->bindValue(':action_url', $actionUrl, PDO::PARAM_STR);
        $stmt->bindValue(':action_label', $actionLabel, PDO::PARAM_STR);
        $stmt->bindValue(':reference_id', $referenceId, PDO::PARAM_INT);
        $stmt->bindValue(':reference_type', $referenceType, PDO::PARAM_STR);
        if ($stmt->execute()) {
            $nid = $this->db->lastInsertId();

            // Try to send an email to the recipient
            try {
                $es = $this->db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ? LIMIT 1");
                $es->execute([$userId]);
                $erow = $es->fetch(PDO::FETCH_ASSOC);
                if ($erow && filter_var($erow['email'], FILTER_VALIDATE_EMAIL)) {
                    $to = $erow['email'];
                    $subject = $title ?: 'Nouvelle notification';
                    $recipientName = trim(($erow['first_name'] ?? '') . ' ' . ($erow['last_name'] ?? '')) ?: '';
                    $body = "<p>Bonjour " . htmlspecialchars($recipientName) . ",</p>";
                    $body .= "<p>" . nl2br(htmlspecialchars($message)) . "</p>";
                    if ($actionUrl) {
                        $host = isset($_SERVER['HTTP_HOST']) ? (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '';
                        $body .= "<p><a href='" . $host . $actionUrl . "'>" . ($actionLabel ?: 'Consulter') . "</a></p>";
                    }
                    $headers = 'MIME-Version: 1.0' . "\r\n";
                    $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                    $headers .= 'From: StudyBuddy <no-reply@studybuddy.local>' . "\r\n";
                    @mail($to, $subject, $body, $headers);
                }
            } catch (Exception $me) {
                error_log('Notification mail error: ' . $me->getMessage());
            }

            return $nid;
        }
        return false;
    }
}
?>