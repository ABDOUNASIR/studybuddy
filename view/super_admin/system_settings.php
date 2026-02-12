<?php
// view/super_admin/system_settings.php
// Configuration complète du système
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

requireSuperAdmin();

$db = getDatabaseConnection();

// =============================================
// FONCTIONS INTÉGRÉES
//=============================================

function getSettingValue($key, $default = '') {
    $db = getDatabaseConnection();
    $stmt = $db->prepare("SELECT setting_value, setting_type FROM system_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        $value = $result['setting_value'];
        $type = $result['setting_type'];
        
        switch($type) {
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'integer':
                return (int)$value;
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }
    
    return $default;
}

function updateSetting($key, $value, $type = 'string', $description = null) {
    $db = getDatabaseConnection();
    
    // Formater la valeur selon le type
    switch($type) {
        case 'boolean':
            $value = $value ? '1' : '0';
            break;
        case 'json':
            if (is_array($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            break;
    }
    
    // Vérifier si le paramètre existe
    $check = $db->prepare("SELECT id FROM system_settings WHERE setting_key = ?");
    $check->execute([$key]);
    
    if ($check->rowCount() > 0) {
        $sql = "UPDATE system_settings SET setting_value = ?, setting_type = ?, updated_at = NOW()";
        $params = [$value, $type];
        
        if ($description !== null) {
            $sql .= ", description = ?";
            $params[] = $description;
        }
        
        $sql .= " WHERE setting_key = ?";
        $params[] = $key;
        
        $stmt = $db->prepare($sql);
        return $stmt->execute($params);
    } else {
        $stmt = $db->prepare("
            INSERT INTO system_settings (setting_key, setting_value, setting_type, description, created_at, updated_at)
            VALUES (?, ?, ?, ?, NOW(), NOW())
        ");
        return $stmt->execute([$key, $value, $type, $description]);
    }
}

function deleteSetting($key) {
    $db = getDatabaseConnection();
    $stmt = $db->prepare("DELETE FROM system_settings WHERE setting_key = ?");
    return $stmt->execute([$key]);
}

function logSettingChange($user_id, $key, $old_value, $new_value) {
    $db = getDatabaseConnection();
    
    // Créer la table si elle n'existe pas
    $db->exec("
        CREATE TABLE IF NOT EXISTS settings_history (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            setting_key VARCHAR(100) NOT NULL,
            old_value TEXT,
            new_value TEXT,
            changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ip_address VARCHAR(45),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_setting_key (setting_key),
            INDEX idx_changed_at (changed_at)
        )
    ");
    
    $stmt = $db->prepare("
        INSERT INTO settings_history (user_id, setting_key, old_value, new_value, ip_address)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $user_id,
        $key,
        is_array($old_value) ? json_encode($old_value) : $old_value,
        is_array($new_value) ? json_encode($new_value) : $new_value,
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}

function getSettingsHistory($key = null, $limit = 50) {
    $db = getDatabaseConnection();
    
    $sql = "
        SELECT 
            sh.*,
            u.first_name,
            u.last_name,
            u.email
        FROM settings_history sh
        LEFT JOIN users u ON sh.user_id = u.id
    ";
    
    $params = [];
    
    if ($key) {
        $sql .= " WHERE sh.setting_key = ?";
        $params[] = $key;
    }
    
    $sql .= " ORDER BY sh.changed_at DESC LIMIT ?";
    $params[] = $limit;
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function backupSettings() {
    $db = getDatabaseConnection();
    
    $stmt = $db->query("SELECT * FROM system_settings ORDER BY setting_key");
    $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $backup = [
        'date' => date('Y-m-d H:i:s'),
        'version' => '1.0',
        'settings' => $settings
    ];
    
    return $backup;
}

function restoreSettings($backup_data) {
    $db = getDatabaseConnection();
    
    if (!isset($backup_data['settings']) || !is_array($backup_data['settings'])) {
        return false;
    }
    
    $success = true;
    
    foreach ($backup_data['settings'] as $setting) {
        $result = updateSetting(
            $setting['setting_key'],
            $setting['setting_value'],
            $setting['setting_type'],
            $setting['description'] ?? null
        );
        
        if (!$result) {
            $success = false;
        }
    }
    
    return $success;
}

function getSystemInfo() {
    $info = [];
    
    // Version PHP
    $info['php_version'] = phpversion();
    $info['php_extensions'] = get_loaded_extensions();
    
    // Version MySQL
    $db = getDatabaseConnection();
    $stmt = $db->query("SELECT VERSION() as version");
    $info['mysql_version'] = $stmt->fetch()['version'];
    
    // Informations serveur
    $info['server_software'] = $_SERVER['SERVER_SOFTWARE'] ?? 'N/A';
    $info['server_protocol'] = $_SERVER['SERVER_PROTOCOL'] ?? 'N/A';
    $info['server_name'] = $_SERVER['SERVER_NAME'] ?? 'N/A';
    $info['server_port'] = $_SERVER['SERVER_PORT'] ?? 'N/A';
    $info['document_root'] = $_SERVER['DOCUMENT_ROOT'] ?? 'N/A';
    
    // Espace disque
    $info['disk_total'] = disk_total_space('/');
    $info['disk_free'] = disk_free_space('/');
    $info['disk_used'] = $info['disk_total'] - $info['disk_free'];
    $info['disk_used_percent'] = round(($info['disk_used'] / $info['disk_total']) * 100, 2);
    
    // Mémoire
    $info['memory_limit'] = ini_get('memory_limit');
    $info['max_execution_time'] = ini_get('max_execution_time');
    $info['upload_max_filesize'] = ini_get('upload_max_filesize');
    $info['post_max_size'] = ini_get('post_max_size');
    
    // Session
    $info['session_save_path'] = session_save_path();
    $info['session_gc_maxlifetime'] = ini_get('session.gc_maxlifetime');
    
    // Timezone
    $info['date_timezone'] = date_default_timezone_get();
    $info['current_time'] = date('Y-m-d H:i:s');
    
    return $info;
}

function testEmailConfiguration($to_email) {
    require_once '../../config/config.php';
    
    $subject = "Test de configuration StudyBuddy";
    $message = "
        <html>
        <head>
            <title>Test de configuration email</title>
        </head>
        <body>
            <h2>Test de configuration SMTP</h2>
            <p>Cet email confirme que votre configuration email est correcte.</p>
            <p>Date du test : " . date('Y-m-d H:i:s') . "</p>
            <p>Plateforme : " . APP_NAME . "</p>
        </body>
        </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: ' . SMTP_FROM_NAME . ' <' . SMTP_FROM_EMAIL . '>' . "\r\n";
    
    return mail($to_email, $subject, $message, $headers);
}

function clearCache() {
    $cache_dirs = [
        ROOT_PATH . 'cache/',
        ROOT_PATH . 'tmp/',
        ROOT_PATH . 'uploads/temp/'
    ];
    
    $deleted = 0;
    
    foreach ($cache_dirs as $dir) {
        if (is_dir($dir)) {
            $files = glob($dir . '*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    if (unlink($file)) {
                        $deleted++;
                    }
                }
            }
        }
    }
    
    return $deleted;
}

// =============================================
// TRAITEMENT DES ACTIONS
// =============================================

// Récupérer tous les paramètres actuels
$settings = [];
$stmt = $db->query("SELECT * FROM system_settings ORDER BY setting_key");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['setting_key']] = $row;
}

// Récupérer l'historique
$history_limit = isset($_GET['history']) ? 100 : 20;
$settings_history = getSettingsHistory(null, $history_limit);

// Récupérer les informations système
$system_info = getSystemInfo();

// Récupérer les logs d'erreur
$error_logs = [];
$log_file = ROOT_PATH . 'logs/error.log';
if (file_exists($log_file)) {
    $lines = file($log_file);
    $error_logs = array_slice($lines, -50);
}

// =============================================
// TRAITEMENT DES POST REQUESTS
// =============================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ===== PARAMÈTRES GÉNÉRAUX =====
    if (isset($_POST['save_general'])) {
        $platform_name = sanitize($_POST['platform_name']);
        $platform_slogan = sanitize($_POST['platform_slogan']);
        $contact_email = sanitize($_POST['contact_email']);
        $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
        
        $old_values = [
            'platform_name' => getSettingValue('platform_name'),
            'platform_slogan' => getSettingValue('platform_slogan'),
            'contact_email' => getSettingValue('contact_email'),
            'maintenance_mode' => getSettingValue('maintenance_mode', 0)
        ];
        
        updateSetting('platform_name', $platform_name, 'string', 'Nom de la plateforme');
        updateSetting('platform_slogan', $platform_slogan, 'string', 'Slogan de la plateforme');
        updateSetting('contact_email', $contact_email, 'string', 'Email de contact');
        updateSetting('maintenance_mode', $maintenance_mode, 'boolean', 'Mode maintenance');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres généraux mis à jour.');
    }
    
    // ===== PARAMÈTRES DE SESSIONS =====
    if (isset($_POST['save_sessions'])) {
        $max_sessions_per_week = (int)$_POST['max_sessions_per_week'];
        $session_reminder_hours = (int)$_POST['session_reminder_hours'];
        $auto_cancel_hours = (int)$_POST['auto_cancel_hours'];
        $min_rating_public = (float)$_POST['min_rating_public'];
        $default_session_duration = (int)$_POST['default_session_duration'];
        $allow_cancellation_hours = (int)$_POST['allow_cancellation_hours'];
        
        $old_values = [
            'max_sessions_per_week' => getSettingValue('max_sessions_per_week', 10),
            'session_reminder_hours' => getSettingValue('session_reminder_hours', 24),
            'auto_cancel_hours' => getSettingValue('auto_cancel_hours', 2),
            'min_rating_public' => getSettingValue('min_rating_public', 3.5),
            'default_session_duration' => getSettingValue('default_session_duration', 60),
            'allow_cancellation_hours' => getSettingValue('allow_cancellation_hours', 2)
        ];
        
        updateSetting('max_sessions_per_week', $max_sessions_per_week, 'integer', 'Nombre maximum de sessions par semaine pour un mentor');
        updateSetting('session_reminder_hours', $session_reminder_hours, 'integer', 'Heures avant envoi du rappel de session');
        updateSetting('auto_cancel_hours', $auto_cancel_hours, 'integer', 'Heures avant annulation automatique si non confirmée');
        updateSetting('min_rating_public', $min_rating_public, 'integer', 'Note minimum pour affichage public des mentors');
        updateSetting('default_session_duration', $default_session_duration, 'integer', 'Durée par défaut des sessions (minutes)');
        updateSetting('allow_cancellation_hours', $allow_cancellation_hours, 'integer', 'Heures avant session pour annulation autorisée');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres des sessions mis à jour.');
    }
    
    // ===== PARAMÈTRES EMAIL =====
    if (isset($_POST['save_email'])) {
        $smtp_host = sanitize($_POST['smtp_host']);
        $smtp_port = (int)$_POST['smtp_port'];
        $smtp_username = sanitize($_POST['smtp_username']);
        $smtp_password = sanitize($_POST['smtp_password']);
        $smtp_from_email = sanitize($_POST['smtp_from_email']);
        $smtp_from_name = sanitize($_POST['smtp_from_name']);
        $smtp_encryption = sanitize($_POST['smtp_encryption']);
        $email_enabled = isset($_POST['email_enabled']) ? 1 : 0;
        
        $old_values = [
            'smtp_host' => getSettingValue('smtp_host', 'smtp.gmail.com'),
            'smtp_port' => getSettingValue('smtp_port', 587),
            'smtp_username' => getSettingValue('smtp_username'),
            'smtp_from_email' => getSettingValue('smtp_from_email'),
            'smtp_from_name' => getSettingValue('smtp_from_name', 'StudyBuddy'),
            'smtp_encryption' => getSettingValue('smtp_encryption', 'tls'),
            'email_enabled' => getSettingValue('email_enabled', 1)
        ];
        
        updateSetting('smtp_host', $smtp_host, 'string', 'Serveur SMTP');
        updateSetting('smtp_port', $smtp_port, 'integer', 'Port SMTP');
        updateSetting('smtp_username', $smtp_username, 'string', 'Nom d\'utilisateur SMTP');
        if (!empty($smtp_password)) {
            updateSetting('smtp_password', $smtp_password, 'string', 'Mot de passe SMTP');
        }
        updateSetting('smtp_from_email', $smtp_from_email, 'string', 'Email expéditeur');
        updateSetting('smtp_from_name', $smtp_from_name, 'string', 'Nom expéditeur');
        updateSetting('smtp_encryption', $smtp_encryption, 'string', 'Chiffrement SMTP');
        updateSetting('email_enabled', $email_enabled, 'boolean', 'Activer les emails');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres email mis à jour.');
    }
    
    // ===== PARAMÈTRES DE SÉCURITÉ =====
    if (isset($_POST['save_security'])) {
        $password_min_length = (int)$_POST['password_min_length'];
        $password_require_uppercase = isset($_POST['password_require_uppercase']) ? 1 : 0;
        $password_require_numbers = isset($_POST['password_require_numbers']) ? 1 : 0;
        $password_require_special = isset($_POST['password_require_special']) ? 1 : 0;
        $two_factor_enabled = isset($_POST['two_factor_enabled']) ? 1 : 0;
        $session_lifetime = (int)$_POST['session_lifetime'];
        $max_login_attempts = (int)$_POST['max_login_attempts'];
        $lockout_duration = (int)$_POST['lockout_duration'];
        $recaptcha_enabled = isset($_POST['recaptcha_enabled']) ? 1 : 0;
        $recaptcha_site_key = sanitize($_POST['recaptcha_site_key']);
        $recaptcha_secret_key = sanitize($_POST['recaptcha_secret_key']);
        
        $old_values = [
            'password_min_length' => getSettingValue('password_min_length', 8),
            'password_require_uppercase' => getSettingValue('password_require_uppercase', 1),
            'password_require_numbers' => getSettingValue('password_require_numbers', 1),
            'password_require_special' => getSettingValue('password_require_special', 0),
            'two_factor_enabled' => getSettingValue('two_factor_enabled', 0),
            'session_lifetime' => getSettingValue('session_lifetime', 7200),
            'max_login_attempts' => getSettingValue('max_login_attempts', 5),
            'lockout_duration' => getSettingValue('lockout_duration', 15),
            'recaptcha_enabled' => getSettingValue('recaptcha_enabled', 0),
            'recaptcha_site_key' => getSettingValue('recaptcha_site_key', ''),
            'recaptcha_secret_key' => getSettingValue('recaptcha_secret_key', '')
        ];
        
        updateSetting('password_min_length', $password_min_length, 'integer', 'Longueur minimale du mot de passe');
        updateSetting('password_require_uppercase', $password_require_uppercase, 'boolean', 'Exiger une majuscule');
        updateSetting('password_require_numbers', $password_require_numbers, 'boolean', 'Exiger un chiffre');
        updateSetting('password_require_special', $password_require_special, 'boolean', 'Exiger un caractère spécial');
        updateSetting('two_factor_enabled', $two_factor_enabled, 'boolean', 'Activer la double authentification');
        updateSetting('session_lifetime', $session_lifetime, 'integer', 'Durée de vie des sessions (secondes)');
        updateSetting('max_login_attempts', $max_login_attempts, 'integer', 'Tentatives de connexion max');
        updateSetting('lockout_duration', $lockout_duration, 'integer', 'Durée de blocage (minutes)');
        updateSetting('recaptcha_enabled', $recaptcha_enabled, 'boolean', 'Activer reCAPTCHA');
        updateSetting('recaptcha_site_key', $recaptcha_site_key, 'string', 'Clé site reCAPTCHA');
        updateSetting('recaptcha_secret_key', $recaptcha_secret_key, 'string', 'Clé secrète reCAPTCHA');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres de sécurité mis à jour.');
    }
    
    // ===== PARAMÈTRES DE NOTIFICATION =====
    if (isset($_POST['save_notifications'])) {
        $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
        $push_notifications = isset($_POST['push_notifications']) ? 1 : 0;
        $sms_notifications = isset($_POST['sms_notifications']) ? 1 : 0;
        $notification_frequency = sanitize($_POST['notification_frequency']);
        $digest_enabled = isset($_POST['digest_enabled']) ? 1 : 0;
        $digest_day = sanitize($_POST['digest_day']);
        $reminder_enabled = isset($_POST['reminder_enabled']) ? 1 : 0;
        
        $old_values = [
            'email_notifications' => getSettingValue('email_notifications', 1),
            'push_notifications' => getSettingValue('push_notifications', 1),
            'sms_notifications' => getSettingValue('sms_notifications', 0),
            'notification_frequency' => getSettingValue('notification_frequency', 'immédiat'),
            'digest_enabled' => getSettingValue('digest_enabled', 1),
            'digest_day' => getSettingValue('digest_day', 'monday'),
            'reminder_enabled' => getSettingValue('reminder_enabled', 1)
        ];
        
        updateSetting('email_notifications', $email_notifications, 'boolean', 'Activer notifications email');
        updateSetting('push_notifications', $push_notifications, 'boolean', 'Activer notifications push');
        updateSetting('sms_notifications', $sms_notifications, 'boolean', 'Activer notifications SMS');
        updateSetting('notification_frequency', $notification_frequency, 'string', 'Fréquence des notifications');
        updateSetting('digest_enabled', $digest_enabled, 'boolean', 'Activer le digest');
        updateSetting('digest_day', $digest_day, 'string', 'Jour du digest');
        updateSetting('reminder_enabled', $reminder_enabled, 'boolean', 'Activer les rappels');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres de notification mis à jour.');
    }
    
    // ===== PARAMÈTRES DE VISIOCONFÉRENCE =====
    if (isset($_POST['save_video'])) {
        $video_provider = sanitize($_POST['video_provider']);
        $jitsi_server = sanitize($_POST['jitsi_server']);
        $video_max_participants = (int)$_POST['video_max_participants'];
        $video_quality = sanitize($_POST['video_quality']);
        $video_auto_start = isset($_POST['video_auto_start']) ? 1 : 0;
        $video_waiting_room = isset($_POST['video_waiting_room']) ? 1 : 0;
        $video_recording = isset($_POST['video_recording']) ? 1 : 0;
        $video_screen_share = isset($_POST['video_screen_share']) ? 1 : 0;
        $video_chat_enabled = isset($_POST['video_chat_enabled']) ? 1 : 0;
        
        $old_values = [
            'video_provider' => getSettingValue('video_provider', 'jitsi'),
            'jitsi_server' => getSettingValue('jitsi_server', 'meet.jit.si'),
            'video_max_participants' => getSettingValue('video_max_participants', 10),
            'video_quality' => getSettingValue('video_quality', 'high'),
            'video_auto_start' => getSettingValue('video_auto_start', 1),
            'video_waiting_room' => getSettingValue('video_waiting_room', 1),
            'video_recording' => getSettingValue('video_recording', 0),
            'video_screen_share' => getSettingValue('video_screen_share', 1),
            'video_chat_enabled' => getSettingValue('video_chat_enabled', 1)
        ];
        
        updateSetting('video_provider', $video_provider, 'string', 'Fournisseur de visioconférence');
        updateSetting('jitsi_server', $jitsi_server, 'string', 'Serveur Jitsi');
        updateSetting('video_max_participants', $video_max_participants, 'integer', 'Participants max par session');
        updateSetting('video_quality', $video_quality, 'string', 'Qualité vidéo');
        updateSetting('video_auto_start', $video_auto_start, 'boolean', 'Démarrer automatiquement');
        updateSetting('video_waiting_room', $video_waiting_room, 'boolean', 'Salle d\'attente');
        updateSetting('video_recording', $video_recording, 'boolean', 'Autoriser enregistrement');
        updateSetting('video_screen_share', $video_screen_share, 'boolean', 'Autoriser partage écran');
        updateSetting('video_chat_enabled', $video_chat_enabled, 'boolean', 'Chat pendant visio');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres de visioconférence mis à jour.');
    }
    
    // ===== PARAMÈTRES DE PERFORMANCE =====
    if (isset($_POST['save_performance'])) {
        $cache_enabled = isset($_POST['cache_enabled']) ? 1 : 0;
        $cache_lifetime = (int)$_POST['cache_lifetime'];
        $debug_mode = isset($_POST['debug_mode']) ? 1 : 0;
        $log_level = sanitize($_POST['log_level']);
        $log_retention_days = (int)$_POST['log_retention_days'];
        $api_rate_limit = (int)$_POST['api_rate_limit'];
        $api_rate_period = (int)$_POST['api_rate_period'];
        
        $old_values = [
            'cache_enabled' => getSettingValue('cache_enabled', 1),
            'cache_lifetime' => getSettingValue('cache_lifetime', 3600),
            'debug_mode' => getSettingValue('debug_mode', 0),
            'log_level' => getSettingValue('log_level', 'error'),
            'log_retention_days' => getSettingValue('log_retention_days', 30),
            'api_rate_limit' => getSettingValue('api_rate_limit', 60),
            'api_rate_period' => getSettingValue('api_rate_period', 60)
        ];
        
        updateSetting('cache_enabled', $cache_enabled, 'boolean', 'Activer le cache');
        updateSetting('cache_lifetime', $cache_lifetime, 'integer', 'Durée de vie du cache (secondes)');
        updateSetting('debug_mode', $debug_mode, 'boolean', 'Mode debug');
        updateSetting('log_level', $log_level, 'string', 'Niveau de log');
        updateSetting('log_retention_days', $log_retention_days, 'integer', 'Conservation des logs (jours)');
        updateSetting('api_rate_limit', $api_rate_limit, 'integer', 'Limite de requêtes API');
        updateSetting('api_rate_period', $api_rate_period, 'integer', 'Période de limite API (secondes)');
        
        foreach ($old_values as $key => $old_value) {
            $new_value = $$key;
            if ($old_value != $new_value) {
                logSettingChange($_SESSION['user_id'], $key, $old_value, $new_value);
            }
        }
        
        redirectWithMessage('system_settings.php', 'success', 'Paramètres de performance mis à jour.');
    }
    
    // ===== ACTIONS SYSTÈME =====
    
    // Tester email
    if (isset($_POST['test_email'])) {
        $test_email = sanitize($_POST['test_email']);
        if (testEmailConfiguration($test_email)) {
            redirectWithMessage('system_settings.php', 'success', 'Email de test envoyé avec succès.');
        } else {
            redirectWithMessage('system_settings.php', 'error', 'Échec de l\'envoi de l\'email de test.');
        }
    }
    
    // Vider le cache
    if (isset($_POST['clear_cache'])) {
        $deleted = clearCache();
        logSettingChange($_SESSION['user_id'], 'cache_cleared', '', "Cache vidé: $deleted fichiers");
        redirectWithMessage('system_settings.php', 'success', "Cache vidé avec succès. $deleted fichiers supprimés.");
    }
    
    // Sauvegarder configuration
    if (isset($_POST['backup_settings'])) {
        $backup = backupSettings();
        $backup_json = json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=studybuddy_settings_backup_' . date('Y-m-d') . '.json');
        header('Content-Length: ' . strlen($backup_json));
        
        echo $backup_json;
        exit;
    }
    
    // Restaurer configuration
    if (isset($_POST['restore_settings']) && isset($_FILES['backup_file'])) {
        $file = $_FILES['backup_file'];
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $content = file_get_contents($file['tmp_name']);
            $backup_data = json_decode($content, true);
            
            if ($backup_data && restoreSettings($backup_data)) {
                logSettingChange($_SESSION['user_id'], 'settings_restored', '', 'Configuration restaurée depuis backup');
                redirectWithMessage('system_settings.php', 'success', 'Configuration restaurée avec succès.');
            } else {
                redirectWithMessage('system_settings.php', 'error', 'Fichier de sauvegarde invalide.');
            }
        } else {
            redirectWithMessage('system_settings.php', 'error', 'Erreur lors du téléchargement du fichier.');
        }
    }
    
    // Réinitialiser paramètres
    if (isset($_POST['reset_settings'])) {
        $confirm = $_POST['confirm'] ?? '';
        
        if ($confirm === 'RESET') {
            $db->exec("TRUNCATE TABLE system_settings");
            $db->exec("TRUNCATE TABLE settings_history");
            
            // Recréer les paramètres par défaut
            include_once '../../install/default_settings.php';
            
            logSettingChange($_SESSION['user_id'], 'settings_reset', '', 'Réinitialisation complète');
            redirectWithMessage('system_settings.php', 'success', 'Configuration réinitialisée aux valeurs par défaut.');
        } else {
            redirectWithMessage('system_settings.php', 'error', 'Confirmation incorrecte.');
        }
    }
    
    // Supprimer un paramètre
    if (isset($_POST['delete_setting'])) {
        $key = sanitize($_POST['setting_key']);
        $old_value = getSettingValue($key);
        
        if (deleteSetting($key)) {
            logSettingChange($_SESSION['user_id'], $key, $old_value, '[DELETED]');
            redirectWithMessage('system_settings.php', 'success', "Paramètre '$key' supprimé.");
        }
    }
    
    // Ajouter un paramètre personnalisé
    if (isset($_POST['add_custom_setting'])) {
        $key = sanitize($_POST['custom_key']);
        $value = sanitize($_POST['custom_value']);
        $type = sanitize($_POST['custom_type']);
        $description = sanitize($_POST['custom_description']);
        
        if (updateSetting($key, $value, $type, $description)) {
            logSettingChange($_SESSION['user_id'], $key, null, $value);
            redirectWithMessage('system_settings.php', 'success', "Paramètre personnalisé '$key' ajouté.");
        } else {
            redirectWithMessage('system_settings.php', 'error', "Erreur lors de l'ajout du paramètre.");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration système - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- CodeMirror pour JSON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/javascript/javascript.min.js"></script>

    <style>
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

    .settings-tab {
        transition: all 0.3s ease;
    }

    .settings-tab.active {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
    }

    .system-info-card {
        transition: all 0.3s ease;
    }

    .system-info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .code-editor {
        height: 300px;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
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
        <?php include 'side.php'; ?>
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
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Configuration système</h1>
                        <p class="text-gray-600 mt-1">Gérez tous les paramètres de la plateforme</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                        <button onclick="openBackupModal()"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-download mr-2"></i>Sauvegarder
                        </button>
                        <button onclick="openRestoreModal()"
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                            <i class="fas fa-upload mr-2"></i>Restaurer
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

                <!-- SYSTEM STATUS BAR -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-4 flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3">
                            <i class="fas fa-database text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Base de données</p>
                            <p class="text-sm font-semibold text-gray-800">
                                <?php echo substr($system_info['mysql_version'] ?? '', 0, 30); ?>
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                            <i class="fas fa-code text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">PHP Version</p>
                            <p class="text-sm font-semibold text-gray-800">
                                <?php echo $system_info['php_version'] ?? ''; ?>
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center mr-3">
                            <i class="fas fa-hdd text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Espace disque</p>
                            <p class="text-sm font-semibold text-gray-800">
                                <?php echo round($system_info['disk_free'] / 1024 / 1024 / 1024, 2); ?> GB libres
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Timezone</p>
                            <p class="text-sm font-semibold text-gray-800">
                                <?php echo $system_info['date_timezone'] ?? ''; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- TABS NAVIGATION -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
                    <div class="flex overflow-x-auto">
                        <button onclick="showTab('general')" id="tab-general"
                            class="settings-tab active px-6 py-4 text-sm font-medium whitespace-nowrap">
                            <i class="fas fa-globe mr-2"></i>Général
                        </button>
                        <button onclick="showTab('sessions')" id="tab-sessions"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-calendar-alt mr-2"></i>Sessions
                        </button>
                        <button onclick="showTab('email')" id="tab-email"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </button>
                        <button onclick="showTab('security')" id="tab-security"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-shield-alt mr-2"></i>Sécurité
                        </button>
                        <button onclick="showTab('notifications')" id="tab-notifications"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-bell mr-2"></i>Notifications
                        </button>
                        <button onclick="showTab('video')" id="tab-video"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-video mr-2"></i>Visioconférence
                        </button>
                        <button onclick="showTab('performance')" id="tab-performance"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-tachometer-alt mr-2"></i>Performance
                        </button>
                        <button onclick="showTab('system')" id="tab-system"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-server mr-2"></i>Système
                        </button>
                        <button onclick="showTab('history')" id="tab-history"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-history mr-2"></i>Historique
                        </button>
                        <button onclick="showTab('custom')" id="tab-custom"
                            class="settings-tab px-6 py-4 text-sm font-medium text-gray-600 hover:text-gray-900 whitespace-nowrap">
                            <i class="fas fa-plus-circle mr-2"></i>Personnalisés
                        </button>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: GÉNÉRAL -->
                <!-- ========================================= -->
                <div id="tab-general-content" class="settings-content">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-globe text-green-500 mr-2"></i>
                            Paramètres généraux
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nom de la plateforme
                                    </label>
                                    <input type="text" name="platform_name"
                                        value="<?php echo htmlspecialchars(getSettingValue('platform_name', 'StudyBuddy')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <p class="text-xs text-gray-500 mt-1">Utilisé dans les emails et le titre du
                                        site
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Email de contact
                                    </label>
                                    <input type="email" name="contact_email"
                                        value="<?php echo htmlspecialchars(getSettingValue('contact_email', 'contact@studybuddy.com')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <p class="text-xs text-gray-500 mt-1">Adresse affichée dans le footer</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Slogan
                                    </label>
                                    <input type="text" name="platform_slogan"
                                        value="<?php echo htmlspecialchars(getSettingValue('platform_slogan', 'L\'entraide étudiante, gratuite et solidaire')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="maintenance_mode"
                                            <?php echo getSettingValue('maintenance_mode', 0) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Mode maintenance</span>
                                    </label>
                                    <p class="text-xs text-gray-500 mt-1">Seuls les admins peuvent accéder au site
                                    </p>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t border-gray-200">
                                <button type="submit" name="save_general"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: SESSIONS -->
                <!-- ========================================= -->
                <div id="tab-sessions-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                            Paramètres des sessions
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Sessions max par semaine / mentor
                                    </label>
                                    <input type="number" name="max_sessions_per_week"
                                        value="<?php echo getSettingValue('max_sessions_per_week', 10); ?>" min="1"
                                        max="50"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Rappel de session (heures avant)
                                    </label>
                                    <input type="number" name="session_reminder_hours"
                                        value="<?php echo getSettingValue('session_reminder_hours', 24); ?>" min="1"
                                        max="168"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Annulation auto (heures sans confirmation)
                                    </label>
                                    <input type="number" name="auto_cancel_hours"
                                        value="<?php echo getSettingValue('auto_cancel_hours', 2); ?>" min="1" max="48"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Note minimum pour affichage public
                                    </label>
                                    <input type="number" name="min_rating_public"
                                        value="<?php echo getSettingValue('min_rating_public', 3.5); ?>" min="0" max="5"
                                        step="0.1"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Durée par défaut (minutes)
                                    </label>
                                    <input type="number" name="default_session_duration"
                                        value="<?php echo getSettingValue('default_session_duration', 60); ?>" min="15"
                                        max="180" step="15"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Annulation autorisée jusqu'à (heures avant)
                                    </label>
                                    <input type="number" name="allow_cancellation_hours"
                                        value="<?php echo getSettingValue('allow_cancellation_hours', 2); ?>" min="0"
                                        max="72"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t border-gray-200">
                                <button type="submit" name="save_sessions"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: EMAIL -->
                <!-- ========================================= -->
                <div id="tab-email-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>
                            Configuration SMTP
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Serveur SMTP
                                    </label>
                                    <input type="text" name="smtp_host"
                                        value="<?php echo htmlspecialchars(getSettingValue('smtp_host', 'smtp.gmail.com')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Port SMTP
                                    </label>
                                    <input type="number" name="smtp_port"
                                        value="<?php echo getSettingValue('smtp_port', 587); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nom d'utilisateur
                                    </label>
                                    <input type="text" name="smtp_username"
                                        value="<?php echo htmlspecialchars(getSettingValue('smtp_username', '')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Mot de passe
                                    </label>
                                    <input type="password" name="smtp_password" placeholder="••••••••"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Email expéditeur
                                    </label>
                                    <input type="email" name="smtp_from_email"
                                        value="<?php echo htmlspecialchars(getSettingValue('smtp_from_email', 'noreply@studybuddy.com')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nom expéditeur
                                    </label>
                                    <input type="text" name="smtp_from_name"
                                        value="<?php echo htmlspecialchars(getSettingValue('smtp_from_name', 'StudyBuddy')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Chiffrement
                                    </label>
                                    <select name="smtp_encryption"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="tls"
                                            <?php echo getSettingValue('smtp_encryption', 'tls') == 'tls' ? 'selected' : ''; ?>>
                                            TLS</option>
                                        <option value="ssl"
                                            <?php echo getSettingValue('smtp_encryption', 'tls') == 'ssl' ? 'selected' : ''; ?>>
                                            SSL</option>
                                        <option value="none"
                                            <?php echo getSettingValue('smtp_encryption', 'tls') == 'none' ? 'selected' : ''; ?>>
                                            Aucun</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="flex items-center mt-7">
                                        <input type="checkbox" name="email_enabled"
                                            <?php echo getSettingValue('email_enabled', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Activer les emails</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <button type="button" onclick="openTestEmailModal()"
                                    class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-paper-plane mr-2"></i>Tester la configuration
                                </button>

                                <button type="submit" name="save_email"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: SÉCURITÉ -->
                <!-- ========================================= -->
                <div id="tab-security-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-shield-alt text-red-500 mr-2"></i>
                            Paramètres de sécurité
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Longueur minimale du mot de passe
                                    </label>
                                    <input type="number" name="password_min_length"
                                        value="<?php echo getSettingValue('password_min_length', 8); ?>" min="6"
                                        max="20"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="password_require_uppercase"
                                            <?php echo getSettingValue('password_require_uppercase', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Exiger une majuscule</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="password_require_numbers"
                                            <?php echo getSettingValue('password_require_numbers', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Exiger un chiffre</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="password_require_special"
                                            <?php echo getSettingValue('password_require_special', 0) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Exiger un caractère spécial</span>
                                    </label>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Durée de vie des sessions (secondes)
                                    </label>
                                    <input type="number" name="session_lifetime"
                                        value="<?php echo getSettingValue('session_lifetime', 7200); ?>" min="300"
                                        max="86400"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Tentatives de connexion max
                                    </label>
                                    <input type="number" name="max_login_attempts"
                                        value="<?php echo getSettingValue('max_login_attempts', 5); ?>" min="1" max="20"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Durée de blocage (minutes)
                                    </label>
                                    <input type="number" name="lockout_duration"
                                        value="<?php echo getSettingValue('lockout_duration', 15); ?>" min="1"
                                        max="1440"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="flex items-center mt-7">
                                        <input type="checkbox" name="two_factor_enabled"
                                            <?php echo getSettingValue('two_factor_enabled', 0) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Activer la double
                                            authentification</span>
                                    </label>
                                </div>

                                <div class="md:col-span-2 border-t pt-4 mt-2">
                                    <h3 class="text-md font-semibold text-gray-800 mb-4">reCAPTCHA</h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="flex items-center mb-4">
                                                <input type="checkbox" name="recaptcha_enabled"
                                                    <?php echo getSettingValue('recaptcha_enabled', 0) ? 'checked' : ''; ?>
                                                    class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                                <span class="ml-2 text-sm text-gray-700">Activer reCAPTCHA</span>
                                            </label>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Clé du site
                                            </label>
                                            <input type="text" name="recaptcha_site_key"
                                                value="<?php echo htmlspecialchars(getSettingValue('recaptcha_site_key', '')); ?>"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Clé secrète
                                            </label>
                                            <input type="text" name="recaptcha_secret_key"
                                                value="<?php echo htmlspecialchars(getSettingValue('recaptcha_secret_key', '')); ?>"
                                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t border-gray-200">
                                <button type="submit" name="save_security"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: NOTIFICATIONS -->
                <!-- ========================================= -->
                <div id="tab-notifications-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-bell text-yellow-500 mr-2"></i>
                            Paramètres de notification
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="email_notifications"
                                            <?php echo getSettingValue('email_notifications', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Notifications email</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="push_notifications"
                                            <?php echo getSettingValue('push_notifications', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Notifications push</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="sms_notifications"
                                            <?php echo getSettingValue('sms_notifications', 0) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Notifications SMS</span>
                                    </label>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Fréquence des notifications
                                    </label>
                                    <select name="notification_frequency"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="immédiat"
                                            <?php echo getSettingValue('notification_frequency', 'immédiat') == 'immédiat' ? 'selected' : ''; ?>>
                                            Immédiat</option>
                                        <option value="quotidien"
                                            <?php echo getSettingValue('notification_frequency', 'immédiat') == 'quotidien' ? 'selected' : ''; ?>>
                                            Quotidien</option>
                                        <option value="hebdomadaire"
                                            <?php echo getSettingValue('notification_frequency', 'immédiat') == 'hebdomadaire' ? 'selected' : ''; ?>>
                                            Hebdomadaire</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="digest_enabled"
                                            <?php echo getSettingValue('digest_enabled', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Activer le digest</span>
                                    </label>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Jour du digest
                                    </label>
                                    <select name="digest_day"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="monday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'monday' ? 'selected' : ''; ?>>
                                            Lundi</option>
                                        <option value="tuesday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'tuesday' ? 'selected' : ''; ?>>
                                            Mardi</option>
                                        <option value="wednesday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'wednesday' ? 'selected' : ''; ?>>
                                            Mercredi</option>
                                        <option value="thursday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'thursday' ? 'selected' : ''; ?>>
                                            Jeudi</option>
                                        <option value="friday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'friday' ? 'selected' : ''; ?>>
                                            Vendredi</option>
                                        <option value="saturday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'saturday' ? 'selected' : ''; ?>>
                                            Samedi</option>
                                        <option value="sunday"
                                            <?php echo getSettingValue('digest_day', 'monday') == 'sunday' ? 'selected' : ''; ?>>
                                            Dimanche</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="reminder_enabled"
                                            <?php echo getSettingValue('reminder_enabled', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Activer les rappels</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t border-gray-200">
                                <button type="submit" name="save_notifications"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: VISIOCONFÉRENCE -->
                <!-- ========================================= -->
                <div id="tab-video-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-video text-purple-500 mr-2"></i>
                            Configuration visioconférence
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Fournisseur
                                    </label>
                                    <select name="video_provider"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="jitsi"
                                            <?php echo getSettingValue('video_provider', 'jitsi') == 'jitsi' ? 'selected' : ''; ?>>
                                            Jitsi Meet</option>
                                        <option value="zoom"
                                            <?php echo getSettingValue('video_provider', 'jitsi') == 'zoom' ? 'selected' : ''; ?>>
                                            Zoom</option>
                                        <option value="google"
                                            <?php echo getSettingValue('video_provider', 'jitsi') == 'google' ? 'selected' : ''; ?>>
                                            Google Meet</option>
                                        <option value="custom"
                                            <?php echo getSettingValue('video_provider', 'jitsi') == 'custom' ? 'selected' : ''; ?>>
                                            Personnalisé</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Serveur Jitsi
                                    </label>
                                    <input type="text" name="jitsi_server"
                                        value="<?php echo htmlspecialchars(getSettingValue('jitsi_server', 'meet.jit.si')); ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Participants max
                                    </label>
                                    <input type="number" name="video_max_participants"
                                        value="<?php echo getSettingValue('video_max_participants', 10); ?>" min="2"
                                        max="50"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Qualité vidéo
                                    </label>
                                    <select name="video_quality"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="low"
                                            <?php echo getSettingValue('video_quality', 'high') == 'low' ? 'selected' : ''; ?>>
                                            Basse</option>
                                        <option value="medium"
                                            <?php echo getSettingValue('video_quality', 'high') == 'medium' ? 'selected' : ''; ?>>
                                            Moyenne</option>
                                        <option value="high"
                                            <?php echo getSettingValue('video_quality', 'high') == 'high' ? 'selected' : ''; ?>>
                                            Haute</option>
                                        <option value="hd"
                                            <?php echo getSettingValue('video_quality', 'high') == 'hd' ? 'selected' : ''; ?>>
                                            HD</option>
                                    </select>
                                </div>

                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="video_auto_start"
                                            <?php echo getSettingValue('video_auto_start', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Démarrer automatiquement</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="video_waiting_room"
                                            <?php echo getSettingValue('video_waiting_room', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Salle d'attente</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="video_recording"
                                            <?php echo getSettingValue('video_recording', 0) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Autoriser enregistrement</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="video_screen_share"
                                            <?php echo getSettingValue('video_screen_share', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Autoriser partage d'écran</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="video_chat_enabled"
                                            <?php echo getSettingValue('video_chat_enabled', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Chat pendant la visio</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t border-gray-200">
                                <button type="submit" name="save_video"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: PERFORMANCE -->
                <!-- ========================================= -->
                <div id="tab-performance-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-tachometer-alt text-orange-500 mr-2"></i>
                            Paramètres de performance
                        </h2>

                        <form method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="flex items-center mb-4">
                                        <input type="checkbox" name="cache_enabled"
                                            <?php echo getSettingValue('cache_enabled', 1) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Activer le cache</span>
                                    </label>

                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Durée de vie du cache (secondes)
                                    </label>
                                    <input type="number" name="cache_lifetime"
                                        value="<?php echo getSettingValue('cache_lifetime', 3600); ?>" min="60"
                                        max="86400"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="flex items-center mb-4">
                                        <input type="checkbox" name="debug_mode"
                                            <?php echo getSettingValue('debug_mode', 0) ? 'checked' : ''; ?>
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-sm text-gray-700">Mode debug</span>
                                    </label>

                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Niveau de log
                                    </label>
                                    <select name="log_level"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="error"
                                            <?php echo getSettingValue('log_level', 'error') == 'error' ? 'selected' : ''; ?>>
                                            Erreurs uniquement</option>
                                        <option value="warning"
                                            <?php echo getSettingValue('log_level', 'error') == 'warning' ? 'selected' : ''; ?>>
                                            Avertissements</option>
                                        <option value="info"
                                            <?php echo getSettingValue('log_level', 'error') == 'info' ? 'selected' : ''; ?>>
                                            Informations</option>
                                        <option value="debug"
                                            <?php echo getSettingValue('log_level', 'error') == 'debug' ? 'selected' : ''; ?>>
                                            Debug</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Conservation des logs (jours)
                                    </label>
                                    <input type="number" name="log_retention_days"
                                        value="<?php echo getSettingValue('log_retention_days', 30); ?>" min="1"
                                        max="365"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Limite requêtes API (par période)
                                    </label>
                                    <input type="number" name="api_rate_limit"
                                        value="<?php echo getSettingValue('api_rate_limit', 60); ?>" min="1" max="1000"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Période de limite API (secondes)
                                    </label>
                                    <input type="number" name="api_rate_period"
                                        value="<?php echo getSettingValue('api_rate_period', 60); ?>" min="10"
                                        max="3600"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <button type="submit" name="clear_cache"
                                    class="px-6 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors"
                                    onclick="return confirm('Vider le cache ?')">
                                    <i class="fas fa-trash mr-2"></i>Vider le cache
                                </button>

                                <button type="submit" name="save_performance"
                                    class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: SYSTÈME -->
                <!-- ========================================= -->
                <div id="tab-system-content" class="settings-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Informations système -->
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-server text-blue-500 mr-2"></i>
                                Informations système
                            </h2>

                            <div class="space-y-4">
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">PHP Version</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['php_version']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">MySQL Version</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['mysql_version']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Serveur</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['server_software']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Timezone</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['date_timezone']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Heure serveur</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['current_time']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Memory limit</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['memory_limit']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Upload max size</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['upload_max_filesize']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Post max size</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['post_max_size']; ?></span>
                                </div>
                                <div class="flex justify-between py-2 border-b">
                                    <span class="text-sm text-gray-600">Max execution time</span>
                                    <span
                                        class="text-sm font-semibold text-gray-800"><?php echo $system_info['max_execution_time']; ?>s</span>
                                </div>
                            </div>
                        </div>

                        <!-- Espace disque -->
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-hdd text-green-500 mr-2"></i>
                                Espace disque
                            </h2>

                            <div class="mb-6">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-gray-600">Espace utilisé</span>
                                    <span class="font-semibold text-gray-800">
                                        <?php echo round($system_info['disk_used'] / 1024 / 1024 / 1024, 2); ?> GB /
                                        <?php echo round($system_info['disk_total'] / 1024 / 1024 / 1024, 2); ?> GB
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                    <div class="disk-usage-bar h-4"
                                        style="width: <?php echo $system_info['disk_used_percent']; ?>%"></div>
                                </div>
                                <div class="flex justify-between text-xs mt-2">
                                    <span
                                        class="text-gray-500"><?php echo round($system_info['disk_free'] / 1024 / 1024 / 1024, 2); ?>
                                        GB libres</span>
                                    <span class="text-gray-500"><?php echo $system_info['disk_used_percent']; ?>%
                                        utilisé</span>
                                </div>
                            </div>

                            <h3 class="text-md font-semibold text-gray-800 mb-4">Extensions PHP chargées</h3>
                            <div class="max-h-48 overflow-y-auto bg-gray-50 rounded-lg p-3">
                                <?php 
                                $extensions = array_slice($system_info['php_extensions'], 0, 20);
                                foreach ($extensions as $ext): 
                                ?>
                                <span
                                    class="inline-block px-2 py-1 bg-white border border-gray-200 rounded text-xs mr-2 mb-2">
                                    <?php echo $ext; ?>
                                </span>
                                <?php endforeach; ?>
                                <?php if (count($system_info['php_extensions']) > 20): ?>
                                <span
                                    class="text-xs text-gray-500">+<?php echo count($system_info['php_extensions']) - 20; ?>
                                    autres</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Logs d'erreur -->
                        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                Dernières erreurs
                            </h2>

                            <div
                                class="bg-gray-900 text-gray-100 rounded-lg p-4 font-mono text-xs max-h-64 overflow-y-auto">
                                <?php if (empty($error_logs)): ?>
                                <p class="text-green-400">Aucune erreur récente</p>
                                <?php else: ?>
                                <?php foreach ($error_logs as $log): ?>
                                <div class="py-1 border-b border-gray-800 last:border-0">
                                    <?php echo htmlspecialchars($log); ?>
                                </div>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Actions système -->
                        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                                Actions système
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <form method="POST" class="bg-red-50 rounded-lg p-4">
                                    <h3 class="font-semibold text-red-800 mb-2">Réinitialiser la configuration</h3>
                                    <p class="text-sm text-red-600 mb-4">Rétablir tous les paramètres par défaut.
                                        Cette
                                        action est irréversible.</p>
                                    <input type="text" name="confirm" placeholder="Tapez RESET pour confirmer"
                                        class="w-full px-3 py-2 border border-red-300 rounded-lg mb-3 text-sm">
                                    <button type="submit" name="reset_settings"
                                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors text-sm"
                                        onclick="return confirm('⚠️ Réinitialiser TOUS les paramètres ? Cette action est irréversible.')">
                                        <i class="fas fa-undo mr-2"></i>Réinitialiser
                                    </button>
                                </form>

                                <div class="bg-yellow-50 rounded-lg p-4">
                                    <h3 class="font-semibold text-yellow-800 mb-2">Maintenance</h3>
                                    <p class="text-sm text-yellow-600 mb-4">Optimiser la base de données et nettoyer
                                        les
                                        fichiers temporaires.</p>
                                    <button onclick="runMaintenance()"
                                        class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors text-sm">
                                        <i class="fas fa-tools mr-2"></i>Lancer la maintenance
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: HISTORIQUE -->
                <!-- ========================================= -->
                <div id="tab-history-content" class="settings-content hidden">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                                <i class="fas fa-history text-blue-500 mr-2"></i>
                                Historique des modifications
                            </h2>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Administrateur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Paramètre</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Ancienne valeur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nouvelle valeur</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            IP</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php if (empty($settings_history)): ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            Aucun historique de modification
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($settings_history as $history): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('d/m/Y H:i', strtotime($history['changed_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($history['first_name'] . ' ' . $history['last_name']); ?>
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                <?php echo htmlspecialchars($history['email']); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                                                <?php echo htmlspecialchars($history['setting_key']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-600 max-w-xs truncate"
                                                title="<?php echo htmlspecialchars($history['old_value']); ?>">
                                                <?php echo htmlspecialchars(substr($history['old_value'], 0, 50)) . (strlen($history['old_value']) > 50 ? '...' : ''); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-green-600 max-w-xs truncate"
                                                title="<?php echo htmlspecialchars($history['new_value']); ?>">
                                                <?php echo htmlspecialchars(substr($history['new_value'], 0, 50)) . (strlen($history['new_value']) > 50 ? '...' : ''); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $history['ip_address'] ?? 'N/A'; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if (count($settings_history) >= 20): ?>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <a href="?history=all" class="text-sm text-green-600 hover:text-green-700">
                                <i class="fas fa-history mr-1"></i>Voir tout l'historique
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ========================================= -->
                <!-- TAB: PARAMÈTRES PERSONNALISÉS -->
                <!-- ========================================= -->
                <div id="tab-custom-content" class="settings-content hidden">
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Ajouter un paramètre -->
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-plus-circle text-green-500 mr-2"></i>
                                Ajouter un paramètre personnalisé
                            </h2>

                            <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Clé *
                                    </label>
                                    <input type="text" name="custom_key" required pattern="[a-z0-9_]+"
                                        title="Lettres minuscules, chiffres et underscore uniquement"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Valeur *
                                    </label>
                                    <input type="text" name="custom_value" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Type
                                    </label>
                                    <select name="custom_type"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                        <option value="string">String</option>
                                        <option value="integer">Integer</option>
                                        <option value="boolean">Boolean</option>
                                        <option value="json">JSON</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Description
                                    </label>
                                    <input type="text" name="custom_description"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                </div>

                                <div class="md:col-span-4 flex justify-end">
                                    <button type="submit" name="add_custom_setting"
                                        class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                        <i class="fas fa-plus mr-2"></i>Ajouter
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Liste des paramètres personnalisés -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-lg font-bold text-gray-800 flex items-center">
                                    <i class="fas fa-list text-blue-500 mr-2"></i>
                                    Paramètres personnalisés
                                </h2>
                            </div>

                            <div class="divide-y divide-gray-200">
                                <?php 
                                $custom_settings = array_filter($settings, function($key) {
                                    return !in_array($key, [
                                        'platform_name', 'platform_slogan', 'contact_email', 'maintenance_mode',
                                        'max_sessions_per_week', 'session_reminder_hours', 'auto_cancel_hours',
                                        'min_rating_public', 'default_session_duration', 'allow_cancellation_hours',
                                        'smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_from_email',
                                        'smtp_from_name', 'smtp_encryption', 'email_enabled',
                                        'password_min_length', 'password_require_uppercase', 'password_require_numbers',
                                        'password_require_special', 'two_factor_enabled', 'session_lifetime',
                                        'max_login_attempts', 'lockout_duration', 'recaptcha_enabled',
                                        'recaptcha_site_key', 'recaptcha_secret_key',
                                        'email_notifications', 'push_notifications', 'sms_notifications',
                                        'notification_frequency', 'digest_enabled', 'digest_day', 'reminder_enabled',
                                        'video_provider', 'jitsi_server', 'video_max_participants', 'video_quality',
                                        'video_auto_start', 'video_waiting_room', 'video_recording',
                                        'video_screen_share', 'video_chat_enabled',
                                        'cache_enabled', 'cache_lifetime', 'debug_mode', 'log_level',
                                        'log_retention_days', 'api_rate_limit', 'api_rate_period'
                                    ]);
                                }, ARRAY_FILTER_USE_KEY);
                                ?>

                                <?php if (empty($custom_settings)): ?>
                                <div class="p-8 text-center text-gray-500">
                                    <i class="fas fa-cog text-4xl mb-3"></i>
                                    <p>Aucun paramètre personnalisé</p>
                                </div>
                                <?php else: ?>
                                <?php foreach ($custom_settings as $key => $setting): ?>
                                <div class="p-4 hover:bg-gray-50 flex items-center justify-between">
                                    <div>
                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                                            <?php echo htmlspecialchars($key); ?>
                                        </span>
                                        <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                            <?php echo $setting['setting_type']; ?>
                                        </span>
                                        <?php if ($setting['description']): ?>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <?php echo htmlspecialchars($setting['description']); ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-sm font-medium text-gray-900">
                                            <?php 
                                                    $value = $setting['setting_value'];
                                                    if ($setting['setting_type'] == 'boolean') {
                                                        echo $value ? '✅ Oui' : '❌ Non';
                                                    } elseif ($setting['setting_type'] == 'json') {
                                                        echo '<span class="font-mono text-xs">' . htmlspecialchars(substr($value, 0, 30)) . '...</span>';
                                                    } else {
                                                        echo htmlspecialchars($value);
                                                    }
                                                    ?>
                                        </span>
                                        <form method="POST" class="inline"
                                            onsubmit="return confirm('Supprimer ce paramètre ?')">
                                            <input type="hidden" name="setting_key"
                                                value="<?php echo htmlspecialchars($key); ?>">
                                            <button type="submit" name="delete_setting"
                                                class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- MODALS -->
    <!-- ========================================= -->

    <!-- MODAL TEST EMAIL -->
    <div id="testEmailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-paper-plane text-blue-500 mr-2"></i>
                    Tester la configuration email
                </h3>
                <button onclick="closeTestEmailModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email de test
                    </label>
                    <input type="email" name="test_email" value="<?php echo $_SESSION['user_email']; ?>" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-2">
                        Un email de test sera envoyé à cette adresse.
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeTestEmailModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" name="test_email"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        <i class="fas fa-paper-plane mr-2"></i>Envoyer le test
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL SAUVEGARDE -->
    <div id="backupModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-download text-purple-500 mr-2"></i>
                    Sauvegarder la configuration
                </h3>
                <button onclick="closeBackupModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="text-center py-4">
                <i class="fas fa-file-archive text-5xl text-purple-500 mb-4"></i>
                <p class="text-gray-700 mb-4">
                    Vous allez télécharger un fichier JSON contenant tous les paramètres système.
                </p>
            </div>

            <form method="POST">
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeBackupModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" name="backup_settings"
                        class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600">
                        <i class="fas fa-download mr-2"></i>Télécharger
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL RESTAURATION -->
    <div id="restoreModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-upload text-blue-500 mr-2"></i>
                    Restaurer la configuration
                </h3>
                <button onclick="closeRestoreModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Fichier de sauvegarde (.json)
                    </label>
                    <input type="file" name="backup_file" accept=".json" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-yellow-600 mt-2">
                        ⚠️ Cette action remplacera tous les paramètres actuels.
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRestoreModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" name="restore_settings"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600"
                        onclick="return confirm('Restaurer la configuration ? Les paramètres actuels seront écrasés.')">
                        <i class="fas fa-upload mr-2"></i>Restaurer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // =========================================
    // GESTION DES TABS
    // =========================================
    function showTab(tabName) {
        // Cacher tous les contenus
        $('.settings-content').addClass('hidden');

        // Désactiver tous les tabs
        $('.settings-tab').removeClass('active');
        $('.settings-tab').addClass('text-gray-600');

        // Afficher le contenu sélectionné
        $(`#tab-${tabName}-content`).removeClass('hidden');

        // Activer le tab sélectionné
        $(`#tab-${tabName}`).addClass('active');
        $(`#tab-${tabName}`).removeClass('text-gray-600');

        // Sauvegarder dans localStorage
        localStorage.setItem('activeSettingsTab', tabName);
    }

    // Restaurer le dernier tab actif
    $(document).ready(function() {
        var activeTab = localStorage.getItem('activeSettingsTab') || 'general';
        showTab(activeTab);

        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });
    });

    // =========================================
    // MODALS
    // =========================================
    function openTestEmailModal() {
        $('#testEmailModal').removeClass('hidden');
    }

    function closeTestEmailModal() {
        $('#testEmailModal').addClass('hidden');
    }

    function openBackupModal() {
        $('#backupModal').removeClass('hidden');
    }

    function closeBackupModal() {
        $('#backupModal').addClass('hidden');
    }

    function openRestoreModal() {
        $('#restoreModal').removeClass('hidden');
    }

    function closeRestoreModal() {
        $('#restoreModal').addClass('hidden');
    }

    // =========================================
    // MAINTENANCE
    // =========================================
    function runMaintenance() {
        if (confirm('Lancer les tâches de maintenance ?')) {
            $.ajax({
                url: 'ajax/maintenance.php',
                method: 'POST',
                success: function(response) {
                    alert('Maintenance terminée avec succès.');
                    location.reload();
                },
                error: function() {
                    alert('Erreur lors de la maintenance.');
                }
            });
        }
    }

    // =========================================
    // PRÉVISUALISATION COULEUR
    // =========================================
    $('input[type="color"]').on('input', function() {
        $(this).next('input[type="text"]').val($(this).val());
    });

    // =========================================
    // FERMETURE DES MODALS AU CLIC EXTERIEUR
    // =========================================
    window.onclick = function(event) {
        var testEmailModal = document.getElementById('testEmailModal');
        var backupModal = document.getElementById('backupModal');
        var restoreModal = document.getElementById('restoreModal');

        if (event.target == testEmailModal) {
            closeTestEmailModal();
        }
        if (event.target == backupModal) {
            closeBackupModal();
        }
        if (event.target == restoreModal) {
            closeRestoreModal();
        }
    }

    // =========================================
    // VALIDATION DES FORMULAIRES
    // =========================================
    $('form').submit(function() {
        var submitter = $(this).find('button[type="submit"]:focus');
        if (submitter.attr('name') === 'clear_cache') {
            return confirm('Vider le cache système ?');
        }
        return true;
    });

    // =========================================
    // AUTO-COMPLÉTION DES COULEURS
    // =========================================
    $('.color-input').each(function() {
        var hex = $(this).val();
        if (hex && hex.match(/^#[0-9A-F]{6}$/i)) {
            $(this).css('border-color', hex);
        }
    });

    // =========================================
    // RAFRAÎCHISSEMENT AUTOMATIQUE
    // =========================================
    setInterval(function() {
        // Mettre à jour l'heure serveur toutes les minutes
        $.ajax({
            url: 'ajax/server_time.php',
            success: function(time) {
                $('.server-time').text(time);
            }
        });
    }, 60000);
    </script>
</body>

</html>