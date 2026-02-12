<?php
// config/log_activity.php
// Fonction pour logger les activités

function logActivity($user_id, $activity_type, $description, $ip_address = null, $additional_data = null) {
    $db = getDatabaseConnection();
    
    if (!$ip_address) {
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    }
    
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    $url = $_SERVER['REQUEST_URI'] ?? null;
    
    $stmt = $db->prepare("
        INSERT INTO activity_logs 
        (user_id, activity_type, description, ip_address, user_agent, url, additional_data)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $user_id,
        $activity_type,
        $description,
        $ip_address,
        $user_agent,
        $url,
        $additional_data ? json_encode($additional_data) : null
    ]);
}