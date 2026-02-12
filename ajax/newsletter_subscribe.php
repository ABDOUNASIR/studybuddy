<?php
// ajax/newsletter_subscribe.php - Inscription newsletter
require_once '../config/config.php';

$email = sanitize($_POST['email'] ?? '');

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $db = getDatabaseConnection();
    
    // Créer une table newsletter si elle n'existe pas
    $db->exec("
        CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id INT PRIMARY KEY AUTO_INCREMENT,
            email VARCHAR(200) UNIQUE NOT NULL,
            subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_active BOOLEAN DEFAULT TRUE
        )
    ");
    
    try {
        $stmt = $db->prepare("INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}