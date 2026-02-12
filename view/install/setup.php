<?php
// install/setup.php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$host = $_POST['host'] ?? 'localhost';
$user = $_POST['user'] ?? 'root';
$pass = $_POST['pass'] ?? '';
$dbname = $_POST['dbname'] ?? 'studybuddy';

try {
    // 1. Connexion au serveur MySQL (sans choisir de DB pour l'instant)
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // 2. Création de la Base de Données
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // 3. Lecture et exécution du fichier SQL
    $sqlFile = '../db.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("Le fichier db.sql est introuvable.");
    }

    $sqlContent = file_get_contents($sqlFile);

    // Fonction pour exécuter le SQL en respectant les Délimiteurs (pour les Triggers)
    // On ne peut pas juste faire un split sur ";" car les triggers en contiennent
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, 0);
    
    // Nettoyage basique des commentaires pour éviter les erreurs
    $sqlContent = preg_replace('/-- .*$/m', '', $sqlContent); 
    
    // Exécution directe (PDO peut gérer plusieurs requêtes si configuré correctement, 
    // sinon on sépare manuellement si nécessaire, mais souvent exec() prend le lot)
    try {
        $pdo->exec($sqlContent);
    } catch (Exception $e) {
        // Fallback: Tentative de découpage manuel si le bloc unique échoue
        // C'est une version simplifiée, pour les scripts complexes, exec() direct est souvent mieux sur MySQL récent
        $queries = explode(";", $sqlContent);
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                try {
                    $pdo->exec($query);
                } catch (Exception $e2) {
                    // On ignore les erreurs mineures type "Table exists" si on réinstalle
                }
            }
        }
    }

    // 4. Réécriture du fichier config.php avec les nouvelles valeurs
     // 4. Création / mise à jour du fichier config.php
    $configFileContent = <<<PHP
<?php
// =============================================
// CONFIGURATION DE L'APPLICATION STUDYBUDDY
// =============================================

// Configuration de l'application
define('APP_NAME', 'StudyBuddy');
define('APP_URL', 'http://localhost/studybuddy');
define('APP_ENV', 'development'); // development | production

// Configuration de la base de données
define('DB_HOST', '$host');
define('DB_NAME', '$dbname');
define('DB_USER', '$user');
define('DB_PASS', '$pass');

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

// Configuration des sessions
session_start();

// Gestion des erreurs
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Fonction de chargement automatique des classes
spl_autoload_register(function (\$class_name) {
    \$files = [
        MODEL_PATH . \$class_name . '.php',
        CONFIG_PATH . \$class_name . '.php'
    ];
    
    foreach (\$files as \$file) {
        if (file_exists(\$file)) {
            require_once \$file;
            return;
        }
    }
});

// Fonction pour obtenir la connexion à la base de données
function getDatabaseConnection() {
    try {
        \$db = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return \$db;
    } catch(PDOException \$e) {
        error_log("Database connection error: " . \$e->getMessage());
        return null;
    }
}

// Fonction pour logger les erreurs
function logError(\$message) {
    \$log_file = ROOT_PATH . 'logs/error.log';
    \$timestamp = date('Y-m-d H:i:s');
    \$log_message = "[\$timestamp] \$message\n";
    file_put_contents(\$log_file, \$log_message, FILE_APPEND | LOCK_EX);
}

// Fonction pour sécuriser les données
function sanitize(\$data) {
    if (is_array(\$data)) {
        return array_map('sanitize', \$data);
    }
    return htmlspecialchars(trim(\$data), ENT_QUOTES, 'UTF-8');
}

// Fonction pour rediriger avec message
function redirectWithMessage(\$url, \$type, \$message) {
    \$_SESSION[\$type] = \$message;
    header("Location: \$url");
    exit;
}

// Vérifier si la base de données existe
function checkDatabase() {
    try {
        \$db = getDatabaseConnection();
        if (\$db) {
            \$stmt = \$db->query("SHOW TABLES LIKE 'users'");
            return \$stmt->rowCount() > 0;
        }
        return false;
    } catch (Exception \$e) {
        return false;
    }
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset(\$_SESSION['user_id']) && \$_SESSION['logged_in'] === true;
}

// Fonction pour rediriger vers la page de connexion si non connecté
function requireLogin() {
    if (!isLoggedIn()) {
        redirectWithMessage('view/auth/login.php', 'error', 'Veuillez vous connecter pour accéder à cette page.');
    }
}

// Fonction pour vérifier le rôle de l'utilisateur
function hasRole(\$required_role) {
    if (!isLoggedIn()) {
        return false;
    }
    
    \$user_role = \$_SESSION['user_role'];
    
    // Hiérarchie des rôles
    \$role_hierarchy = [
        'student' => 1,
        'mentor' => 2,
        'admin' => 3,
        'super_admin' => 4
    ];
    
    return \$role_hierarchy[\$user_role] >= \$role_hierarchy[\$required_role];
}

// Fonction pour rediriger si le rôle n'est pas suffisant
function requireRole(\$required_role) {
    if (!hasRole(\$required_role)) {
        redirectWithMessage('view/student_dashboard.php', 'error', 'Accès non autorisé.');
    }
}

// Fonction pour déconnecter l'utilisateur
function logout() {
    // Détruire la session
    \$_SESSION = [];
    session_destroy();
    
    // Supprimer le cookie "Se souvenir de moi"
    setcookie('remember_token', '', time() - 3600, '/');
    
    // Rediriger vers la page de connexion
    redirectWithMessage('view/auth/login.php', 'success', 'Vous avez été déconnecté avec succès.');
}

// Message si la base de données n'est pas configurée
if (!checkDatabase() && basename(\$_SERVER['PHP_SELF']) !== 'install.php') {
    die("
        <div style='text-align: center; padding: 50px; font-family: Arial;'>
            <h2>StudyBuddy - Configuration requise</h2>
            <p>La base de données n'est pas configurée.</p>
            <p>Veuillez exécuter le script d'installation ou vérifier votre configuration.</p>
            <p><a href='../install/'>Lancer l'installation</a></p>
        </div>
    ");
}
?>
PHP;

    file_put_contents('../config/config.php', $configFileContent);

    echo json_encode([
        'success' => true, 
        'message' => 'Base de données installée et configuration sauvegardée avec succès !'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'error' => 'Erreur : ' . $e->getMessage()
    ]);
}
?>