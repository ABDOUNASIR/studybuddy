<?php
require_once 'config/config.php';

// Vérifier si un token est présent dans l'URL
if (!isset($_GET['token']) || empty($_GET['token'])) {
    redirectWithMessage(
        'view/auth/register', 
        'error', 
        'Lien de vérification invalide. Veuillez réessayer.'
    );
}

$token = sanitize($_GET['token']);

// Valider le format du token (64 caractères hexadécimaux)
if (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
    redirectWithMessage(
        'view/auth/register', 
        'error', 
        'Format de token invalide.'
    );
}

try {
    // Connexion à la base de données
    $db = getDatabaseConnection();
    
    if (!$db) {
        throw new Exception('Erreur de connexion à la base de données');
    }
    
    // Vérifier si le token existe et n'a pas encore été utilisé
    $query = "SELECT id, email, first_name, is_verified 
              FROM users 
              WHERE verification_token = :token 
              AND is_verified = 0 
              AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(":token", $token);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        // Token invalide, expiré ou déjà utilisé
        $query_check_verified = "SELECT id FROM users WHERE verification_token = :token AND is_verified = 1";
        $stmt_check = $db->prepare($query_check_verified);
        $stmt_check->bindParam(":token", $token);
        $stmt_check->execute();
        
        if ($stmt_check->rowCount() > 0) {
            redirectWithMessage(
                'view/auth/login', 
                'error', 
                'Ce lien a déjà été utilisé. Votre compte est déjà vérifié.'
            );
        } else {
            redirectWithMessage(
                'view/auth/register', 
                'error', 
                'Lien de vérification invalide ou expiré. Veuillez demander un nouveau lien.'
            );
        }
    }
    
    // Récupérer les informations de l'utilisateur
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Mettre à jour l'utilisateur comme vérifié
    $update_query = "UPDATE users 
                     SET is_verified = 1, 
                         email_verified_at = NOW(), 
                         verification_token = NULL,
                         updated_at = NOW()
                     WHERE id = :id AND verification_token = :token";
    
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(":id", $user['id']);
    $update_stmt->bindParam(":token", $token);
    
    if ($update_stmt->execute()) {
        // Envoyer un email de bienvenue
        sendWelcomeEmail($user['email'], $user['first_name']);
        
        // Rediriger vers la page de connexion avec un message de succès
        redirectWithMessage(
            'view/auth/login', 
            'success', 
            'Félicitations ! Votre email a été vérifié avec succès. Vous pouvez maintenant vous connecter.'
        );
    } else {
        throw new Exception('Erreur lors de la mise à jour du compte');
    }
    
} catch (Exception $e) {
    logError("Email verification error: " . $e->getMessage());
    redirectWithMessage(
        'view/auth/register', 
        'error', 
        'Une erreur est survenue lors de la vérification. Veuillez réessayer.'
    );
}

/**
 * Envoie un email de bienvenue après vérification
 */
function sendWelcomeEmail($user_email, $user_name) {
    try {
        require_once 'vendor/autoload.php';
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
        $mail->Subject = 'Bienvenue sur ' . APP_NAME . ' !';
        
        $message = getWelcomeEmailTemplate($user_name);
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        logError("Welcome email error: " . $e->getMessage());
        return false;
    }
}

/**
 * Template de l'email de bienvenue
 */
function getWelcomeEmailTemplate($name) {
    $dashboard_url = APP_URL . '/view/student_dashboard';
    $browse_mentors_url = APP_URL . '/view/mentors';
    
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 0 auto; background: #ffffff; }
            .header { background: linear-gradient(135deg, #10B981, #3B82F6); color: white; padding: 40px; text-align: center; }
            .content { padding: 30px; background: #f9f9f9; }
            .button { background: #10B981; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px; }
            .feature { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid #10B981; }
            .footer { text-align: center; padding: 20px; background: #f1f1f1; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🎉 Félicitations {$name} !</h1>
                <p>Votre compte StudyBuddy est maintenant activé</p>
            </div>
            
            <div class='content'>
                <h2>Bienvenue dans notre communauté d'entraide étudiante</h2>
                <p>Nous sommes ravis de vous accueillir sur <strong>" . APP_NAME . "</strong>, la plateforme gratuite de mentorat entre étudiants.</p>
                
                <div class='feature'>
                    <h3>🚀 Commencez dès maintenant</h3>
                    <p>Explorez les fonctionnalités qui vous attendent :</p>
                    <ul>
                        <li><strong>Trouver un mentor</strong> - Obtenez de l'aide dans vos matières</li>
                        <li><strong>Réserver des sessions</strong> - Planifiez des rendez-vous avec des mentors</li>
                        <li><strong>Progresser ensemble</strong> - Bénéficiez d'un accompagnement personnalisé</li>
                    </ul>
                </div>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$dashboard_url}' class='button'>Accéder à mon tableau de bord</a>
                    <a href='{$browse_mentors_url}' class='button' style='background: #3B82F6;'>Découvrir les mentors</a>
                </div>
                
                <div class='feature'>
                    <h3>💡 Le saviez-vous ?</h3>
                    <p>Sur StudyBuddy, tout est <strong>gratuit et solidaire</strong>. Les mentors sont des étudiants bénévoles qui partagent leurs connaissances pour aider la communauté.</p>
                </div>
                
                <div class='feature'>
                    <h3>🤝 Devenez mentor à votre tour</h3>
                    <p>Vous excellez dans une matière ? Partagez vos connaissances et aidez d'autres étudiants en devenant mentor depuis votre tableau de bord.</p>
                </div>
                
                <p><strong>Besoin d'aide ?</strong> Notre équipe est là pour vous accompagner.</p>
            </div>
            
            <div class='footer'>
                <p>© " . date('Y') . " " . APP_NAME . ". Tous droits réservés.</p>
                <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
            </div>
        </div>
    </body>
    </html>
    ";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification email - <?php echo APP_NAME; ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-sans bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <a href="../" class="flex items-center space-x-3">
                        <div class="bg-green-500 text-white p-2 rounded-lg">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <span class="text-xl font-bold text-gray-800"><?php echo APP_NAME; ?></span>
                            <div class="text-green-600 text-sm font-medium">Entraide étudiante gratuite</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page de traitement (normalement redirigé, ceci est une sauvegarde) -->
    <div class="min-h-screen flex items-center justify-center py-8 px-4">
        <div class="max-w-md w-full text-center">
            <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-envelope-open-text text-blue-600 text-3xl"></i>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-800 mb-4">Vérification en cours...</h1>
                
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-500 mx-auto mb-6"></div>
                
                <p class="text-gray-600 mb-6">
                    Nous vérifions votre lien de confirmation. Veuillez patienter quelques instants.
                </p>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Si la redirection ne fonctionne pas, 
                    <a href="view/login" class="text-green-600 hover:text-green-700 font-semibold">
                        cliquez ici pour vous connecter
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Redirection automatique après 3 secondes si toujours sur cette page
        setTimeout(function() {
            window.location.href = 'view/auth/login';
        }, 15000);
    </script>
</body>
</html>