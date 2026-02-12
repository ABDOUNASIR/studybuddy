<?php
session_start();
require_once '../../config/config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non connecté']);
    exit;
}

// Vérifier la méthode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    if (!$db) {
        throw new Exception('Erreur de connexion à la base de données');
    }
    
    // Vérifier si un fichier a été uploadé
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['error' => 'Aucun fichier uploadé ou erreur d\'upload']);
        exit;
    }
    
    $file = $_FILES['avatar'];
    
    // Validation du fichier
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        http_response_code(400);
        echo json_encode(['error' => 'Type de fichier non autorisé. Formats acceptés: JPG, PNG, GIF, WebP']);
        exit;
    }
    
    if ($file['size'] > $max_size) {
        http_response_code(400);
        echo json_encode(['error' => 'Fichier trop volumineux (max 5MB)']);
        exit;
    }
    
    // Créer le dossier uploads s'il n'existe pas
    $upload_dir = '../../uploads/avatars/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Générer un nom de fichier unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'avatar_' . $user_id . '_' . time() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    // Déplacer le fichier uploadé
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Erreur lors du déplacement du fichier');
    }
    
    // Redimensionner l'image si nécessaire
    resizeImage($filepath, 200, 200);
    
    // Chemin relatif pour la base de données
    $db_path = 'uploads/avatars/' . $filename;
    
    // Supprimer l'ancien avatar si existant
    $query = "SELECT avatar FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $user_id);
    $stmt->execute();
    $old_avatar = $stmt->fetchColumn();
    
    if ($old_avatar && file_exists('../../' . $old_avatar) && $old_avatar !== 'uploads/avatars/default.png') {
        unlink('../../' . $old_avatar);
    }
    
    // Mettre à jour la base de données
    $query = "UPDATE users SET avatar = :avatar, updated_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":avatar", $db_path);
    $stmt->bindParam(":id", $user_id);
    
    if ($stmt->execute()) {
        // Mettre à jour la session
        $_SESSION['user_avatar'] = $db_path;
        
        echo json_encode([
            'success' => true,
            'message' => 'Avatar mis à jour avec succès',
            'avatar_url' => APP_URL . '/' . $db_path . '?t=' . time() // Cache buster
        ]);
    } else {
        throw new Exception('Erreur lors de la mise à jour de l\'avatar');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
}

function resizeImage($filepath, $max_width, $max_height) {
    list($width, $height, $type) = getimagesize($filepath);
    
    if ($width <= $max_width && $height <= $max_height) {
        return; // Pas besoin de redimensionner
    }
    
    // Calculer les nouvelles dimensions
    $ratio = $width / $height;
    
    if ($max_width / $max_height > $ratio) {
        $new_width = $max_height * $ratio;
        $new_height = $max_height;
    } else {
        $new_width = $max_width;
        $new_height = $max_width / $ratio;
    }
    
    // Créer une nouvelle image
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($filepath);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($filepath);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($filepath);
            break;
        case IMAGETYPE_WEBP:
            $source = imagecreatefromwebp($filepath);
            break;
        default:
            return; // Format non supporté
    }
    
    $destination = imagecreatetruecolor($new_width, $new_height);
    
    // Conserver la transparence pour PNG et GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagecolortransparent($destination, imagecolorallocatealpha($destination, 0, 0, 0, 127));
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
    }
    
    // Redimensionner
    imagecopyresampled($destination, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
    
    // Sauvegarder
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($destination, $filepath, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($destination, $filepath, 9);
            break;
        case IMAGETYPE_GIF:
            imagegif($destination, $filepath);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($destination, $filepath, 90);
            break;
    }
    
    // Libérer la mémoire
    imagedestroy($source);
    imagedestroy($destination);
}
?>