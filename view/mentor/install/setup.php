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
    $configFileContent = "<?php
// config/config.php
// Généré automatiquement par l'installateur le " . date('Y-m-d H:i:s') . "

define('DB_HOST', '" . addslashes($host) . "');
define('DB_NAME', '" . addslashes($dbname) . "');
define('DB_USER', '" . addslashes($user) . "');
define('DB_PASS', '" . addslashes($pass) . "');

function getDatabaseConnection() {
    try {
        \$dsn = \"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=utf8mb4\";
        \$options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        return new PDO(\$dsn, DB_USER, DB_PASS, \$options);

    } catch (PDOException \$e) {
        // Redirection vers l'installateur si échec critique
        \$currentScript = \$_SERVER['PHP_SELF'];
        if (strpos(\$currentScript, '/install/') === false) {
            header(\"Location: install/index.php\");
            exit();
        }
        return null;
    }
}
?>";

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