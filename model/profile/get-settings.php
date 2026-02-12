<?php
// DÉSACTIVER IMMÉDIATEMENT l'affichage des erreurs
error_reporting(0);
ini_set('display_errors', 0);

// Démarrer le tampon de sortie IMMÉDIATEMENT
ob_start();

// Définir le header JSON IMMÉDIATEMENT
header('Content-Type: application/json; charset=utf-8');

session_start();
require_once '../../config/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    ob_end_clean();
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    if (!$db) {
        throw new Exception('Erreur de connexion à la base de données');
    }
    
    // Récupérer les paramètres de l'utilisateur
    // Note: Vous devez ajouter ces colonnes dans votre table users
    $query = "SELECT 
                notification_email, notification_sms, 
                theme, avis, song, public_profile, email_visible, phone_visible,
                notifications_enabled, donnees_partagees, donnees_anonymisees,
                double_authentication,
                created_at, last_login_at
              FROM users 
              WHERE id = :user_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        ob_end_clean();
        echo json_encode(['error' => 'Utilisateur non trouvé']);
        exit;
    }
    
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Formater les données booléennes
    $boolFields = ['notification_email', 'notification_sms', 'avis', 'song',
                   'public_profile', 'email_visible', 'phone_visible', 
                   'notifications_enabled', 'donnees_partagees', 'donnees_anonymisees',
                   'double_authentication'];
    
    foreach ($boolFields as $field) {
        if (isset($settings[$field])) {
            $settings[$field] = (bool)$settings[$field];
        }
    }
    
    // Valeurs par défaut pour les champs manquants (ajoutez ces colonnes plus tard)
    $defaultSettings = [
        'notification_push' => true,
        'notification_sounds' => true,
        'notification_browser' => false,
        'notification_frequency' => 'immédiat',
        'academic_research_consent' => false,
        'show_sessions_active' => true,
        'show_sessions_completed' => true,
        'show_sessions_upcoming' => true,
        'show_notifications_badge' => true,
        'show_activity_stats' => true,
        'language' => 'fr',
        'timezone' => 'Europe/Paris',
        'date_format' => 'DD/MM/YYYY',
        'time_format' => '24h',
        'compact_mode' => false,
        'reduce_animations' => false,
        'high_contrast_mode' => false,
        'font_size' => 'medium',
        'hide_online_status' => false,
        'auto_archive_completed' => true,
        'session_reminder_hours' => 24,
        'email_digest_frequency' => 'weekly',
        'two_factor_enabled' => false,
        'two_factor_method' => 'email'
    ];
    
    $settings = array_merge($defaultSettings, $settings);
    
    // Nettoyer le buffer et envoyer le JSON
    ob_end_clean();
    
    echo json_encode([
        'success' => true,
        'settings' => $settings,
        'sessions' => [],
        'history' => [],
        'accountDeletion' => ['requested' => false]
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['error' => 'Erreur serveur']);
}
?>