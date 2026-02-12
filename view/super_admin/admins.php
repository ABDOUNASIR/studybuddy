<?php
// view/super_admin/admins.php
// Gestion complète des administrateurs
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

requireSuperAdmin();

$db = getDatabaseConnection();

// =============================================
// FONCTIONS INTÉGRÉES
// =============================================

function getAdminRoleBadge($role) {
    switch($role) {
        case 'super_admin':
            return 'bg-gradient-to-r from-purple-600 to-pink-600 text-white';
        case 'admin':
            return 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white';
        default:
            return 'bg-gray-600 text-white';
    }
}

function getAdminRoleIcon($role) {
    switch($role) {
        case 'super_admin':
            return 'fa-crown';
        case 'admin':
            return 'fa-user-shield';
        default:
            return 'fa-user-tie';
    }
}

function getAdminRoleLabel($role) {
    switch($role) {
        case 'super_admin':
            return 'Super Administrateur';
        case 'admin':
            return 'Administrateur';
        default:
            return $role;
    }
}

function getAdminPermissions($role) {
    $permissions = [
        'super_admin' => [
            'Gestion complète des utilisateurs',
            'Gestion des administrateurs',
            'Configuration système',
            'Accès à tous les logs',
            'Modification des paramètres globaux',
            'Gestion des badges et récompenses',
            'Modération des signalements',
            'Export des données',
            'Sauvegarde et restauration',
            'Accès au mode maintenance'
        ],
        'admin' => [
            'Vérification des mentors',
            'Gestion des signalements',
            'Modération des avis',
            'Gestion des matières',
            'Consultation des logs',
            'Gestion des sessions',
            'Attribution des badges',
            'Contact utilisateurs'
        ]
    ];
    
    return $permissions[$role] ?? [];
}

function getAdminStats($admin_id = null) {
    $db = getDatabaseConnection();
    $stats = [];
    
    if ($admin_id) {
        // Statistiques pour un admin spécifique
        $stmt = $db->prepare("
            SELECT 
                COUNT(DISTINCT r.id) as reports_handled,
                COUNT(DISTINCT ub.id) as badges_awarded,
                COUNT(DISTINCT ms.id) as mentors_verified,
                COUNT(DISTINCT al.id) as total_actions
            FROM users u
            LEFT JOIN reports r ON u.id = r.assigned_admin_id
            LEFT JOIN user_badges ub ON u.id = ub.awarded_by
            LEFT JOIN mentor_subjects ms ON u.id = ms.verified_by
            LEFT JOIN activity_logs al ON u.id = al.user_id
            WHERE u.id = ?
            GROUP BY u.id
        ");
        $stmt->execute([$admin_id]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    } else {
        // Statistiques globales
        $stmt = $db->query("
            SELECT 
                COUNT(DISTINCT CASE WHEN role = 'admin' THEN id END) as total_admins,
                COUNT(DISTINCT CASE WHEN role = 'super_admin' THEN id END) as total_super_admins,
                COUNT(DISTINCT id) as total
            FROM users
            WHERE role IN ('admin', 'super_admin')
        ");
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Dernière activité
        $stmt = $db->query("
            SELECT 
                MAX(last_login_at) as last_activity
            FROM users
            WHERE role IN ('admin', 'super_admin')
        ");
        $last_activity = $stmt->fetch()['last_activity'];
        $stats['last_activity'] = $last_activity;
        
        // Administrateurs actifs aujourd'hui
        $stmt = $db->query("
            SELECT COUNT(DISTINCT user_id) as active_today
            FROM activity_logs
            WHERE DATE(created_at) = CURDATE()
            AND user_id IN (SELECT id FROM users WHERE role IN ('admin', 'super_admin'))
        ");
        $stats['active_today'] = $stmt->fetch()['active_today'] ?? 0;
    }
    
    return $stats;
}

function logAdminAction($admin_id, $action, $target_id = null, $details = []) {
    $db = getDatabaseConnection();
    
    $description = "Action administrateur: $action";
    if ($target_id) {
        $description .= " (cible: $target_id)";
    }
    
    $stmt = $db->prepare("
        INSERT INTO activity_logs (user_id, activity_type, description, additional_data, ip_address, created_at)
        VALUES (?, 'admin_action', ?, ?, ?, NOW())
    ");
    
    return $stmt->execute([
        $admin_id,
        $description,
        json_encode($details),
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}

function sendAdminNotification($user_id, $type, $title, $message, $reference_id = null) {
    $db = getDatabaseConnection();
    
    $stmt = $db->prepare("
        INSERT INTO notifications (user_id, type, title, message, reference_id, reference_type, created_at)
        VALUES (?, ?, ?, ?, ?, 'admin', NOW())
    ");
    
    return $stmt->execute([$user_id, $type, $title, $message, $reference_id]);
}

function validateAdminEmail($email) {
    // Vérifier format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    
    // Vérifier domaines autorisés (optionnel)
    $blocked_domains = ['tempmail.com', 'throwaway.com', 'mailinator.com'];
    $domain = substr(strrchr($email, "@"), 1);
    
    if (in_array($domain, $blocked_domains)) {
        return false;
    }
    
    return true;
}

function generateTemporaryPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

function sendAdminCredentials($email, $password, $first_name, $role) {
    require_once '../../config/config.php';
    
    $subject = "Vos accès administrateur StudyBuddy";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .credentials { background: white; border-left: 4px solid #667eea; padding: 15px; margin: 20px 0; font-family: monospace; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Bienvenue dans l'équipe StudyBuddy !</h2>
            </div>
            <div class='content'>
                <p>Bonjour <strong>$first_name</strong>,</p>
                <p>Vous avez été nommé <strong>" . getAdminRoleLabel($role) . "</strong> sur la plateforme StudyBuddy.</p>
                
                <div class='credentials'>
                    <p><strong>Email de connexion :</strong> $email</p>
                    <p><strong>Mot de passe temporaire :</strong> <code>$password</code></p>
                </div>
                
                <p><strong>⚠️ Important :</strong></p>
                <ul>
                    <li>Changez votre mot de passe dès votre première connexion</li>
                    <li>Activez la double authentification pour plus de sécurité</li>
                    <li>Consultez le guide d'utilisation de l'espace administrateur</li>
                </ul>
                
                <p style='text-align: center; margin-top: 30px;'>
                    <a href='" . APP_URL . "/view/auth/login.php' 
                       style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                              color: white; padding: 12px 30px; text-decoration: none; 
                              border-radius: 25px; font-weight: bold;'>
                        Accéder à la plateforme
                    </a>
                </p>
            </div>
            <div class='footer'>
                <p>StudyBuddy - Plateforme d'entraide étudiante</p>
                <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
    
    return mail($email, $subject, $message, $headers);
}

// =============================================
// TRAITEMENT DES ACTIONS
// =============================================

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filtres
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = ["u.role IN ('admin', 'super_admin')"];
$params = [];

if ($role_filter) {
    $where_conditions[] = "u.role = ?";
    $params[] = $role_filter;
}

if ($status_filter === 'active') {
    $where_conditions[] = "u.is_active = 1";
} elseif ($status_filter === 'inactive') {
    $where_conditions[] = "u.is_active = 0";
}

if ($search) {
    $where_conditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = "WHERE " . implode(" AND ", $where_conditions);

// Compter le total des admins
$count_sql = "SELECT COUNT(*) as total FROM users u $where_clause";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_admins = $count_stmt->fetch()['total'] ?? 0;
$total_pages = ceil($total_admins / $limit);

// Récupérer la liste des administrateurs
$sql = "
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        u.role,
        u.avatar,
        u.is_active,
        u.is_verified,
        u.last_login_at,
        u.created_at,
        u.updated_at,
        u.phone,
        
        -- Statistiques
        (SELECT COUNT(*) FROM reports WHERE assigned_admin_id = u.id AND status = 'resolved') as reports_resolved,
        (SELECT COUNT(*) FROM reports WHERE assigned_admin_id = u.id AND status = 'pending') as reports_pending,
        (SELECT COUNT(*) FROM user_badges WHERE awarded_by = u.id) as badges_awarded,
        (SELECT COUNT(*) FROM mentor_subjects WHERE verified_by = u.id) as mentors_verified,
        (SELECT COUNT(*) FROM activity_logs WHERE user_id = u.id AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as actions_30d,
        (SELECT MAX(created_at) FROM activity_logs WHERE user_id = u.id) as last_action,
        
        -- Sessions
        (SELECT COUNT(*) FROM active_sessions WHERE user_id = u.id AND last_activity > DATE_SUB(NOW(), INTERVAL 15 MINUTE)) as active_sessions
        
    FROM users u
    $where_clause
    ORDER BY 
        CASE 
            WHEN u.role = 'super_admin' THEN 1
            WHEN u.role = 'admin' THEN 2
        END,
        u.created_at DESC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques globales
$global_stats = getAdminStats();

// Récupérer l'historique des actions admin
$stmt = $db->prepare("
    SELECT 
        al.*,
        u.first_name,
        u.last_name,
        u.avatar
    FROM activity_logs al
    JOIN users u ON al.user_id = u.id
    WHERE al.activity_type = 'admin_action'
    AND u.role IN ('admin', 'super_admin')
    ORDER BY al.created_at DESC
    LIMIT 20
");
$stmt->execute();
$admin_actions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =============================================
// ACTIONS CRUD
// =============================================

// AJOUTER un administrateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $email = sanitize($_POST['email']);
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $role = sanitize($_POST['role']);
    $send_email = isset($_POST['send_email']) ? 1 : 0;
    
    // Validation
    $errors = [];
    
    if (!validateAdminEmail($email)) {
        $errors[] = "Email invalide ou non autorisé.";
    }
    
    if (strlen($first_name) < 2 || strlen($last_name) < 2) {
        $errors[] = "Le prénom et le nom doivent contenir au moins 2 caractères.";
    }
    
    if (!in_array($role, ['admin', 'super_admin'])) {
        $errors[] = "Rôle invalide.";
    }
    
    if (empty($errors)) {
        // Vérifier si l'email existe déjà
        $check = $db->prepare("SELECT id, role FROM users WHERE email = ?");
        $check->execute([$email]);
        $existing_user = $check->fetch();
        
        if ($existing_user) {
            // Mettre à jour le rôle
            $stmt = $db->prepare("UPDATE users SET role = ?, is_verified = 1, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$role, $existing_user['id']]);
            
            $message = "L'utilisateur a été promu " . getAdminRoleLabel($role) . ".";
            $admin_id = $existing_user['id'];
            
            // Notifier l'utilisateur
            sendAdminNotification(
                $admin_id,
                'role_update',
                'Nouveau rôle administrateur',
                "Vous avez été nommé " . getAdminRoleLabel($role) . " sur StudyBuddy.",
                $admin_id
            );
            
        } else {
            // Créer un nouvel administrateur
            $password = generateTemporaryPassword();
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $db->prepare("
                INSERT INTO users (
                    email, password, first_name, last_name, role, 
                    is_verified, email_verified_at, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW(), NOW())
            ");
            $stmt->execute([$email, $hashed_password, $first_name, $last_name, $role]);
            $admin_id = $db->lastInsertId();
            
            $message = "Administrateur créé avec succès.";
            
            // Envoyer email avec identifiants
            if ($send_email) {
                if (sendAdminCredentials($email, $password, $first_name, $role)) {
                    $message .= " Un email a été envoyé avec les identifiants.";
                } else {
                    $message .= " Attention: L'envoi d'email a échoué. Mot de passe: $password";
                }
            } else {
                $message .= " Mot de passe temporaire: $password";
            }
        }
        
        // Log l'action
        logAdminAction($_SESSION['user_id'], 'admin_created', $admin_id, [
            'email' => $email,
            'role' => $role,
            'method' => $existing_user ? 'promotion' : 'creation'
        ]);
        
        redirectWithMessage('admins.php', 'success', $message);
    } else {
        $error_message = implode(' ', $errors);
        redirectWithMessage('admins.php', 'error', $error_message);
    }
}

// MODIFIER un administrateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_admin'])) {
    $admin_id = (int)$_POST['admin_id'];
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Vérifier si c'est le dernier super admin
    if ($admin_id == $_SESSION['user_id'] && $role != 'super_admin') {
        $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'super_admin' AND is_active = 1");
        $super_admin_count = $stmt->fetch()['count'];
        
        if ($super_admin_count <= 1) {
            redirectWithMessage('admins.php', 'error', 
                "Impossible de modifier votre rôle : vous êtes le dernier super administrateur actif.");
        }
    }
    
    $stmt = $db->prepare("
        UPDATE users 
        SET first_name = ?, last_name = ?, phone = ?, role = ?, is_active = ?, updated_at = NOW()
        WHERE id = ?
    ");
    
    if ($stmt->execute([$first_name, $last_name, $phone, $role, $is_active, $admin_id])) {
        logAdminAction($_SESSION['user_id'], 'admin_updated', $admin_id, [
            'role' => $role,
            'is_active' => $is_active
        ]);
        
        redirectWithMessage('admins.php', 'success', 'Administrateur modifié avec succès.');
    }
}

// RÉVOQUER un administrateur
if (isset($_GET['revoke']) && isset($_GET['id'])) {
    $admin_id = (int)$_GET['id'];
    
    // Empêcher de révoquer soi-même
    if ($admin_id == $_SESSION['user_id']) {
        redirectWithMessage('admins.php', 'error', 'Vous ne pouvez pas révoquer vos propres droits.');
    }
    
    // Vérifier si c'est le dernier super admin
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'super_admin' AND is_active = 1");
    $super_admin_count = $stmt->fetch()['count'];
    
    $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$admin_id]);
    $admin_role = $stmt->fetch()['role'];
    
    if ($admin_role == 'super_admin' && $super_admin_count <= 1) {
        redirectWithMessage('admins.php', 'error', 
            "Impossible de révoquer le dernier super administrateur.");
    }
    
    // Révoquer les droits (repasser en étudiant)
    $stmt = $db->prepare("UPDATE users SET role = 'student', updated_at = NOW() WHERE id = ?");
    
    if ($stmt->execute([$admin_id])) {
        logAdminAction($_SESSION['user_id'], 'admin_revoked', $admin_id, [
            'previous_role' => $admin_role
        ]);
        
        // Notifier l'utilisateur
        sendAdminNotification(
            $admin_id,
            'role_revoked',
            'Droits administrateur révoqués',
            "Vos droits d'administration sur StudyBuddy ont été révoqués.",
            $admin_id
        );
        
        redirectWithMessage('admins.php', 'success', 'Droits administrateur révoqués avec succès.');
    }
}

// ACTIVER/DÉSACTIVER un administrateur
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $admin_id = (int)$_GET['id'];
    $action = $_GET['toggle'];
    
    // Empêcher de désactiver soi-même
    if ($admin_id == $_SESSION['user_id'] && $action == 'deactivate') {
        redirectWithMessage('admins.php', 'error', 'Vous ne pouvez pas désactiver votre propre compte.');
    }
    
    // Vérifier si c'est le dernier super admin
    if ($action == 'deactivate') {
        $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin_role = $stmt->fetch()['role'];
        
        if ($admin_role == 'super_admin') {
            $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'super_admin' AND is_active = 1");
            $super_admin_count = $stmt->fetch()['count'];
            
            if ($super_admin_count <= 1) {
                redirectWithMessage('admins.php', 'error', 
                    "Impossible de désactiver le dernier super administrateur actif.");
            }
        }
    }
    
    $new_status = ($action == 'activate') ? 1 : 0;
    $stmt = $db->prepare("UPDATE users SET is_active = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$new_status, $admin_id]);
    
    logAdminAction($_SESSION['user_id'], 'admin_toggled', $admin_id, [
        'action' => $action,
        'new_status' => $new_status
    ]);
    
    redirectWithMessage('admins.php', 'success', 
        'Compte administrateur ' . ($new_status ? 'activé' : 'désactivé') . ' avec succès.');
}

// RÉINITIALISER LE MOT DE PASSE
if (isset($_GET['reset_password']) && isset($_GET['id'])) {
    $admin_id = (int)$_GET['id'];
    
    $new_password = generateTemporaryPassword();
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$hashed_password, $admin_id]);
    
    // Récupérer l'email
    $stmt = $db->prepare("SELECT email, first_name FROM users WHERE id = ?");
    $stmt->execute([$admin_id]);
    $user = $stmt->fetch();
    
    // Envoyer email
    if (sendAdminCredentials($user['email'], $new_password, $user['first_name'], 'admin')) {
        $message = "Mot de passe réinitialisé. Un email a été envoyé à l'administrateur.";
    } else {
        $message = "Mot de passe réinitialisé. Nouveau mot de passe: $new_password";
    }
    
    logAdminAction($_SESSION['user_id'], 'password_reset', $admin_id, [
        'email' => $user['email']
    ]);
    
    redirectWithMessage('admins.php', 'success', $message);
}

// EXPORTER LA LISTE DES ADMINS
if (isset($_GET['export'])) {
    $format = $_GET['export'];
    
    $stmt = $db->query("
        SELECT 
            u.id,
            u.first_name,
            u.last_name,
            u.email,
            u.role,
            u.is_active,
            u.is_verified,
            u.last_login_at,
            u.created_at,
            u.phone,
            (SELECT COUNT(*) FROM reports WHERE assigned_admin_id = u.id) as total_reports,
            (SELECT COUNT(*) FROM user_badges WHERE awarded_by = u.id) as badges_awarded,
            (SELECT COUNT(*) FROM mentor_subjects WHERE verified_by = u.id) as mentors_verified
        FROM users u
        WHERE u.role IN ('admin', 'super_admin')
        ORDER BY u.role, u.created_at DESC
    ");
    
    $admins_export = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($format == 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=administrateurs_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, [
            'ID', 'Prénom', 'Nom', 'Email', 'Rôle', 'Actif', 'Vérifié',
            'Dernière connexion', 'Date création', 'Téléphone',
            'Signalements traités', 'Badges attribués', 'Mentors vérifiés'
        ]);
        
        foreach ($admins_export as $admin) {
            fputcsv($output, [
                $admin['id'],
                $admin['first_name'],
                $admin['last_name'],
                $admin['email'],
                getAdminRoleLabel($admin['role']),
                $admin['is_active'] ? 'Oui' : 'Non',
                $admin['is_verified'] ? 'Oui' : 'Non',
                $admin['last_login_at'] ?? 'Jamais',
                date('d/m/Y', strtotime($admin['created_at'])),
                $admin['phone'] ?? 'N/A',
                $admin['total_reports'] ?? 0,
                $admin['badges_awarded'] ?? 0,
                $admin['mentors_verified'] ?? 0
            ]);
        }
        
        fclose($output);
        exit;
    }
}

// IMPORTER DES ADMINS (CSV)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['import_admins'])) {
    if (isset($_FILES['import_file']) && $_FILES['import_file']['error'] == 0) {
        $file = $_FILES['import_file']['tmp_name'];
        $handle = fopen($file, 'r');
        
        // Lire l'en-tête
        $headers = fgetcsv($handle);
        
        $imported = 0;
        $errors = [];
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            $row = array_combine($headers, $data);
            
            $email = $row['email'] ?? '';
            $first_name = $row['first_name'] ?? '';
            $last_name = $row['last_name'] ?? '';
            $role = $row['role'] ?? 'admin';
            
            // Validation
            if (!validateAdminEmail($email)) {
                $errors[] = "Email invalide: $email";
                continue;
            }
            
            if (empty($first_name) || empty($last_name)) {
                $errors[] = "Prénom ou nom manquant pour $email";
                continue;
            }
            
            // Vérifier si l'utilisateur existe
            $check = $db->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            
            if ($check->rowCount() > 0) {
                $user_id = $check->fetch()['id'];
                $stmt = $db->prepare("UPDATE users SET role = ?, first_name = ?, last_name = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$role, $first_name, $last_name, $user_id]);
            } else {
                $password = generateTemporaryPassword();
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $db->prepare("
                    INSERT INTO users (email, password, first_name, last_name, role, is_verified, email_verified_at, created_at)
                    VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW())
                ");
                $stmt->execute([$email, $hashed_password, $first_name, $last_name, $role]);
                
                // Envoyer email
                sendAdminCredentials($email, $password, $first_name, $role);
            }
            
            $imported++;
        }
        
        fclose($handle);
        
        logAdminAction($_SESSION['user_id'], 'admins_imported', null, [
            'count' => $imported,
            'errors' => $errors
        ]);
        
        $message = "$imported administrateur(s) importé(s) avec succès.";
        if (!empty($errors)) {
            $message .= " Erreurs: " . implode(', ', $errors);
        }
        
        redirectWithMessage('admins.php', 'success', $message);
    }
}

// ACTIONS EN MASSE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_admins = $_POST['selected_admins'] ?? [];
    
    if (!empty($selected_admins)) {
        // Empêcher de sélectionner soi-même pour certaines actions
        if (($action == 'deactivate' || $action == 'revoke') && in_array($_SESSION['user_id'], $selected_admins)) {
            redirectWithMessage('admins.php', 'error', 'Vous ne pouvez pas effectuer cette action sur votre propre compte.');
        }
        
        $placeholders = implode(',', array_fill(0, count($selected_admins), '?'));
        
        switch ($action) {
            case 'activate':
                $sql = "UPDATE users SET is_active = 1, updated_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'deactivate':
                $sql = "UPDATE users SET is_active = 0, updated_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'revoke':
                $sql = "UPDATE users SET role = 'student', updated_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'export':
                // Rediriger vers export avec IDs sélectionnés
                $_SESSION['export_ids'] = $selected_admins;
                redirectWithMessage('admins.php?export=csv&selection=1', 'info', 'Export des administrateurs sélectionnés.');
                break;
        }
        
        if (isset($sql)) {
            $stmt = $db->prepare($sql);
            $stmt->execute($selected_admins);
            
            logAdminAction($_SESSION['user_id'], 'bulk_admin_action', null, [
                'action' => $action,
                'count' => count($selected_admins),
                'ids' => $selected_admins
            ]);
            
            redirectWithMessage('admins.php', 'success', 
                count($selected_admins) . ' administrateur(s) mis à jour avec succès.');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des administrateurs - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

    .admin-card {
        transition: all 0.3s ease;
    }

    .admin-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .role-badge {
        transition: all 0.3s ease;
    }

    .role-badge:hover {
        transform: scale(1.05);
    }

    .stat-card {
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .permission-tag {
        transition: all 0.2s ease;
    }

    .permission-tag:hover {
        background-color: #4F46E5;
        color: white;
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <?php  include 'side.php'; ?>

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
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des administrateurs</h1>
                        <p class="text-gray-600 mt-1">Gérez les droits d'administration de la plateforme</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                        <button onclick="openImportModal()"
                            class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 transition-colors">
                            <i class="fas fa-file-import mr-2"></i>Importer
                        </button>
                        <a href="?export=csv"
                            class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            <i class="fas fa-download mr-2"></i>Exporter
                        </a>
                        <button onclick="openAddModal()"
                            class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Nouvel admin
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
                <?php if (isset($_SESSION['info'])): ?>
                <div class="mb-6 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative">
                    <?php echo $_SESSION['info']; unset($_SESSION['info']); ?>
                </div>
                <?php endif; ?>

                <!-- STATISTIQUES -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div
                        class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow-lg p-5 text-white stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-blue-100 text-sm">Total administrateurs</p>
                                <h3 class="text-3xl font-bold"><?php echo $global_stats['total'] ?? 0; ?></h3>
                                <p class="text-blue-100 text-xs mt-1">
                                    <?php echo $global_stats['total_super_admins'] ?? 0; ?> Super Admin
                                </p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-user-tie text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-green-600 to-green-700 rounded-xl shadow-lg p-5 text-white stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-green-100 text-sm">Actifs aujourd'hui</p>
                                <h3 class="text-3xl font-bold"><?php echo $global_stats['active_today'] ?? 0; ?></h3>
                                <p class="text-green-100 text-xs mt-1">Dernière activité</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-user-clock text-2xl"></i>
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-green-100">
                            <?php echo $global_stats['last_activity'] ? date('d/m/Y H:i', strtotime($global_stats['last_activity'])) : 'Aucune'; ?>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl shadow-lg p-5 text-white stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-purple-100 text-sm">Signalements traités</p>
                                <h3 class="text-3xl font-bold" id="total-reports">0</h3>
                                <p class="text-purple-100 text-xs mt-1">Ce mois</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-flag text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-orange-600 to-orange-700 rounded-xl shadow-lg p-5 text-white stat-card">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-orange-100 text-sm">Mentors vérifiés</p>
                                <h3 class="text-3xl font-bold" id="total-verified">0</h3>
                                <p class="text-orange-100 text-xs mt-1">Cette semaine</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILTRES ET ACTIONS EN MASSE -->
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Filtres -->
                    <div class="lg:col-span-3 bg-white rounded-xl shadow-lg p-6">
                        <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
                                <select name="role"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="">Tous les rôles</option>
                                    <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>
                                        Administrateur</option>
                                    <option value="super_admin"
                                        <?php echo $role_filter == 'super_admin' ? 'selected' : ''; ?>>Super Admin
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                                <select name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                    <option value="">Tous</option>
                                    <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>
                                        Actifs</option>
                                    <option value="inactive"
                                        <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactifs</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                                <div class="flex">
                                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                        placeholder="Nom, email..."
                                        class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500">
                                    <button type="submit"
                                        class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <a href="admins.php"
                                        class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Actions en masse -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Actions en masse</label>
                        <form id="bulk-action-form" method="POST" class="space-y-3">
                            <select name="bulk_action"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="">Sélectionner</option>
                                <optgroup label="Statut">
                                    <option value="activate">✓ Activer</option>
                                    <option value="deactivate">✗ Désactiver</option>
                                </optgroup>
                                <optgroup label="Rôle">
                                    <option value="revoke">⬇ Révoquer les droits</option>
                                </optgroup>
                                <optgroup label="Export">
                                    <option value="export">📊 Exporter la sélection</option>
                                </optgroup>
                            </select>
                            <div class="flex items-center justify-between">
                                <span id="selected-count" class="text-sm text-gray-600">0 sélectionné(s)</span>
                                <button type="submit"
                                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600"
                                    onclick="return confirmBulkAction()">
                                    Appliquer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- LISTE DES ADMINISTRATEURS -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <?php if (empty($admins)): ?>
                    <div class="col-span-full bg-white rounded-xl shadow-lg p-12 text-center">
                        <i class="fas fa-user-shield text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun administrateur</h3>
                        <p class="text-gray-600">Commencez par ajouter un administrateur.</p>
                        <button onclick="openAddModal()"
                            class="mt-4 bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            <i class="fas fa-plus mr-2"></i>Ajouter un admin
                        </button>
                    </div>
                    <?php else: ?>
                    <?php foreach ($admins as $admin): 
                            $admin_stats = getAdminStats($admin['id']);
                            $is_current_user = ($admin['id'] == $_SESSION['user_id']);
                            $role_class = getAdminRoleBadge($admin['role']);
                            $role_icon = getAdminRoleIcon($admin['role']);
                            $role_label = getAdminRoleLabel($admin['role']);
                        ?>
                    <div
                        class="bg-white rounded-xl shadow-lg overflow-hidden admin-card <?php echo !$admin['is_active'] ? 'opacity-75' : ''; ?>">
                        <!-- En-tête avec dégradé selon le rôle -->
                        <div class="<?php echo $role_class; ?> px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <!-- Avatar -->
                                    <div class="relative">
                                        <?php if ($admin['avatar']): ?>
                                        <img src="<?php echo htmlspecialchars($admin['avatar']); ?>"
                                            alt="<?php echo htmlspecialchars($admin['first_name']); ?>"
                                            class="w-16 h-16 rounded-full border-4 border-white/30 object-cover">
                                        <?php else: ?>
                                        <div
                                            class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center border-4 border-white/30">
                                            <i class="fas <?php echo $role_icon; ?> text-3xl text-white"></i>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Indicateur en ligne -->
                                        <?php if ($admin['active_sessions'] > 0): ?>
                                        <div
                                            class="absolute bottom-0 right-0 w-4 h-4 bg-green-400 border-2 border-white rounded-full">
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Informations principales -->
                                    <div>
                                        <h2 class="text-xl font-bold text-white flex items-center">
                                            <?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?>
                                            <?php if ($is_current_user): ?>
                                            <span
                                                class="ml-2 px-2 py-1 bg-white/20 text-white text-xs rounded-full">(Vous)</span>
                                            <?php endif; ?>
                                        </h2>
                                        <p class="text-white/90 text-sm mt-1">
                                            <i class="fas fa-envelope mr-1"></i>
                                            <?php echo htmlspecialchars($admin['email']); ?>
                                        </p>
                                        <div class="flex items-center mt-2 space-x-2">
                                            <span
                                                class="px-2 py-1 bg-white/20 text-white text-xs rounded-full role-badge">
                                                <i class="fas <?php echo $role_icon; ?> mr-1"></i>
                                                <?php echo $role_label; ?>
                                            </span>
                                            <?php if (!$admin['is_active']): ?>
                                            <span class="px-2 py-1 bg-red-500/80 text-white text-xs rounded-full">
                                                <i class="fas fa-ban mr-1"></i>Compte inactif
                                            </span>
                                            <?php endif; ?>
                                            <?php if ($admin['is_verified']): ?>
                                            <span class="px-2 py-1 bg-green-500/80 text-white text-xs rounded-full">
                                                <i class="fas fa-check-circle mr-1"></i>Vérifié
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Checkbox pour sélection -->
                                <?php if (!$is_current_user): ?>
                                <div>
                                    <input type="checkbox" value="<?php echo $admin['id']; ?>"
                                        class="admin-checkbox rounded border-white/50 text-green-600 focus:ring-white">
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Corps de la carte -->
                        <div class="p-6">
                            <!-- Statistiques d'activité -->
                            <div class="grid grid-cols-3 gap-4 mb-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-800">
                                        <?php echo $admin['reports_resolved'] ?? 0; ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Signalements</div>
                                    <?php if ($admin['reports_pending'] > 0): ?>
                                    <span class="text-xs text-yellow-600">
                                        <?php echo $admin['reports_pending']; ?> en attente
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-800">
                                        <?php echo $admin['badges_awarded'] ?? 0; ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Badges</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-800">
                                        <?php echo $admin['mentors_verified'] ?? 0; ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Mentors vérifiés</div>
                                </div>
                            </div>

                            <!-- Dernière activité -->
                            <div class="bg-gray-50 rounded-lg p-3 mb-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">
                                        <i class="fas fa-clock text-gray-400 mr-1"></i>
                                        Dernière connexion
                                    </span>
                                    <span class="text-sm font-medium text-gray-800">
                                        <?php echo $admin['last_login_at'] ? date('d/m/Y H:i', strtotime($admin['last_login_at'])) : 'Jamais'; ?>
                                    </span>
                                </div>
                                <?php if ($admin['last_action']): ?>
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-sm text-gray-600">
                                        <i class="fas fa-history text-gray-400 mr-1"></i>
                                        Dernière action
                                    </span>
                                    <span class="text-sm text-gray-600">
                                        <?php echo date('d/m/Y H:i', strtotime($admin['last_action'])); ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-sm text-gray-600">
                                        <i class="fas fa-calendar text-gray-400 mr-1"></i>
                                        Administrateur depuis
                                    </span>
                                    <span class="text-sm text-gray-600">
                                        <?php echo date('d/m/Y', strtotime($admin['created_at'])); ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex space-x-2">
                                    <button onclick="openEditModal(<?php echo $admin['id']; ?>, 
                                                '<?php echo addslashes($admin['first_name']); ?>', 
                                                '<?php echo addslashes($admin['last_name']); ?>', 
                                                '<?php echo addslashes($admin['email']); ?>', 
                                                '<?php echo addslashes($admin['phone'] ?? ''); ?>', 
                                                '<?php echo $admin['role']; ?>', 
                                                <?php echo $admin['is_active'] ? 1 : 0; ?>)"
                                        class="px-3 py-1.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors">
                                        <i class="fas fa-edit mr-1"></i>Modifier
                                    </button>

                                    <?php if (!$is_current_user): ?>
                                    <?php if ($admin['is_active']): ?>
                                    <a href="?toggle=deactivate&id=<?php echo $admin['id']; ?>"
                                        class="px-3 py-1.5 bg-orange-500 text-white text-sm rounded-lg hover:bg-orange-600 transition-colors"
                                        onclick="return confirm('Désactiver ce compte administrateur ?')">
                                        <i class="fas fa-ban mr-1"></i>Désactiver
                                    </a>
                                    <?php else: ?>
                                    <a href="?toggle=activate&id=<?php echo $admin['id']; ?>"
                                        class="px-3 py-1.5 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition-colors">
                                        <i class="fas fa-check mr-1"></i>Activer
                                    </a>
                                    <?php endif; ?>

                                    <a href="?reset_password=1&id=<?php echo $admin['id']; ?>"
                                        class="px-3 py-1.5 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition-colors"
                                        onclick="return confirm('Réinitialiser le mot de passe de cet administrateur ?')">
                                        <i class="fas fa-key mr-1"></i>
                                    </a>

                                    <?php if ($admin['role'] != 'student'): ?>
                                    <a href="?revoke=1&id=<?php echo $admin['id']; ?>"
                                        class="px-3 py-1.5 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition-colors"
                                        onclick="return confirm('⚠️ Révoquer les droits administrateur de <?php echo addslashes($admin['first_name']); ?> ?')">
                                        <i class="fas fa-user-minus mr-1"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-bolt mr-1"></i>
                                    <?php echo $admin['actions_30d'] ?? 0; ?> actions (30j)
                                </span>
                            </div>
                        </div>

                        <!-- Pied de carte (permissions rapides) -->
                        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100">
                            <details class="group">
                                <summary
                                    class="flex items-center text-xs text-gray-600 cursor-pointer hover:text-gray-900">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    Voir les permissions
                                    <i
                                        class="fas fa-chevron-down ml-1 text-xs group-open:rotate-180 transition-transform"></i>
                                </summary>
                                <div class="mt-3 flex flex-wrap gap-1">
                                    <?php 
                                        $permissions = getAdminPermissions($admin['role']);
                                        foreach (array_slice($permissions, 0, 5) as $perm): 
                                        ?>
                                    <span
                                        class="px-2 py-1 bg-white border border-gray-200 text-gray-700 text-xs rounded-full permission-tag">
                                        <i class="fas fa-check-circle text-green-500 mr-1"></i>
                                        <?php echo $perm; ?>
                                    </span>
                                    <?php endforeach; ?>
                                    <?php if (count($permissions) > 5): ?>
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                        +<?php echo count($permissions) - 5; ?> autres
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </details>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- PAGINATION -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-8 bg-white rounded-xl shadow-lg px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Page <span class="font-medium"><?php echo $page; ?></span> sur
                            <span class="font-medium"><?php echo $total_pages; ?></span>
                            (<?php echo $total_admins; ?> administrateurs)
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&role=<?php echo $role_filter; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-1"></i>Précédent
                            </a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?page=<?php echo $i; ?>&role=<?php echo $role_filter; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&role=<?php echo $role_filter; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                Suivant<i class="fas fa-chevron-right ml-1"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- SECTION HIÉRARCHIE ET PERMISSIONS -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
                    <!-- Hiérarchie des rôles -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-sitemap text-blue-500 mr-2"></i>
                            Hiérarchie des rôles
                        </h2>

                        <div class="space-y-6">
                            <!-- Super Admin -->
                            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-lg p-5 text-white">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-crown text-xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold">Super Administrateur</h3>
                                            <p class="text-xs text-white/80">Accès complet et illimité</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 bg-white/20 rounded-full text-xs">
                                        <?php echo $global_stats['total_super_admins'] ?? 0; ?> actif(s)
                                    </span>
                                </div>
                                <ul class="grid grid-cols-2 gap-2 text-sm">
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Gestion complète
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Configuration système
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Gestion des admins
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Tous les logs
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Sauvegarde/restauration
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Mode maintenance
                                    </li>
                                </ul>
                            </div>

                            <!-- Admin -->
                            <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-lg p-5 text-white">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-user-shield text-xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold">Administrateur</h3>
                                            <p class="text-xs text-white/80">Gestion opérationnelle</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 bg-white/20 rounded-full text-xs">
                                        <?php echo $global_stats['total_admins'] ?? 0; ?> actif(s)
                                    </span>
                                </div>
                                <ul class="grid grid-cols-2 gap-2 text-sm">
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Vérification mentors
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Gestion signalements
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Modération avis
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Gestion matières
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Consultation logs
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Attribution badges
                                    </li>
                                </ul>
                                <div class="mt-3 pt-3 border-t border-white/20 text-xs text-white/80">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Ne peut pas gérer les administrateurs ni modifier la configuration système
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dernières actions admin -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-history text-purple-500 mr-2"></i>
                            Dernières actions administrateurs
                        </h2>

                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            <?php if (empty($admin_actions)): ?>
                            <p class="text-sm text-gray-500 text-center py-4">
                                Aucune action récente
                            </p>
                            <?php else: ?>
                            <?php foreach ($admin_actions as $action): ?>
                            <div class="flex items-start space-x-3 pb-3 border-b border-gray-100 last:border-0">
                                <div class="flex-shrink-0">
                                    <?php if ($action['avatar']): ?>
                                    <img src="<?php echo htmlspecialchars($action['avatar']); ?>"
                                        class="w-8 h-8 rounded-full">
                                    <?php else: ?>
                                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-user-shield text-gray-600 text-xs"></i>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($action['first_name'] . ' ' . $action['last_name']); ?>
                                    </p>
                                    <p class="text-xs text-gray-600 truncate">
                                        <?php echo htmlspecialchars($action['description']); ?>
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-clock mr-1"></i>
                                        <?php echo date('d/m/Y H:i', strtotime($action['created_at'])); ?>
                                    </p>
                                </div>
                                <?php if ($action['additional_data']): ?>
                                <span class="text-xs bg-gray-100 px-2 py-1 rounded-full">
                                    <i class="fas fa-info-circle text-gray-600"></i>
                                </span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="logs.php?action=admin_action"
                                class="text-sm text-green-600 hover:text-green-700 flex items-center">
                                <i class="fas fa-arrow-right mr-2"></i>
                                Voir tous les logs administrateurs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================= -->
    <!-- MODALS -->
    <!-- ========================================= -->

    <!-- MODAL AJOUTER ADMIN -->
    <div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-user-plus text-green-500 mr-2"></i>
                    Ajouter un administrateur
                </h3>
                <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" id="addAdminForm" class="space-y-4">
                <input type="hidden" name="add_admin" value="1">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                        <input type="text" name="first_name" required minlength="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                        <input type="text" name="last_name" required minlength="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rôle *</label>
                    <select name="role" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="">Sélectionnez</option>
                        <option value="admin">Administrateur</option>
                        <option value="super_admin">Super Administrateur</option>
                    </select>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                Un mot de passe temporaire sera généré automatiquement.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="send_email" id="send_email" checked
                        class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <label for="send_email" class="ml-2 text-sm text-gray-700">
                        Envoyer les identifiants par email
                    </label>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                        <i class="fas fa-plus mr-2"></i>Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL MODIFIER ADMIN -->
    <div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-user-edit text-blue-500 mr-2"></i>
                    Modifier l'administrateur
                </h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" id="editAdminForm" class="space-y-4">
                <input type="hidden" name="edit_admin" value="1">
                <input type="hidden" name="admin_id" id="edit_admin_id">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                        <input type="text" name="first_name" id="edit_first_name" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                        <input type="text" name="last_name" id="edit_last_name" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" id="edit_email" readonly disabled
                        class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">L'email ne peut pas être modifié.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" name="phone" id="edit_phone"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rôle *</label>
                    <select name="role" id="edit_role" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="admin">Administrateur</option>
                        <option value="super_admin">Super Administrateur</option>
                    </select>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="edit_is_active"
                        class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <label for="edit_is_active" class="ml-2 text-sm text-gray-700">
                        Compte actif
                    </label>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL IMPORT -->
    <div id="importModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-file-import text-indigo-500 mr-2"></i>
                    Importer des administrateurs
                </h3>
                <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="import_admins" value="1">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Fichier CSV
                    </label>
                    <input type="file" name="import_file" accept=".csv" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <p class="text-xs text-gray-500 mt-2">
                        Format: email, first_name, last_name, role
                    </p>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Les utilisateurs existants seront promus administrateurs.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeImportModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600">
                        <i class="fas fa-upload mr-2"></i>Importer
                    </button>
                </div>
            </form>

            <div class="mt-4 pt-4 border-t border-gray-200">
                <p class="text-xs text-gray-600 mb-2">Exemple de fichier CSV :</p>
                <pre class="text-xs bg-gray-50 p-2 rounded-lg overflow-x-auto">
email,first_name,last_name,role
admin@example.com,Jean,Dupont,admin
super@example.com,Marie,Martin,super_admin</pre>
                <a href="template_admins.csv" download
                    class="mt-2 text-xs text-green-600 hover:text-green-700 flex items-center">
                    <i class="fas fa-download mr-1"></i>Télécharger le template
                </a>
            </div>
        </div>
    </div>

    <!-- MODAL PERMISSIONS -->
    <div id="permissionsModal"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-2xl rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">
                    <i class="fas fa-shield-alt text-purple-500 mr-2"></i>
                    Détail des permissions
                </h3>
                <button onclick="closePermissionsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="permissionsContent" class="space-y-4">
                <!-- Rempli dynamiquement -->
            </div>

            <div class="flex justify-end mt-6">
                <button onclick="closePermissionsModal()"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Fermer
                </button>
            </div>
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

        // Sélection multiple
        $('#select-all').change(function() {
            $('.admin-checkbox').prop('checked', $(this).prop('checked'));
            updateSelectedCount();
        });

        $('.admin-checkbox').change(function() {
            updateSelectedCount();
            updateSelectAll();
        });

        function updateSelectedCount() {
            var count = $('.admin-checkbox:checked').length;
            $('#selected-count').text(count + ' sélectionné(s)');
        }

        function updateSelectAll() {
            var allChecked = $('.admin-checkbox:checked').length === $('.admin-checkbox').length;
            $('#select-all').prop('checked', allChecked);
        }

        // Auto-submit filters
        $('select[name="role"], select[name="status"]').change(function() {
            $('#filterForm').submit();
        });

        // Charger les statistiques dynamiques
        loadAdminStats();
    });

    // =========================================
    // STATISTIQUES DYNAMIQUES
    // =========================================
    function loadAdminStats() {
        $.ajax({
            url: 'ajax/admin_stats.php',
            method: 'GET',
            success: function(stats) {
                $('#total-reports').text(stats.reports_month || 0);
                $('#total-verified').text(stats.verified_week || 0);
            }
        });
    }

    // =========================================
    // MODALS
    // =========================================
    function openAddModal() {
        $('#addModal').removeClass('hidden');
    }

    function closeAddModal() {
        $('#addModal').addClass('hidden');
        $('#addAdminForm')[0].reset();
    }

    function openEditModal(id, firstName, lastName, email, phone, role, isActive) {
        $('#edit_admin_id').val(id);
        $('#edit_first_name').val(firstName);
        $('#edit_last_name').val(lastName);
        $('#edit_email').val(email);
        $('#edit_phone').val(phone);
        $('#edit_role').val(role);
        $('#edit_is_active').prop('checked', isActive == 1);

        $('#editModal').removeClass('hidden');
    }

    function closeEditModal() {
        $('#editModal').addClass('hidden');
        $('#editAdminForm')[0].reset();
    }

    function openImportModal() {
        $('#importModal').removeClass('hidden');
    }

    function closeImportModal() {
        $('#importModal').addClass('hidden');
    }

    function openPermissionsModal(role) {
        var permissions = getPermissionsByRole(role);
        var html = generatePermissionsHTML(role, permissions);
        $('#permissionsContent').html(html);
        $('#permissionsModal').removeClass('hidden');
    }

    function closePermissionsModal() {
        $('#permissionsModal').addClass('hidden');
    }

    function getPermissionsByRole(role) {
        if (role === 'super_admin') {
            return [
                'Gestion complète des utilisateurs',
                'Gestion des administrateurs',
                'Configuration système',
                'Accès à tous les logs',
                'Modification des paramètres globaux',
                'Gestion des badges et récompenses',
                'Modération des signalements',
                'Export des données',
                'Sauvegarde et restauration',
                'Accès au mode maintenance',
                'Gestion des sessions',
                'Vérification des mentors'
            ];
        } else {
            return [
                'Vérification des mentors',
                'Gestion des signalements',
                'Modération des avis',
                'Gestion des matières',
                'Consultation des logs',
                'Gestion des sessions',
                'Attribution des badges',
                'Contact utilisateurs',
                'Export limité',
                'Tableau de bord'
            ];
        }
    }

    function generatePermissionsHTML(role, permissions) {
        var roleLabel = role === 'super_admin' ? 'Super Administrateur' : 'Administrateur';
        var roleClass = role === 'super_admin' ? 'from-purple-600 to-pink-600' : 'from-blue-600 to-cyan-600';

        var html = `
                <div class="bg-gradient-to-r ${roleClass} rounded-lg p-4 text-white">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas ${role === 'super_admin' ? 'fa-crown' : 'fa-user-shield'} text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">${roleLabel}</h4>
                            <p class="text-sm text-white/80">${permissions.length} permissions</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-4">
            `;

        permissions.forEach(function(perm) {
            html += `
                    <div class="flex items-center p-2 bg-gray-50 rounded-lg">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span class="text-sm text-gray-700">${perm}</span>
                    </div>
                `;
        });

        html += '</div>';

        return html;
    }

    // =========================================
    // CONFIRMATIONS
    // =========================================
    function confirmBulkAction() {
        var action = $('select[name="bulk_action"]').val();
        var count = $('.admin-checkbox:checked').length;

        if (!action) {
            alert('Veuillez sélectionner une action');
            return false;
        }

        if (count === 0) {
            alert('Veuillez sélectionner au moins un administrateur');
            return false;
        }

        if (action === 'revoke') {
            return confirm('⚠️ Révoquer les droits administrateur de ' + count + ' utilisateur(s) ?');
        }

        if (action === 'deactivate') {
            return confirm('Désactiver ' + count + ' compte(s) administrateur ?');
        }

        return confirm('Appliquer "' + action + '" à ' + count + ' administrateur(s) ?');
    }

    // =========================================
    // FERMETURE DES MODALS AU CLIC EXTERIEUR
    // =========================================
    window.onclick = function(event) {
        var addModal = document.getElementById('addModal');
        var editModal = document.getElementById('editModal');
        var importModal = document.getElementById('importModal');
        var permissionsModal = document.getElementById('permissionsModal');

        if (event.target == addModal) closeAddModal();
        if (event.target == editModal) closeEditModal();
        if (event.target == importModal) closeImportModal();
        if (event.target == permissionsModal) closePermissionsModal();
    }

    // =========================================
    // RAFRAÎCHISSEMENT AUTOMATIQUE
    // =========================================
    setInterval(function() {
        loadAdminStats();
    }, 60000);
    </script>
</body>

</html>