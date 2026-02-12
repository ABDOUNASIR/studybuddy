<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyer les données
    
    $data = sanitize($_POST);
    
    // Validation des données
    $errors = validateLogin($data);
    
    if (empty($errors)) {
        // Connexion à la base de données
        $db = getDatabaseConnection();
        
        if ($db) {
            // Tentative de connexion
            $result = authenticateUser($db, $data['email'], $data['password']);
            
            if ($result['success']) {
                // Connexion réussie
                $user = $result['user'];
                
                // Créer la session
                createUserSession($user, isset($data['remember']));
                
                // Rediriger vers le tableau de bord
                redirectToDashboard($user['role']);
                
            } else {
                $errors[] = $result['message'];
            }
        } else {
            $errors[] = "Erreur de connexion à la base de données.";
        }
    }
    
    // Si erreurs, rediriger avec les erreurs
    if (!empty($errors)) {
        $_SESSION['login_email'] = $data['email'];
        redirectWithMessage(
            '../view/auth/login.php', 
            'error', 
            implode('<br>', $errors)
        );
    }
}

function validateLogin($data) {
    $errors = [];
    
    // Champs requis
    if (empty($data['email'])) {
        $errors[] = "L'email est obligatoire.";
    }
    
    if (empty($data['password'])) {
        $errors[] = "Le mot de passe est obligatoire.";
    }
    
    // Validation email
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    
    return $errors;
}

function authenticateUser($db, $email, $password) {
    try {
        // Rechercher l'utilisateur par email
        $query = "SELECT *
                  FROM users 
                  WHERE email = :email 
                  LIMIT 1";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            return [
                'success' => false,
                'message' => "Aucun compte trouvé avec cet email."
            ];
        }
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Vérifier si le compte est actif
        if (!$user['is_active']) {
            return [
                'success' => false,
                'message' => "Ce compte a été désactivé."
            ];
        }
        
        // Vérifier si l'email est vérifié
        if (!$user['is_verified']) {
            return [
                'success' => false,
                'message' => "Veuillez vérifier votre email avant de vous connecter."
            ];
        }
        
        // Vérifier le mot de passe
        if (password_verify($password . PEPPER, $user['password'])) {
            // Mettre à jour la dernière connexion
            updateLastLogin($db, $user['id']);
            
            return [
                'success' => true,
                'user' => $user
            ];
        } else {
            return [
                'success' => false,
                'message' => "Mot de passe incorrect."
            ];
        }
        
    } catch (Exception $e) {
        logError("Authentication error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => "Erreur lors de l'authentification."
        ];
    }
}

function updateLastLogin($db, $user_id) {
    $query = "UPDATE users SET last_login_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $user_id);
    $stmt->execute();
}

function createUserSession($user, $remember = false) {
    // Régénérer l'ID de session pour la sécurité
    session_regenerate_id(true);
    
    // Stocker les informations utilisateur en session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['user_first_name'] = $user['first_name'];
    $_SESSION['user_avatar'] = $user['avatar'];
    $_SESSION['user_university'] = $user['university'];
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();
    
    // Si "Se souvenir de moi" est coché, créer un cookie
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        $expiry = time() + (30 * 24 * 60 * 60); // 30 jours
        
        // Stocker le token en base de données (vous devrez créer une table remember_tokens)
        // setRememberToken($user['id'], $token, $expiry);
        
        // Créer le cookie
        setcookie('remember_token', $token, $expiry, '/', '', true, true);
    }
}

function redirectToDashboard($role) {
    $dashboard_url = '../view/';
    
    switch ($role) {
        case 'student':
            $dashboard_url .= 'student_dashboard';
            break;
        case 'mentor':
            $dashboard_url .= 'mentor/dashboard';
            break;
        case 'admin':
            $dashboard_url .= 'admin/dashboard';
            break;
        case 'super_admin':
            $dashboard_url .= 'super_admin/';
            break;
        default:
            $dashboard_url .= 'student_dashboard';
    }
    
    $_SESSION['success'] = "Connexion réussie ! Bienvenue sur " . APP_NAME . ".";
    header('Location: ' . $dashboard_url);
    exit;
}

// Fonction pour les comptes de démonstration (optionnelle)
function authenticateDemoAccount($email, $password) {
    $demo_accounts = [
        'etudiant@studybuddy.fr' => [
            'password' => 'demo123',
            'user' => [
                'id' => 1,
                'email' => 'etudiant@studybuddy.fr',
                'role' => 'student',
                'first_name' => 'Étudiant',
                'last_name' => 'Demo',
                'is_verified' => 1,
                'is_active' => 1,
                'university' => 'Université Paris-Saclay',
                'avatar' => null
            ]
        ],
        'mentor@studybuddy.fr' => [
            'password' => 'demo123',
            'user' => [
                'id' => 2,
                'email' => 'mentor@studybuddy.fr',
                'role' => 'mentor',
                'first_name' => 'Mentor',
                'last_name' => 'Demo',
                'is_verified' => 1,
                'is_active' => 1,
                'university' => 'Sorbonne Université',
                'avatar' => null
            ]
        ]
    ];
    
    if (isset($demo_accounts[$email]) && $demo_accounts[$email]['password'] === $password) {
        return [
            'success' => true,
            'user' => $demo_accounts[$email]['user']
        ];
    }
    
    return [
        'success' => false,
        'message' => "Compte de démonstration non trouvé."
    ];
}
?>