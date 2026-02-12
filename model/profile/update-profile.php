<?php
// 1. SÉCURITÉ JSON : On désactive l'affichage des erreurs PHP brutes
ini_set('display_errors', 0);
error_reporting(E_ALL);

// On démarre le tampon pour capturer tout output indésirable
ob_start();

// Headers
header('Content-Type: application/json; charset=utf-8');

// Démarrage session et inclusion config

require_once '../../config/config.php';

$response = [
    'success' => false,
    'message' => 'Une erreur inconnue est survenue.',
    'user' => null
];

try {
    // 2. VÉRIFICATION AUTHENTIFICATION
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Session expirée. Veuillez vous reconnecter.');
    }
    
    $userId = $_SESSION['user_id'];
    
    // 3. RÉCUPÉRATION DES DONNÉES JSON
    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);
    
    if (json_last_error() !== JSON_ERROR_NONE || !$data) {
        throw new Exception('Format de données invalide.');
    }

    // 4. LISTE DES CHAMPS AUTORISÉS (Whitelist)
    // J'ai ajouté 'date_of_birth' ici
    $allowedFields = [
        'first_name', 
        'last_name', 
        'phone', 
        'date_of_birth', 
        'university', 
        'field_of_study', 
        'bio', 
        'city', 
        'country', 
        'teaching_approach', 
        'motivation',
        'linkedin_profile'
    ];

    $updates = [];
    $params = [];

    // 5. CONSTRUCTION DYNAMIQUE DE LA REQUÊTE
    foreach ($allowedFields as $field) {
        // On vérifie si la donnée existe dans le JSON reçu (même si elle est vide)
        if (array_key_exists($field, $data)) {
            
            $value = trim(strip_tags($data[$field]));
            
            // Validation spécifique pour le téléphone
            if ($field === 'phone' && strlen($value) > 20) {
                throw new Exception('Le numéro de téléphone est trop long.');
            }

            // Traitement spécifique pour la date de naissance
            if ($field === 'date_of_birth') {
                // Si la date est vide, on la met à NULL pour éviter l'erreur "0000-00-00" ou format invalide
                if (empty($value)) {
                    $value = null;
                }
                // Sinon, on s'assure qu'elle est propre (le format attendu par MySQL est YYYY-MM-DD)
            }
            
            $updates[] = "$field = :$field";
            $params[":$field"] = $value;
        }
    }

    // Si aucune donnée valide n'est envoyée
    if (empty($updates)) {
        throw new Exception('Aucune modification détectée.');
    }

    // Ajout de l'ID pour la clause WHERE
    $params[':id'] = $userId;

    // 6. EXÉCUTION DE LA MISE À JOUR
    $db = getDatabaseConnection();
    
    $sql = "UPDATE users SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute($params)) {
        
        // 7. MISE À JOUR DE LA SESSION
        if (isset($data['first_name'])) $_SESSION['user_first_name'] = $data['first_name'];
        if (isset($data['last_name'])) $_SESSION['user_last_name'] = $data['last_name'];
        
        // Préparation du retour
        $firstName = isset($data['first_name']) ? $data['first_name'] : ($_SESSION['user_first_name'] ?? '');
        $lastName = isset($data['last_name']) ? $data['last_name'] : ($_SESSION['user_last_name'] ?? '');

        $response['success'] = true;
        $response['message'] = 'Profil mis à jour avec succès !';
        $response['user'] = [
            'name' => trim($firstName . ' ' . $lastName)
        ];
    } else {
        throw new Exception('Erreur lors de l\'enregistrement en base de données.');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    $response['message'] = $e->getMessage();
}

// 8. NETTOYAGE ET ENVOI
ob_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
?>