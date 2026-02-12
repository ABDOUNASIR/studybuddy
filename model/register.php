<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyer les données
    $data = sanitize($_POST);
    
    // Validation des données
    $errors = validateRegistration($data);
    
    if (empty($errors)) {
        // Connexion à la base de données
        $db = getDatabaseConnection();
        
        if ($db) {
            // Vérifier si l'email existe déjà
            if (emailExists($db, $data['email'])) {
                $errors[] = "Cette adresse email est déjà utilisée.";
            } else {
                // Créer l'utilisateur
                $result = createStudent($db, $data);
                
                if ($result) {
                    // Envoyer l'email de vérification
                    $emailSent = sendVerificationEmail(
                        $result['email'],
                        $result['first_name'],
                        $result['verification_token']
                    );
                    
                    if ($emailSent) {
                        redirectWithMessage(
                            '../view/auth/register.php', 
                            'success', 
                            'Inscription réussie ! Vérifiez votre email pour activer votre compte.'
                        );
                    } else {
                        $errors[] = "Compte créé mais échec de l'envoi de l'email de vérification.";
                    }
                } else {
                    $errors[] = "Erreur lors de la création du compte.";
                }
            }
        } else {
            $errors[] = "Erreur de connexion à la base de données.";
        }
    }
    
    // Si erreurs, rediriger avec les erreurs
    if (!empty($errors)) {
        $_SESSION['form_data'] = $data;
        redirectWithMessage(
            '../view/auth/register.php', 
            'error', 
            implode('<br>', $errors)
        );
    }
}

function validateRegistration($data) {
    $errors = [];
    
    // Champs requis
    $required = ['first_name', 'last_name', 'email', 'password', 'confirm_password', 'university', 'field_of_study', 'year_of_study'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[] = "Le champ " . str_replace('_', ' ', $field) . " est obligatoire.";
        }
    }
    
    // Validation email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    
    // Validation mot de passe
    if (strlen($data['password']) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    
    if (!preg_match('/[A-Z]/', $data['password'])) {
        $errors[] = "Le mot de passe doit contenir au moins une majuscule.";
    }
    
    if (!preg_match('/[0-9]/', $data['password'])) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre.";
    }
    
    if ($data['password'] !== $data['confirm_password']) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    
    // Validation conditions
    if (!isset($data['terms'])) {
        $errors[] = "Vous devez accepter les conditions d'utilisation.";
    }
    
    return $errors;
}

function emailExists($db, $email) {
    $query = "SELECT id FROM users WHERE email = :email AND is_active = 1 LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    return $stmt->rowCount() > 0;
}

function createStudent($db, $data) {
    $verification_token = bin2hex(random_bytes(32));
    // id a 9 chiffres
    $id = random_int(100000000, 999999999);
    
    $query = "INSERT INTO users 
              SET  id=$id, email=:email, password=:password, role='student', 
              first_name=:first_name, last_name=:last_name, 
              university=:university, field_of_study=:field_of_study, 
              year_of_study=:year_of_study, verification_token=:verification_token,
              created_at=NOW()";
    
    $stmt = $db->prepare($query);
    
    // Hash du mot de passe avec pepper
    $password_hash = password_hash($data['password'] . PEPPER, PASSWORD_DEFAULT);
    
    $stmt->bindParam(":email", $data['email']);
    $stmt->bindParam(":password", $password_hash);
    $stmt->bindParam(":first_name", $data['first_name']);
    $stmt->bindParam(":last_name", $data['last_name']);
    $stmt->bindParam(":university", $data['university']);
    $stmt->bindParam(":field_of_study", $data['field_of_study']);
    $stmt->bindParam(":year_of_study", $data['year_of_study']);
    $stmt->bindParam(":verification_token", $verification_token);
    
    if ($stmt->execute()) {
        return [
            'id' => $db->lastInsertId(),
            'verification_token' => $verification_token,
            'first_name' => $data['first_name'],
            'email' => $data['email']
        ];
    }
    return false;
}

function sendVerificationEmail($user_email, $user_name, $verification_token) {
    try {
        require_once '../vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Configuration SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Expéditeur
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($user_email, $user_name);
        
        // Contenu
        $mail->isHTML(true);
        $mail->Subject = 'Vérifiez votre email - ' . APP_NAME;
        
        $verification_url = APP_URL . '/verify-email.php?token=' . $verification_token;
        
        $message = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #10B981, #3B82F6); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .button { background: #10B981; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Bienvenue sur StudyBuddy !</h1>
                </div>
                <div class='content'>
                    <h2>Bonjour {$user_name},</h2>
                    <p>Merci de vous être inscrit sur StudyBuddy, la plateforme d'entraide étudiante gratuite.</p>
                    <p>Pour activer votre compte et commencer à bénéficier du mentorat, veuillez vérifier votre adresse email :</p>
                    
                    <p style='text-align: center; margin: 30px 0;'>
                        <a href='{$verification_url}' class='button'>Vérifier mon email</a>
                    </p>
                    
                    <p>Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :</p>
                    <p style='word-break: break-all; color: #3B82F6;'>{$verification_url}</p>
                    
                    <p><strong>Attention :</strong> Ce lien expirera dans 24 heures.</p>
                </div>
                <div class='footer'>
                    <p>© 2024 " . APP_NAME . ". Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Ajouter cette fonction dans model/register.php, après sendVerificationEmail()

function sendWelcomeEmail($user_email, $user_name) {
    try {
        require_once '../vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Configuration SMTP (même configuration que sendVerificationEmail)
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Expéditeur
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($user_email, $user_name);
        
        // Contenu
        $mail->isHTML(true);
        $mail->Subject = 'Bienvenue sur ' . APP_NAME . ' !';
        
        $dashboard_url = APP_URL . '/view/student_dashboard.php';
        
        $message = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #10B981, #3B82F6); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Bienvenue sur " . APP_NAME . " !</h1>
                </div>
                <div class='content'>
                    <h2>Bonjour {$user_name},</h2>
                    <p>Votre inscription sur <strong>" . APP_NAME . "</strong> a été confirmée avec succès.</p>
                    <p>Vous pouvez maintenant :</p>
                    <ul>
                        <li>Accéder à votre tableau de bord</li>
                        <li>Rechercher des mentors dans vos matières</li>
                        <li>Réserver des sessions de mentorat</li>
                    </ul>
                    <p>Nous vous souhaitons une excellente expérience sur notre plateforme !</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->Body = $message;
        $mail->AltBody = "Bonjour {$user_name}, votre inscription sur " . APP_NAME . " a été confirmée. Vous pouvez maintenant accéder à toutes les fonctionnalités.";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        logError("Welcome email error: " . $e->getMessage());
        return false;
    }
}
        
        $mail->Body = $message;
        $mail->AltBody = "Bonjour {$user_name},\n\nVeuillez vérifier votre email en cliquant sur ce lien : {$verification_url}";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        logError("Email error: " . $e->getMessage());
        return false;
    }
}
?>