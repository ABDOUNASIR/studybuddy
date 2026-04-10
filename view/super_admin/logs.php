<?php
// view/super_admin/logs.php
// Gestion complète des logs système
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

requireSuperAdmin();

$db = getDatabaseConnection();

// =============================================
// FONCTIONS INTÉGRÉES
// =============================================

function getLogLevelBadge($level) {
    switch(strtolower($level)) {
        case 'error':
        case 'erreur':
            return 'bg-red-100 text-red-800 border-red-200';
        case 'warning':
        case 'avertissement':
            return 'bg-yellow-100 text-yellow-800 border-yellow-200';
        case 'info':
        case 'information':
            return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'debug':
            return 'bg-purple-100 text-purple-800 border-purple-200';
        case 'success':
        case 'succès':
            return 'bg-green-100 text-green-800 border-green-200';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200';
    }
}

function getLogIcon($type) {
    if (strpos($type, 'login') !== false) return 'fa-sign-in-alt';
    if (strpos($type, 'logout') !== false) return 'fa-sign-out-alt';
    if (strpos($type, 'error') !== false) return 'fa-exclamation-triangle';
    if (strpos($type, 'warning') !== false) return 'fa-exclamation-circle';
    if (strpos($type, 'delete') !== false) return 'fa-trash';
    if (strpos($type, 'update') !== false) return 'fa-edit';
    if (strpos($type, 'create') !== false) return 'fa-plus-circle';
    if (strpos($type, 'verify') !== false) return 'fa-check-circle';
    if (strpos($type, 'booking') !== false) return 'fa-calendar-check';
    if (strpos($type, 'message') !== false) return 'fa-comment';
    if (strpos($type, 'payment') !== false) return 'fa-credit-card';
    if (strpos($type, 'export') !== false) return 'fa-download';
    if (strpos($type, 'import') !== false) return 'fa-upload';
    return 'fa-circle';
}

function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}

function getLogFiles() {
    $log_dir = ROOT_PATH . 'logs/';
    $files = [];
    
    if (is_dir($log_dir)) {
        $iterator = new DirectoryIterator($log_dir);
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() == 'log') {
                $files[] = [
                    'name' => $file->getFilename(),
                    'path' => $file->getPathname(),
                    'size' => $file->getSize(),
                    'size_formatted' => formatBytes($file->getSize()),
                    'modified' => date('Y-m-d H:i:s', $file->getMTime()),
                    'permissions' => substr(sprintf('%o', $file->getPerms()), -4)
                ];
            }
        }
    }
    
    // Trier par date de modification (plus récent en premier)
    usort($files, function($a, $b) {
        return strtotime($b['modified']) - strtotime($a['modified']);
    });
    
    return $files;
}

function getSystemLogs($lines = 100) {
    $logs = [];
    
    // Logs système (syslog)
    if (PHP_OS_FAMILY === 'Linux' || PHP_OS_FAMILY === 'Unix') {
        $syslog_file = '/var/log/syslog';
        if (file_exists($syslog_file) && is_readable($syslog_file)) {
            $logs['system'] = tailFile($syslog_file, $lines);
        }
    }
    
    // Logs Apache/Nginx
    $access_log = $_SERVER['DOCUMENT_ROOT'] . '/../logs/access.log';
    $error_log = $_SERVER['DOCUMENT_ROOT'] . '/../logs/error.log';
    
    if (file_exists($access_log)) {
        $logs['access'] = tailFile($access_log, $lines);
    }
    if (file_exists($error_log)) {
        $logs['error'] = tailFile($error_log, $lines);
    }
    
    // Logs PHP
    $php_error_log = ini_get('error_log');
    if ($php_error_log && file_exists($php_error_log)) {
        $logs['php'] = tailFile($php_error_log, $lines);
    }
    
    return $logs;
}

function tailFile($filepath, $lines = 100) {
    if (!file_exists($filepath) || !is_readable($filepath)) {
        return [];
    }
    
    $data = [];
    $file = new SplFileObject($filepath, 'r');
    $file->seek(PHP_INT_MAX);
    $total_lines = $file->key();
    $start = max(0, $total_lines - $lines);
    
    for ($i = $start; $i < $total_lines; $i++) {
        $file->seek($i);
        $line = $file->current();
        if (trim($line)) {
            $data[] = $line;
        }
    }
    
    return $data;
}

function searchInLogs($search_term, $log_files = null) {
    $results = [];
    $log_dir = ROOT_PATH . 'logs/';
    
    if ($log_files === null) {
        $log_files = getLogFiles();
    }
    
    foreach ($log_files as $file) {
        $handle = fopen($file['path'], 'r');
        if ($handle) {
            $line_number = 0;
            while (($line = fgets($handle)) !== false) {
                $line_number++;
                if (stripos($line, $search_term) !== false) {
                    $results[] = [
                        'file' => $file['name'],
                        'line' => $line_number,
                        'content' => $line,
                        'timestamp' => $file['modified']
                    ];
                }
            }
            fclose($handle);
        }
    }
    
    return $results;
}

function clearLogFile($filename) {
    $log_dir = ROOT_PATH . 'logs/';
    $filepath = $log_dir . $filename;
    
    if (file_exists($filepath)) {
        $backup_path = $log_dir . 'archive/' . date('Y-m-d_H-i-s') . '_' . $filename;
        if (!is_dir($log_dir . 'archive/')) {
            mkdir($log_dir . 'archive/', 0755, true);
        }
        copy($filepath, $backup_path);
        return file_put_contents($filepath, '') !== false;
    }
    return false;
}

function deleteLogFile($filename) {
    $log_dir = ROOT_PATH . 'logs/';
    $filepath = $log_dir . $filename;
    
    if (file_exists($filepath) && is_writable($filepath)) {
        return unlink($filepath);
    }
    return false;
}

function archiveOldLogs($days = 30) {
    $log_dir = ROOT_PATH . 'logs/';
    $archive_dir = $log_dir . 'archive/';
    $count = 0;
    
    if (!is_dir($archive_dir)) {
        mkdir($archive_dir, 0755, true);
    }
    
    $files = glob($log_dir . '*.log');
    $cutoff = time() - ($days * 24 * 60 * 60);
    
    foreach ($files as $file) {
        if (is_file($file)) {
            $file_time = filemtime($file);
            if ($file_time < $cutoff) {
                $filename = basename($file);
                $archive_name = $archive_dir . date('Y-m-d', $file_time) . '_' . $filename;
                if (rename($file, $archive_name)) {
                    $count++;
                }
            }
        }
    }
    
    return $count;
}

function getLogStats() {
    $stats = [];
    $log_dir = ROOT_PATH . 'logs/';
    
    // Nombre de fichiers log
    $files = getLogFiles();
    $stats['total_files'] = count($files);
    $stats['total_size'] = array_sum(array_column($files, 'size'));
    $stats['total_size_formatted'] = formatBytes($stats['total_size']);
    
    // Dernière modification
    if (!empty($files)) {
        $stats['last_modified'] = $files[0]['modified'];
    } else {
        $stats['last_modified'] = 'N/A';
    }
    
    // Taille du répertoire archive
    $archive_dir = $log_dir . 'archive/';
    if (is_dir($archive_dir)) {
        $archive_size = 0;
        $archive_files = glob($archive_dir . '*');
        foreach ($archive_files as $file) {
            if (is_file($file)) {
                $archive_size += filesize($file);
            }
        }
        $stats['archive_size'] = $archive_size;
        $stats['archive_size_formatted'] = formatBytes($archive_size);
        $stats['archive_files'] = count($archive_files);
    } else {
        $stats['archive_size'] = 0;
        $stats['archive_size_formatted'] = '0 B';
        $stats['archive_files'] = 0;
    }
    
    return $stats;
}

function getErrorSummary($hours = 24) {
    $db = getDatabaseConnection();
    
    $stmt = $db->prepare("
        SELECT 
            activity_type,
            COUNT(*) as count,
            COUNT(DISTINCT user_id) as users
        FROM activity_logs
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
        AND activity_type LIKE '%error%'
        GROUP BY activity_type
        ORDER BY count DESC
    ");
    $stmt->execute([$hours]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getUserActivitySummary($hours = 24) {
    $db = getDatabaseConnection();
    
    $stmt = $db->prepare("
        SELECT 
            DATE_FORMAT(created_at, '%H:00') as hour,
            COUNT(*) as total_actions,
            COUNT(DISTINCT user_id) as active_users
        FROM activity_logs
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? HOUR)
        GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:00')
        ORDER BY hour
    ");
    $stmt->execute([$hours]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// =============================================
// TRAITEMENT DES ACTIONS
// =============================================

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 50;
$offset = ($page - 1) * $limit;

// Filtres
$user_filter = isset($_GET['user']) ? (int)$_GET['user'] : 0;
$action_filter = isset($_GET['action']) ? $_GET['action'] : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-d', strtotime('-7 days'));
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');
$ip_filter = isset($_GET['ip']) ? $_GET['ip'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête pour les logs d'activité
$where_conditions = [];
$params = [];

if ($user_filter > 0) {
    $where_conditions[] = "user_id = ?";
    $params[] = $user_filter;
}

if ($action_filter) {
    $where_conditions[] = "activity_type LIKE ?";
    $params[] = "%$action_filter%";
}

if ($date_from) {
    $where_conditions[] = "DATE(created_at) >= ?";
    $params[] = $date_from;
}

if ($date_to) {
    $where_conditions[] = "DATE(created_at) <= ?";
    $params[] = $date_to;
}

if ($ip_filter) {
    $where_conditions[] = "ip_address = ?";
    $params[] = $ip_filter;
}

if ($search) {
    $where_conditions[] = "(description LIKE ? OR additional_data LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Construire la clause WHERE correctement
$where_clause = '';
if (!empty($where_conditions)) {
    // Préfixer toutes les colonnes avec leurs alias
    foreach ($where_conditions as &$condition) {
        // Si la condition concerne created_at et n'est pas déjà préfixée
        if (strpos($condition, 'created_at') !== false && strpos($condition, 'al.') === false) {
            $condition = str_replace('created_at', 'al.created_at', $condition);
        }
        // Si la condition concerne role et n'est pas déjà préfixée
        if (strpos($condition, 'role') !== false && strpos($condition, 'u.') === false) {
            $condition = str_replace('role', 'u.role', $condition);
        }
        // Tu peux ajouter ici d'autres colonnes ambiguës si nécessaire
    }
    unset($condition); // bonne pratique après référence
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

// 1️⃣ Compter le total des logs
$count_sql = "SELECT COUNT(*) as total FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id $where_clause";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_logs = $count_stmt->fetch()['total'] ?? 0;
$total_pages = ceil($total_logs / $limit);

// 2️⃣ Récupérer les logs d'activité
$sql = "
    SELECT 
        al.*,
        u.first_name,
        u.last_name,
        u.email,
        u.role,
        u.avatar
    FROM activity_logs al
    LEFT JOIN users u ON al.user_id = u.id
    $where_clause
    ORDER BY al.created_at DESC
    LIMIT ? OFFSET ?
";

// Ajouter LIMIT et OFFSET aux paramètres
$params_with_limit = array_merge($params, [$limit, $offset]);

$stmt = $db->prepare($sql);
$stmt->execute($params_with_limit);
$activity_logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les utilisateurs pour le filtre
$users = $db->query("
    SELECT id, first_name, last_name, email 
    FROM users 
    WHERE is_active = 1 
    ORDER BY first_name
")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les types d'actions uniques pour le filtre
$action_types = $db->query("
    SELECT DISTINCT activity_type 
    FROM activity_logs 
    ORDER BY activity_type
")->fetchAll(PDO::FETCH_COLUMN);

// Récupérer les adresses IP uniques
$ip_addresses = $db->query("
    SELECT DISTINCT ip_address 
    FROM activity_logs 
    WHERE ip_address IS NOT NULL 
    ORDER BY ip_address
    LIMIT 100
")->fetchAll(PDO::FETCH_COLUMN);

// Récupérer les fichiers de log
$log_files = getLogFiles();
$log_stats = getLogStats();
$error_summary = getErrorSummary(24);
$user_activity = getUserActivitySummary(24);

// Actions sur les logs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Vider un fichier de log
    if (isset($_POST['clear_log'])) {
        $filename = sanitize($_POST['filename']);
        if (clearLogFile($filename)) {
            logActivity($_SESSION['user_id'], 'log_cleared', "Fichier de log vidé: $filename", $_SERVER['REMOTE_ADDR']);
            redirectWithMessage('logs.php', 'success', "Fichier '$filename' vidé avec succès.");
        } else {
            redirectWithMessage('logs.php', 'error', "Impossible de vider le fichier '$filename'.");
        }
    }
    
    // Supprimer un fichier de log
    if (isset($_POST['delete_log'])) {
        $filename = sanitize($_POST['filename']);
        if (deleteLogFile($filename)) {
            logActivity($_SESSION['user_id'], 'log_deleted', "Fichier de log supprimé: $filename", $_SERVER['REMOTE_ADDR']);
            redirectWithMessage('logs.php', 'success', "Fichier '$filename' supprimé avec succès.");
        } else {
            redirectWithMessage('logs.php', 'error', "Impossible de supprimer le fichier '$filename'.");
        }
    }
    
    // Archiver les anciens logs
    if (isset($_POST['archive_logs'])) {
        $days = (int)($_POST['archive_days'] ?? 30);
        $count = archiveOldLogs($days);
        logActivity($_SESSION['user_id'], 'logs_archived', "Archivage des logs de plus de $days jours: $count fichiers", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('logs.php', 'success', "$count fichier(s) de log archivé(s).");
    }
    
    // Exporter les logs
    if (isset($_POST['export_logs'])) {
        $format = $_POST['export_format'] ?? 'csv';
        $type = $_POST['export_type'] ?? 'activity';
        
        if ($type == 'activity') {
            exportActivityLogs($format, $where_clause, $params);
        } elseif ($type == 'files') {
            exportLogFiles($format);
        }
    }
    
    // Supprimer les anciens logs de la base
    if (isset($_POST['clean_database'])) {
        $days = (int)($_POST['clean_days'] ?? 90);
        
        $stmt = $db->prepare("DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)");
        $stmt->execute([$days]);
        $deleted = $stmt->rowCount();
        
        logActivity($_SESSION['user_id'], 'logs_cleaned', "Nettoyage base de données: $deleted logs supprimés (>$days jours)", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('logs.php', 'success', "$deleted entrées de log supprimées de la base de données.");
    }
}

// Fonction d'export des logs d'activité
function exportActivityLogs($format, $where_clause, $params) {
    $db = getDatabaseConnection();
    
    $sql = "
        SELECT 
            al.id,
            al.created_at,
            al.activity_type,
            al.description,
            al.ip_address,
            al.user_agent,
            al.url,
            al.additional_data,
            u.first_name,
            u.last_name,
            u.email,
            u.role
        FROM activity_logs al
        LEFT JOIN users u ON al.user_id = u.id
        $where_clause
        ORDER BY al.created_at DESC
    ";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($format == 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=activity_logs_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Date', 'Utilisateur', 'Email', 'Rôle', 'Action', 'Description', 'IP', 'URL', 'User Agent', 'Données supplémentaires']);
        
        foreach ($logs as $log) {
            $user_name = $log['first_name'] ? $log['first_name'] . ' ' . $log['last_name'] : 'Système';
            fputcsv($output, [
                $log['id'],
                $log['created_at'],
                $user_name,
                $log['email'] ?? '',
                $log['role'] ?? 'system',
                $log['activity_type'],
                $log['description'],
                $log['ip_address'],
                $log['url'],
                $log['user_agent'],
                $log['additional_data']
            ]);
        }
        fclose($output);
        exit;
    }
    
    if ($format == 'json') {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=activity_logs_' . date('Y-m-d') . '.json');
        echo json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Fonction d'export des fichiers de log
function exportLogFiles($format) {
    $log_dir = ROOT_PATH . 'logs/';
    
    if ($format == 'zip') {
        $zip_file = sys_get_temp_dir() . '/logs_export_' . date('Y-m-d') . '.zip';
        $zip = new ZipArchive();
        
        if ($zip->open($zip_file, ZipArchive::CREATE) === TRUE) {
            $files = glob($log_dir . '*.log');
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            
            $archive_files = glob($log_dir . 'archive/*.log');
            foreach ($archive_files as $file) {
                $zip->addFile($file, 'archive/' . basename($file));
            }
            
            $zip->close();
            
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename=logs_export_' . date('Y-m-d') . '.zip');
            header('Content-Length: ' . filesize($zip_file));
            
            readfile($zip_file);
            unlink($zip_file);
            exit;
        }
    }
}

// Télécharger un fichier de log spécifique
if (isset($_GET['download'])) {
    $filename = sanitize($_GET['download']);
    $log_dir = ROOT_PATH . 'logs/';
    $filepath = $log_dir . $filename;
    
    if (file_exists($filepath) && is_readable($filepath)) {
        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
}

// Voir le contenu d'un fichier de log
if (isset($_GET['view'])) {
    $filename = sanitize($_GET['view']);
    $log_dir = ROOT_PATH . 'logs/';
    $filepath = $log_dir . $filename;
    
    if (file_exists($filepath) && is_readable($filepath)) {
        $content = tailFile($filepath, 1000);
        header('Content-Type: text/plain; charset=utf-8');
        echo implode('', $content);
        exit;
    }
}

// Supprimer tous les logs
if (isset($_GET['delete_all'])) {
    $confirm = $_GET['confirm'] ?? '';
    
    if ($confirm === 'DELETE_ALL_LOGS') {
        $log_dir = ROOT_PATH . 'logs/';
        $files = glob($log_dir . '*.log');
        $count = 0;
        
        foreach ($files as $file) {
            if (unlink($file)) {
                $count++;
            }
        }
        
        logActivity($_SESSION['user_id'], 'all_logs_deleted', "Tous les fichiers de log supprimés: $count fichiers", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('logs.php', 'success', "$count fichiers de log supprimés.");
    } else {
        redirectWithMessage('logs.php', 'error', 'Confirmation incorrecte.');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs système - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>

    <!-- Prism.js pour coloration syntaxique -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>

    <style>
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
    .sidebar {
        transition: transform 0.3s ease;
    }

    @media (max-width: 768px) {
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            transform: translateX(-100%);
            z-index: 50;
        }

        .sidebar.open {
            transform: translateX(0);
        }
    }

    .log-entry {
        transition: all 0.2s ease;
        border-left: 4px solid transparent;
    }

    .log-entry:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }

    .log-error {
        border-left-color: #EF4444;
    }

    .log-warning {
        border-left-color: #F59E0B;
    }

    .log-info {
        border-left-color: #3B82F6;
    }

    .log-success {
        border-left-color: #10B981;
    }

    .log-debug {
        border-left-color: #8B5CF6;
    }

    .log-file-card {
        transition: all 0.3s ease;
    }

    .log-file-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .code-preview {
        max-height: 500px;
        overflow-y: auto;
        background: #1e1e1e;
        color: #d4d4d4;
        padding: 1rem;
        border-radius: 0.5rem;
        font-family: 'Fira Code', monospace;
        font-size: 12px;
        line-height: 1.5;
    }

    .disk-usage-bar {
        height: 8px;
        background: linear-gradient(90deg, #10B981, #3B82F6);
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <?php include 'side.php';?>
        <!-- Mobile sidebar toggle -->
        <button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 bg-gray-900 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- MAIN CONTENT -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6 md:p-8">
                <!-- HEADER -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Logs système</h1>
                        <p class="text-gray-600 mt-1">Surveillance et analyse des activités et erreurs</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                        <button onclick="openExportModal()"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-download mr-2"></i>Exporter
                        </button>
                        <button onclick="openCleanupModal()"
                            class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Nettoyer
                        </button>
                    </div>
                </div>

                <!-- MESSAGES FLASH -->
                <?php if (isset($_SESSION['success'])): ?>
                <div
                    class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative animate-pulse">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
                <?php endif; ?>

                <!-- STATISTIQUES -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-blue-100 text-sm">Logs activité</p>
                                <h3 class="text-3xl font-bold"><?php echo number_format($total_logs); ?></h3>
                                <p class="text-blue-100 text-xs mt-1">7 derniers jours</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-list-alt text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-green-100 text-sm">Fichiers log</p>
                                <h3 class="text-3xl font-bold"><?php echo $log_stats['total_files']; ?></h3>
                                <p class="text-green-100 text-xs mt-1">
                                    <?php echo $log_stats['total_size_formatted']; ?>
                                </p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-file-alt text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-purple-100 text-sm">Dernier log</p>
                                <h3 class="text-2xl font-bold truncate max-w-[150px]">
                                    <?php echo $log_stats['last_modified'] ? date('H:i', strtotime($log_stats['last_modified'])) : 'N/A'; ?>
                                </h3>
                                <p class="text-purple-100 text-xs mt-1">
                                    <?php echo $log_stats['last_modified'] ? date('d/m/Y', strtotime($log_stats['last_modified'])) : ''; ?>
                                </p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-clock text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-5 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-red-100 text-sm">Erreurs (24h)</p>
                                <h3 class="text-3xl font-bold">
                                    <?php echo array_sum(array_column($error_summary, 'count')); ?>
                                </h3>
                                <p class="text-red-100 text-xs mt-1"><?php echo count($error_summary); ?> types</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GRAPHIQUES ET RÉSUMÉS -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Activité utilisateur (24h) -->
                    <div class="bg-white rounded-xl shadow-lg p-6 lg:col-span-2">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-chart-line text-green-500 mr-2"></i>
                            Activité utilisateur (24h)
                        </h2>
                        <div class="chart-container">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>

                    <!-- Résumé des erreurs -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                            Erreurs fréquentes (24h)
                        </h2>
                        <div class="space-y-4">
                            <?php if (empty($error_summary)): ?>
                            <p class="text-sm text-gray-500 text-center py-4">
                                <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i><br>
                                Aucune erreur détectée
                            </p>
                            <?php else: ?>
                            <?php foreach ($error_summary as $error): ?>
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm font-medium text-gray-700 truncate max-w-[150px]"
                                        title="<?php echo htmlspecialchars($error['activity_type']); ?>">
                                        <?php echo htmlspecialchars($error['activity_type']); ?>
                                    </span>
                                    <span class="text-sm font-bold text-red-600"><?php echo $error['count']; ?></span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-red-500 h-2 rounded-full"
                                        style="width: <?php echo ($error['count'] / max($error_summary[0]['count'], 1)) * 100; ?>%">
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1"><?php echo $error['users']; ?> utilisateur(s)
                                </p>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- TABS NAVIGATION -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                    <div class="flex overflow-x-auto">
                        <button onclick="showTab('activity')" id="tab-activity"
                            class="tab-button active px-6 py-4 text-sm font-medium whitespace-nowrap bg-green-500 text-white">
                            <i class="fas fa-list-ul mr-2"></i>Logs d'activité
                        </button>
                        <button onclick="showTab('files')" id="tab-files"
                            class="tab-button px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-folder-open mr-2"></i>Fichiers de log
                        </button>
                        <button onclick="showTab('database')" id="tab-database"
                            class="tab-button px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-database mr-2"></i>Base de données
                        </button>
                        <button onclick="showTab('system')" id="tab-system"
                            class="tab-button px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-server mr-2"></i>Logs système
                        </button>
                        <button onclick="showTab('archive')" id="tab-archive"
                            class="tab-button px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-archive mr-2"></i>Archive
                        </button>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: LOGS D'ACTIVITÉ -->
                <!-- ========================================= -->
                <div id="tab-activity-content" class="tab-content">
                    <!-- FILTRES -->
                    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                        <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <input type="hidden" name="tab" value="activity">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Utilisateur</label>
                                <select name="user"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="0">Tous</option>
                                    <?php foreach ($users as $user): ?>
                                    <option value="<?php echo $user['id']; ?>"
                                        <?php echo $user_filter == $user['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                                <select name="action"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="">Toutes</option>
                                    <?php foreach (array_slice($action_types, 0, 20) as $type): ?>
                                    <option value="<?php echo htmlspecialchars($type); ?>"
                                        <?php echo $action_filter == $type ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($type); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">IP</label>
                                <select name="ip"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="">Toutes</option>
                                    <?php foreach ($ip_addresses as $ip): ?>
                                    <option value="<?php echo $ip; ?>"
                                        <?php echo $ip_filter == $ip ? 'selected' : ''; ?>>
                                        <?php echo $ip; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                                <div class="flex">
                                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                        placeholder="Description, données..."
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500">
                                    <button type="submit"
                                        class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <a href="logs.php?tab=activity"
                                        class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                                <input type="text" name="date_from" value="<?php echo $date_from; ?>"
                                    class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                    placeholder="AAAA-MM-JJ">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                                <input type="text" name="date_to" value="<?php echo $date_to; ?>"
                                    class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"
                                    placeholder="AAAA-MM-JJ">
                            </div>

                            <div class="flex items-end">
                                <button type="button" onclick="resetFilters()"
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                                    <i class="fas fa-undo mr-2"></i>Réinitialiser
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- LISTE DES LOGS D'ACTIVITÉ -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date/Heure</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Utilisateur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Action</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Description</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            IP</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Détails</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php if (empty($activity_logs)): ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p>Aucun log d'activité trouvé</p>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($activity_logs as $log): ?>
                                    <tr class="hover:bg-gray-50 log-entry 
                                                <?php 
                                                if (strpos($log['activity_type'], 'error') !== false) echo 'log-error';
                                                elseif (strpos($log['activity_type'], 'warning') !== false) echo 'log-warning';
                                                elseif (strpos($log['activity_type'], 'success') !== false) echo 'log-success';
                                                elseif (strpos($log['activity_type'], 'debug') !== false) echo 'log-debug';
                                                else echo 'log-info';
                                                ?>">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('d/m/Y H:i:s', strtotime($log['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if ($log['user_id']): ?>
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <?php if ($log['avatar']): ?>
                                                    <img class="h-8 w-8 rounded-full"
                                                        src="<?php echo htmlspecialchars($log['avatar']); ?>" alt="">
                                                    <?php else: ?>
                                                    <div
                                                        class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                                        <i class="fas fa-user text-gray-500 text-xs"></i>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ml-3">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        <?php echo htmlspecialchars($log['first_name'] . ' ' . $log['last_name']); ?>
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        <?php echo htmlspecialchars($log['role'] ?? ''); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php else: ?>
                                            <span class="text-sm text-gray-500 italic">Système</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo getLogLevelBadge($log['activity_type']); ?>">
                                                <i
                                                    class="fas <?php echo getLogIcon($log['activity_type']); ?> mr-1"></i>
                                                <?php echo htmlspecialchars($log['activity_type']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 max-w-xs truncate"
                                                title="<?php echo htmlspecialchars($log['description']); ?>">
                                                <?php echo htmlspecialchars($log['description']); ?>
                                            </div>
                                            <?php if ($log['url']): ?>
                                            <div class="text-xs text-gray-500 truncate max-w-xs">
                                                <i class="fas fa-link mr-1"></i>
                                                <?php echo htmlspecialchars($log['url']); ?>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $log['ip_address'] ?? 'N/A'; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <button
                                                onclick="showLogDetails(<?php echo htmlspecialchars(json_encode($log)); ?>)"
                                                class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION -->
                        <?php if ($total_pages > 1): ?>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-700">
                                    Page <?php echo $page; ?> sur <?php echo $total_pages; ?>
                                    (<?php echo number_format($total_logs); ?> logs)
                                </div>
                                <div class="flex space-x-2">
                                    <?php if ($page > 1): ?>
                                    <a href="?page=<?php echo $page-1; ?>&user=<?php echo $user_filter; ?>&action=<?php echo urlencode($action_filter); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&ip=<?php echo urlencode($ip_filter); ?>&search=<?php echo urlencode($search); ?>&tab=activity"
                                        class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                        <i class="fas fa-chevron-left mr-1"></i>Précédent
                                    </a>
                                    <?php endif; ?>

                                    <?php
                                    $start = max(1, $page - 2);
                                    $end = min($total_pages, $page + 2);
                                    for ($i = $start; $i <= $end; $i++):
                                    ?>
                                    <a href="?page=<?php echo $i; ?>&user=<?php echo $user_filter; ?>&action=<?php echo urlencode($action_filter); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&ip=<?php echo urlencode($ip_filter); ?>&search=<?php echo urlencode($search); ?>&tab=activity"
                                        class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                        <?php echo $i; ?>
                                    </a>
                                    <?php endfor; ?>

                                    <?php if ($page < $total_pages): ?>
                                    <a href="?page=<?php echo $page+1; ?>&user=<?php echo $user_filter; ?>&action=<?php echo urlencode($action_filter); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&ip=<?php echo urlencode($ip_filter); ?>&search=<?php echo urlencode($search); ?>&tab=activity"
                                        class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                        Suivant<i class="fas fa-chevron-right ml-1"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: FICHIERS DE LOG -->
                <!-- ========================================= -->
                <div id="tab-files-content" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                        <!-- Statistiques fichiers -->
                        <div
                            class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-indigo-100 text-sm">Espace total</p>
                                    <h3 class="text-3xl font-bold mt-2">
                                        <?php echo $log_stats['total_size_formatted']; ?></h3>
                                    <p class="text-indigo-100 text-xs mt-2"><?php echo $log_stats['total_files']; ?>
                                        fichiers</p>
                                </div>
                                <div class="bg-white/20 p-3 rounded-lg">
                                    <i class="fas fa-hdd text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-purple-100 text-sm">Espace archive</p>
                                    <h3 class="text-3xl font-bold mt-2">
                                        <?php echo $log_stats['archive_size_formatted']; ?></h3>
                                    <p class="text-purple-100 text-xs mt-2">
                                        <?php echo $log_stats['archive_files']; ?>
                                        fichiers</p>
                                </div>
                                <div class="bg-white/20 p-3 rounded-lg">
                                    <i class="fas fa-archive text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-green-100 text-sm">Dernier log</p>
                                    <h3 class="text-2xl font-bold mt-2 truncate max-w-[180px]">
                                        <?php echo !empty($log_files) ? $log_files[0]['name'] : 'Aucun'; ?>
                                    </h3>
                                    <p class="text-green-100 text-xs mt-2">
                                        <?php echo !empty($log_files) ? $log_files[0]['modified'] : ''; ?>
                                    </p>
                                </div>
                                <div class="bg-white/20 p-3 rounded-lg">
                                    <i class="fas fa-clock text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions sur les logs -->
                    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                        <h3 class="text-md font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-tools text-orange-500 mr-2"></i>
                            Actions de maintenance
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <form method="POST" class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-700 mb-2">Archiver les anciens logs</h4>
                                <p class="text-sm text-gray-600 mb-3">Déplacer les logs de plus de</p>
                                <div class="flex space-x-2">
                                    <input type="number" name="archive_days" value="30" min="1" max="365"
                                        class="w-20 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    <span class="text-sm text-gray-600 self-center">jours</span>
                                    <button type="submit" name="archive_logs"
                                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 text-sm">
                                        <i class="fas fa-archive mr-1"></i>Archiver
                                    </button>
                                </div>
                            </form>

                            <form method="POST" class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-700 mb-2">Nettoyer la base</h4>
                                <p class="text-sm text-gray-600 mb-3">Supprimer les logs de plus de</p>
                                <div class="flex space-x-2">
                                    <input type="number" name="clean_days" value="90" min="30" max="365"
                                        class="w-20 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    <span class="text-sm text-gray-600 self-center">jours</span>
                                    <button type="submit" name="clean_database"
                                        class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 text-sm"
                                        onclick="return confirm('Supprimer définitivement les logs de la base de données ?')">
                                        <i class="fas fa-trash mr-1"></i>Nettoyer
                                    </button>
                                </div>
                            </form>

                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-700 mb-2">Tout supprimer</h4>
                                <p class="text-sm text-gray-600 mb-3">Supprimer tous les fichiers de log</p>
                                <a href="?delete_all=1&confirm=DELETE_ALL_LOGS"
                                    class="inline-block px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm"
                                    onclick="return confirm('⚠️ Supprimer TOUS les fichiers de log ?\n\nCette action est irréversible.')">
                                    <i class="fas fa-trash-alt mr-1"></i>Tout supprimer
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des fichiers de log -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php if (empty($log_files)): ?>
                        <div class="col-span-full bg-white rounded-xl shadow-lg p-12 text-center">
                            <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun fichier de log</h3>
                            <p class="text-gray-600">Le répertoire de logs est vide.</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($log_files as $file): ?>
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden log-file-card">
                            <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center text-white">
                                        <i class="fas fa-file-alt mr-2"></i>
                                        <span class="font-mono text-sm truncate max-w-[150px]"
                                            title="<?php echo $file['name']; ?>">
                                            <?php echo $file['name']; ?>
                                        </span>
                                    </div>
                                    <span class="text-xs text-gray-300">
                                        <?php echo $file['permissions']; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between text-sm mb-3">
                                    <span class="text-gray-600">
                                        <i class="fas fa-weight-hanging mr-1"></i>
                                        <?php echo $file['size_formatted']; ?>
                                    </span>
                                    <span class="text-gray-600">
                                        <i class="fas fa-clock mr-1"></i>
                                        <?php echo date('d/m/Y H:i', strtotime($file['modified'])); ?>
                                    </span>
                                </div>

                                <div class="flex justify-end space-x-2">
                                    <a href="?view=<?php echo urlencode($file['name']); ?>" target="_blank"
                                        class="px-3 py-1.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600">
                                        <i class="fas fa-eye mr-1"></i>Voir
                                    </a>
                                    <a href="?download=<?php echo urlencode($file['name']); ?>"
                                        class="px-3 py-1.5 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600">
                                        <i class="fas fa-download mr-1"></i>Télécharger
                                    </a>
                                    <form method="POST" class="inline"
                                        onsubmit="return confirm('Vider ce fichier de log ?')">
                                        <input type="hidden" name="filename" value="<?php echo $file['name']; ?>">
                                        <button type="submit" name="clear_log"
                                            class="px-3 py-1.5 bg-orange-500 text-white text-sm rounded-lg hover:bg-orange-600">
                                            <i class="fas fa-eraser mr-1"></i>Vider
                                        </button>
                                    </form>
                                    <form method="POST" class="inline"
                                        onsubmit="return confirm('Supprimer ce fichier de log ?')">
                                        <input type="hidden" name="filename" value="<?php echo $file['name']; ?>">
                                        <button type="submit" name="delete_log"
                                            class="px-3 py-1.5 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600">
                                            <i class="fas fa-trash mr-1"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: BASE DE DONNÉES -->
                <!-- ========================================= -->
                <div id="tab-database-content" class="tab-content hidden">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                                <i class="fas fa-database text-blue-500 mr-2"></i>
                                Statistiques de la base de données
                            </h2>
                        </div>

                        <?php
                        // Statistiques DB
                        $db_stats = [];
                        
                        // Taille des tables
                        $stmt = $db->query("
                            SELECT 
                                table_name,
                                ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb,
                                table_rows AS rows_count,
                                create_time
                            FROM information_schema.tables
                            WHERE table_schema = '" . DB_NAME . "'
                            ORDER BY size_mb DESC
                        ");
                        $db_stats['tables'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        // Taille totale
                        $stmt = $db->query("
                            SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as total_mb
                            FROM information_schema.tables
                            WHERE table_schema = '" . DB_NAME . "'
                        ");
                        $db_stats['total_mb'] = $stmt->fetch()['total_mb'] ?? 0;
                        
                        // Nombre total de tables
                        $db_stats['total_tables'] = count($db_stats['tables']);
                        
                        // Dernier dump
                        $dump_dir = ROOT_PATH . 'backups/';
                        $db_stats['last_backup'] = 'Jamais';
                        if (is_dir($dump_dir)) {
                            $files = glob($dump_dir . '*.sql');
                            if (!empty($files)) {
                                $latest = max($files);
                                $db_stats['last_backup'] = date('d/m/Y H:i', filemtime($latest));
                                $db_stats['last_backup_file'] = basename($latest);
                                $db_stats['last_backup_size'] = formatBytes(filesize($latest));
                            }
                        }
                        ?>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-blue-600 text-sm">Taille totale</p>
                                        <h3 class="text-2xl font-bold text-blue-800">
                                            <?php echo $db_stats['total_mb']; ?> MB</h3>
                                    </div>
                                    <div class="bg-blue-100 p-3 rounded-lg">
                                        <i class="fas fa-database text-blue-600 text-xl"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-green-50 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-green-600 text-sm">Nombre de tables</p>
                                        <h3 class="text-2xl font-bold text-green-800">
                                            <?php echo $db_stats['total_tables']; ?></h3>
                                    </div>
                                    <div class="bg-green-100 p-3 rounded-lg">
                                        <i class="fas fa-table text-green-600 text-xl"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-purple-50 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-purple-600 text-sm">Dernier backup</p>
                                        <h3 class="text-lg font-bold text-purple-800">
                                            <?php echo $db_stats['last_backup']; ?></h3>
                                    </div>
                                    <div class="bg-purple-100 p-3 rounded-lg">
                                        <i class="fas fa-archive text-purple-600 text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Table</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Lignes</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Taille (MB)</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Création</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($db_stats['tables'] as $table): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-mono text-sm text-gray-900">
                                                <?php echo $table['table_name']; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo number_format($table['rows_count'] ?? 0); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $table['size_mb']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $table['create_time'] ? date('d/m/Y', strtotime($table['create_time'])) : 'N/A'; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: LOGS SYSTÈME -->
                <!-- ========================================= -->
                <div id="tab-system-content" class="tab-content hidden">
                    <div class="grid grid-cols-1 gap-6">
                        <?php
                        $system_logs = getSystemLogs(100);
                        ?>

                        <?php if (!empty($system_logs['php'])): ?>
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4">
                                <h3 class="text-lg font-bold text-white flex items-center">
                                    <i class="fas fa-code mr-2"></i>
                                    Logs PHP
                                </h3>
                            </div>
                            <div class="code-preview">
                                <?php foreach ($system_logs['php'] as $line): ?>
                                <div class="border-b border-gray-800 pb-1 mb-1">
                                    <?php echo htmlspecialchars($line); ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($system_logs['error'])): ?>
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-orange-600 to-orange-800 px-6 py-4">
                                <h3 class="text-lg font-bold text-white flex items-center">
                                    <i class="fas fa-server mr-2"></i>
                                    Logs serveur (erreurs)
                                </h3>
                            </div>
                            <div class="code-preview">
                                <?php foreach (array_slice($system_logs['error'], 0, 50) as $line): ?>
                                <div class="border-b border-gray-800 pb-1 mb-1">
                                    <?php echo htmlspecialchars($line); ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($system_logs['access'])): ?>
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
                                <h3 class="text-lg font-bold text-white flex items-center">
                                    <i class="fas fa-globe mr-2"></i>
                                    Logs accès
                                </h3>
                            </div>
                            <div class="code-preview">
                                <?php foreach (array_slice($system_logs['access'], 0, 50) as $line): ?>
                                <div class="border-b border-gray-800 pb-1 mb-1">
                                    <?php echo htmlspecialchars($line); ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($system_logs['php']) && empty($system_logs['error']) && empty($system_logs['access'])): ?>
                        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun log système</h3>
                            <p class="text-gray-600">Les logs système ne sont pas disponibles ou accessibles.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: ARCHIVE -->
                <!-- ========================================= -->
                <div id="tab-archive-content" class="tab-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-archive text-purple-500 mr-2"></i>
                            Logs archivés
                        </h2>

                        <?php
                        $archive_dir = ROOT_PATH . 'logs/archive/';
                        $archive_files = [];
                        
                        if (is_dir($archive_dir)) {
                            $files = glob($archive_dir . '*.log');
                            foreach ($files as $file) {
                                $archive_files[] = [
                                    'name' => basename($file),
                                    'path' => $file,
                                    'size' => filesize($file),
                                    'size_formatted' => formatBytes(filesize($file)),
                                    'modified' => date('Y-m-d H:i:s', filemtime($file))
                                ];
                            }
                            // Trier par date (plus récent en premier)
                            usort($archive_files, function($a, $b) {
                                return strtotime($b['modified']) - strtotime($a['modified']);
                            });
                        }
                        ?>

                        <?php if (empty($archive_files)): ?>
                        <div class="text-center py-8">
                            <i class="fas fa-archive text-5xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500">Aucun fichier archivé</p>
                        </div>
                        <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Fichier</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date archive</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Taille</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($archive_files as $file): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <i class="fas fa-file-archive text-gray-400 mr-2"></i>
                                                <span class="text-sm font-mono text-gray-900">
                                                    <?php echo $file['name']; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('d/m/Y H:i', strtotime($file['modified'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $file['size_formatted']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="<?php echo $file['path']; ?>" download
                                                class="text-green-600 hover:text-green-900 mr-3">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <a href="#"
                                                onclick="deleteArchiveFile('<?php echo basename($file['path']); ?>')"
                                                class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- MODALS -->
    <!-- ========================================= -->

    <!-- MODAL DÉTAILS LOG -->
    <div id="logDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    Détails du log
                </h3>
                <button onclick="closeLogDetailsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="logDetailsContent" class="space-y-4">
                <!-- Rempli dynamiquement -->
            </div>

            <div class="flex justify-end mt-6">
                <button onclick="closeLogDetailsModal()"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL EXPORT -->
    <div id="exportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-download text-purple-500 mr-2"></i>
                    Exporter les logs
                </h3>
                <button onclick="closeExportModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Type d'export
                    </label>
                    <select name="export_type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="activity">Logs d'activité (CSV/JSON)</option>
                        <option value="files">Fichiers de log (ZIP)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Format
                    </label>
                    <select name="export_format"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="csv">CSV</option>
                        <option value="json">JSON</option>
                        <option value="zip">ZIP</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeExportModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" name="export_logs"
                        class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                        <i class="fas fa-download mr-2"></i>Exporter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL NETTOYAGE -->
    <div id="cleanupModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-trash text-orange-500 mr-2"></i>
                    Nettoyer les logs
                </h3>
                <button onclick="closeCleanupModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Type de nettoyage
                    </label>
                    <select name="cleanup_type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                        <option value="archive">Archiver les anciens logs</option>
                        <option value="database">Nettoyer la base de données</option>
                        <option value="files">Supprimer les fichiers de log</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Période (jours)
                    </label>
                    <input type="number" name="days" value="30" min="1" max="365"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Cette action est irréversible. Une sauvegarde est recommandée.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeCleanupModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" name="cleanup_logs"
                        class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600"
                        onclick="return confirm('Confirmer le nettoyage ?')">
                        <i class="fas fa-trash mr-2"></i>Nettoyer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // =========================================
    // INITIALISATION
    // =========================================
    $(document).ready(function() {
        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Datepickers
        flatpickr(".datepicker", {
            locale: "fr",
            dateFormat: "Y-m-d",
            allowInput: true
        });

        // Restaurer le dernier onglet actif
        var activeTab = localStorage.getItem('activeLogsTab') || 'activity';
        showTab(activeTab);

        // Auto-submit filters
        $('select[name="user"], select[name="action"], select[name="ip"]').change(function() {
            $('#filterForm').submit();
        });

        // Graphique d'activité
        initActivityChart();
    });

    // =========================================
    // GESTION DES TABS
    // =========================================
    function showTab(tabName) {
        // Cacher tous les contenus
        $('.tab-content').addClass('hidden');

        // Désactiver tous les tabs
        $('.tab-button').removeClass('active bg-green-500 text-white');
        $('.tab-button').addClass('text-gray-600');

        // Afficher le contenu sélectionné
        $(`#tab-${tabName}-content`).removeClass('hidden');

        // Activer le tab sélectionné
        $(`#tab-${tabName}`).addClass('active bg-green-500 text-white');
        $(`#tab-${tabName}`).removeClass('text-gray-600');

        // Sauvegarder dans localStorage
        localStorage.setItem('activeLogsTab', tabName);
    }

    // =========================================
    // GRAPHIQUE D'ACTIVITÉ
    // =========================================
    function initActivityChart() {
        var ctx = document.getElementById('activityChart');
        if (ctx) {
            ctx = ctx.getContext('2d');

            var hours = [];
            var actions = [];
            var users = [];

            <?php foreach ($user_activity as $activity): ?>
            hours.push('<?php echo $activity['hour']; ?>');
            actions.push(<?php echo $activity['total_actions']; ?>);
            users.push(<?php echo $activity['active_users']; ?>);
            <?php endforeach; ?>

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: hours,
                    datasets: [{
                            label: 'Actions',
                            data: actions,
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Utilisateurs actifs',
                            data: users,
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Nombre d\'actions'
                            }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false
                            },
                            title: {
                                display: true,
                                text: 'Utilisateurs'
                            }
                        }
                    }
                }
            });
        }
    }

    // =========================================
    // DÉTAILS LOG
    // =========================================
    function showLogDetails(log) {
        var html = `
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">ID</p>
                            <p class="text-sm font-medium">${log.id}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Date/Heure</p>
                            <p class="text-sm font-medium">${log.created_at}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Utilisateur</p>
                            <p class="text-sm font-medium">${log.first_name ? log.first_name + ' ' + log.last_name : 'Système'}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm font-medium">${log.email || 'N/A'}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Action</p>
                            <span class="px-2 py-1 text-xs rounded-full ${getLogLevelClass(log.activity_type)}">
                                ${log.activity_type}
                            </span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">IP</p>
                            <p class="text-sm font-mono">${log.ip_address || 'N/A'}</p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <p class="text-xs text-gray-500">Description</p>
                        <p class="text-sm bg-white p-3 rounded-lg border mt-1">${log.description}</p>
                    </div>
                    
                    ${log.url ? `
                    <div class="mt-4">
                        <p class="text-xs text-gray-500">URL</p>
                        <p class="text-sm font-mono bg-gray-100 p-2 rounded-lg">${log.url}</p>
                    </div>
                    ` : ''}
                    
                    ${log.user_agent ? `
                    <div class="mt-4">
                        <p class="text-xs text-gray-500">User Agent</p>
                        <p class="text-sm text-gray-600">${log.user_agent}</p>
                    </div>
                    ` : ''}
                    
                    ${log.additional_data ? `
                    <div class="mt-4">
                        <p class="text-xs text-gray-500">Données supplémentaires</p>
                        <pre class="text-xs bg-gray-900 text-gray-100 p-3 rounded-lg overflow-x-auto mt-1">${JSON.stringify(JSON.parse(log.additional_data), null, 2)}</pre>
                    </div>
                    ` : ''}
                </div>
            `;

        $('#logDetailsContent').html(html);
        $('#logDetailsModal').removeClass('hidden');
    }

    function getLogLevelClass(level) {
        level = level.toLowerCase();
        if (level.includes('error')) return 'bg-red-100 text-red-800';
        if (level.includes('warning')) return 'bg-yellow-100 text-yellow-800';
        if (level.includes('success')) return 'bg-green-100 text-green-800';
        if (level.includes('debug')) return 'bg-purple-100 text-purple-800';
        return 'bg-blue-100 text-blue-800';
    }

    function closeLogDetailsModal() {
        $('#logDetailsModal').addClass('hidden');
    }

    // =========================================
    // MODALS
    // =========================================
    function openExportModal() {
        $('#exportModal').removeClass('hidden');
    }

    function closeExportModal() {
        $('#exportModal').addClass('hidden');
    }

    function openCleanupModal() {
        $('#cleanupModal').removeClass('hidden');
    }

    function closeCleanupModal() {
        $('#cleanupModal').addClass('hidden');
    }

    // =========================================
    // FILTRES
    // =========================================
    function resetFilters() {
        window.location.href = 'logs.php?tab=activity';
    }

    // =========================================
    // SUPPRESSION FICHIER ARCHIVE
    // =========================================
    function deleteArchiveFile(filename) {
        if (confirm(`Supprimer définitivement ${filename} ?`)) {
            $.ajax({
                url: 'ajax/delete_archive.php',
                method: 'POST',
                data: {
                    filename: filename
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Erreur lors de la suppression');
                    }
                }
            });
        }
    }

    // =========================================
    // FERMETURE DES MODALS AU CLIC EXTERIEUR
    // =========================================
    window.onclick = function(event) {
        var logModal = document.getElementById('logDetailsModal');
        var exportModal = document.getElementById('exportModal');
        var cleanupModal = document.getElementById('cleanupModal');

        if (event.target == logModal) closeLogDetailsModal();
        if (event.target == exportModal) closeExportModal();
        if (event.target == cleanupModal) closeCleanupModal();
    }

    // =========================================
    // RAFRAÎCHISSEMENT AUTOMATIQUE
    // =========================================
    setInterval(function() {
        var activeTab = localStorage.getItem('activeLogsTab');
        if (activeTab === 'activity') {
            // Recharger les logs d'activité toutes les 30 secondes
            location.reload();
        }
    }, 30000);
    </script>
</body>

</html>