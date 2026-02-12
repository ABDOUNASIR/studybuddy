<?php
// config/config.php
// Configuration complète avec toutes les fonctions nécessaires

// =============================================
// CONFIGURATION DE L'APPLICATION STUDYBUDDY
// =============================================

// Configuration de l'application
define('APP_NAME', 'StudyBuddy');
define('APP_URL', 'http://localhost/studybuddy');
define('APP_ENV', 'development'); // development | production

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'studybuddy');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration email SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'aurlucefeudjio8@gmail.com');
define('SMTP_PASSWORD', 'rqzgcdopftoexhsj');
define('SMTP_FROM_EMAIL', 'aurlucefeudjio8@gmail.com');
define('SMTP_FROM_NAME', 'StudyBuddy');
define('SMTP_ENCRYPTION', 'tls');

// Configuration de sécurité
define('PEPPER', 'votre_pepper_secret_ici_changez_moi');
define('JWT_SECRET', 'votre_jwt_secret_ici_changez_moi');

// Configuration des chemins
define('ROOT_PATH', dirname(__DIR__) . '/');
define('CONFIG_PATH', ROOT_PATH . 'config/');
define('MODEL_PATH', ROOT_PATH . 'model/');
define('VIEW_PATH', ROOT_PATH . 'view/');
define('UPLOAD_PATH', ROOT_PATH . 'uploads/');

// Configuration des sessions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Gestion des erreurs
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// =============================================
// FONCTIONS DE BASE
// =============================================

// Fonction de chargement automatique des classes
spl_autoload_register(function ($class_name) {
    $files = [
        MODEL_PATH . $class_name . '.php',
        CONFIG_PATH . $class_name . '.php'
    ];

    foreach ($files as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Fonction pour obtenir la connexion à la base de données
function getDatabaseConnection() {
    try {
        $db = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $db;
    } catch (PDOException $e) {
        error_log("Database connection error: " . $e->getMessage());
        return null;
    }
}

// Fonction pour logger les erreurs
function logError($message) {
    $log_file = ROOT_PATH . 'logs/error.log';
    
    // Créer le dossier logs s'il n'existe pas
    if (!file_exists(ROOT_PATH . 'logs')) {
        mkdir(ROOT_PATH . 'logs', 0777, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message\n";
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}

// Fonction pour logger les activités
function logActivity($user_id, $activity_type, $description, $ip_address = null, $additional_data = null) {
    $db = getDatabaseConnection();
    
    if (!$db) return false;
    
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

// Fonction pour sécuriser les données
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Fonction pour rediriger avec message
function redirectWithMessage($url, $type, $message) {
    $_SESSION[$type] = $message;
    header("Location: $url");
    exit;
}

// Vérifier si la base de données existe
function checkDatabase() {
    try {
        $db = getDatabaseConnection();
        if ($db) {
            $stmt = $db->query("SHOW TABLES LIKE 'users'");
            return $stmt->rowCount() > 0;
        }
        return false;
    } catch (Exception $e) {
        return false;
    }
}

// =============================================
// FONCTIONS D'AUTHENTIFICATION
// =============================================

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['logged_in'] === true;
}

// Fonction pour rediriger vers la page de connexion si non connecté
function requireLogin() {
    if (!isLoggedIn()) {
        redirectWithMessage('../view/auth/login.php', 'error', 'Veuillez vous connecter pour accéder à cette page.');
    }
}

// Fonction pour vérifier le rôle de l'utilisateur
function hasRole($required_role) {
    if (!isLoggedIn()) {
        return false;
    }

    $user_role = $_SESSION['user_role'];

    // Hiérarchie des rôles
    $role_hierarchy = [
        'student' => 1,
        'mentor' => 2,
        'admin' => 3,
        'super_admin' => 4
    ];

    return $role_hierarchy[$user_role] >= $role_hierarchy[$required_role];
}

// Fonction pour rediriger si le rôle n'est pas suffisant
function requireRole($required_role) {
    if (!hasRole($required_role)) {
        redirectWithMessage('../view/student_dashboard.php', 'error', 'Accès non autorisé.');
    }
}

// Fonction pour déconnecter l'utilisateur
function logout() {
    // Log la déconnexion
    if (isset($_SESSION['user_id'])) {
        logActivity($_SESSION['user_id'], 'user_logout', 'Déconnexion utilisateur', $_SERVER['REMOTE_ADDR']);
    }
    
    // Détruire la session
    $_SESSION = [];
    session_destroy();

    // Supprimer le cookie "Se souvenir de moi"
    setcookie('remember_token', '', time() - 3600, '/');

    // Rediriger vers la page de connexion
    redirectWithMessage('../view/auth/login.php', 'success', 'Vous avez été déconnecté avec succès.');
}

// =============================================
// VÉRIFICATION DE LA BASE DE DONNÉES
// =============================================

// Message si la base de données n'est pas configurée
if (!checkDatabase() && basename($_SERVER['PHP_SELF']) !== 'install.php') {
    die("
        <div style='text-align: center; padding: 50px; font-family: Arial;'>
            <h2>StudyBuddy - Configuration requise</h2>
            <p>La base de données n'est pas configurée.</p>
            <p>Veuillez exécuter le script d'installation ou vérifier votre configuration.</p>
            <p><a href='../install/'>Lancer l'installation</a></p>
        </div>
    ");
}