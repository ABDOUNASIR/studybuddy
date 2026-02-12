<?php
require_once '../config/config.php';

// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Récupérer les informations utilisateur depuis la session
$user_id = $_SESSION['user_id'] ?? null;

// Initialiser les variables utilisateur
$user_email = '';
$user_role = '';
$user_name = 'Utilisateur';
$user_first_name = '';
$user_avatar = '../view/images/profiles/avatar.jfif';
$user_university = '';
$user_theme = 1; // Thème clair par défaut

if ($isLoggedIn && $user_id) {
    try {
        $db = getDatabaseConnection();
        if ($db) {
            // Récupérer toutes les informations utilisateur + le thème
            $query = "SELECT email, role, first_name, last_name, avatar, university, theme 
                      FROM users 
                      WHERE id = :user_id AND is_active = 1 
                      LIMIT 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $user_email = $user_data['email'] ?? '';
                $user_role = $user_data['role'] ?? '';
                $user_first_name = $user_data['first_name'] ?? '';
                $user_last_name = $user_data['last_name'] ?? '';
                $user_name = $user_first_name . ' ' . $user_last_name;
                $user_avatar = "../" . ($user_data['avatar'] ?? $user_avatar);
                $user_university = $user_data['university'] ?? '';
                $user_theme = intval($user_data['theme'] ?? 1);
                
                // Mettre à jour la session avec les nouvelles données
                $_SESSION['user_email'] = $user_email;
                $_SESSION['user_role'] = $user_role;
                $_SESSION['user_name'] = $user_name;
                $_SESSION['user_first_name'] = $user_first_name;
                $_SESSION['user_avatar'] = $user_avatar;
                $_SESSION['user_university'] = $user_university;
            }
        }
    } catch (Exception $e) {
        // En cas d'erreur, on garde les valeurs par défaut
        error_log("Erreur chargement utilisateur: " . $e->getMessage());
    }
}

// Si l'utilisateur n'est pas connecté ou n'a pas de thème en BD, utiliser le cookie
if (!isset($user_theme) || $user_theme < 1 || $user_theme > 2) {
    $user_theme = isset($_COOKIE['studybuddy_theme']) ? intval($_COOKIE['studybuddy_theme']) : 1;
}

// Assurer que le thème est valide (1 ou 2)
$theme = ($user_theme === 2) ? 2 : 1;
$theme_class = $theme === 2 ? 'dark' : '';

// Nombre de notifications (à remplacer par une vraie requête SQL)
$notification_count = 0;
if ($isLoggedIn && $user_id) {
    try {
        $db = getDatabaseConnection();
        if ($db) {
            // Compter les notifications non lues
            $query = "SELECT COUNT(*) as count FROM notifications 
                      WHERE user_id = :user_id AND is_read = FALSE";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $notification_count = $result['count'] ?? 0;
        }
    } catch (Exception $e) {
        // Silently fail - les notifications sont optionnelles
    }
}

// Fonction pour obtenir le texte du rôle en français
function getRoleText($role) {
    $roles = [
        'student' => 'Étudiant',
        'mentor' => 'Mentor',
        'admin' => 'Administrateur',
        'super_admin' => 'Super Admin'
    ];
    return $roles[$role] ?? $role;
}

// Fonction pour obtenir le sous-titre selon le rôle
function getSubtitle($role) {
    $subtitles = [
        'student' => 'Trouve l\'aide dont tu as besoin',
        'mentor' => 'Partage tes connaissances',
        'admin' => 'Gère la plateforme',
        'super_admin' => 'Administration complète'
    ];
    return $subtitles[$role] ?? 'Entraide étudiante gratuite';
}
?>