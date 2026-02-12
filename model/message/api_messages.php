<?php
// model/api_messages.php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

require_once '../../config/config.php';
require_once 'MessageModel.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new MessageModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'conversations';

        if ($action === 'conversations') {
            echo json_encode(['success' => true, 'conversations' => $model->getConversations($userId)]);
        } 
        elseif ($action === 'messages') {
            $contactId = $_GET['contact_id'];
            echo json_encode(['success' => true, 'messages' => $model->getMessages($userId, $contactId)]);
        }
        // NOUVEAU : Récupère tout le monde
        elseif ($action === 'get_all_contacts') {
            echo json_encode(['success' => true, 'contacts' => $model->getAllContacts($userId)]);
        }
    } 
    elseif ($method === 'POST') {
        // ... (Gestion identique de l'upload fichiers/vidéos que précédemment) ...
        $recipientId = $_POST['recipient_id'];
        $content = $_POST['content'] ?? '';
        $messageType = 'text';
        $fileData = null;

        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file'];
            $uploadDir = '../../uploads/messages/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid() . '.' . $extension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $mimeType = mime_content_type($destination);
                if (strpos($mimeType, 'image/') === 0) $messageType = 'image';
                elseif (strpos($mimeType, 'video/') === 0) $messageType = 'video';
                else $messageType = 'file';

                $fileData = ['path' => 'uploads/messages/' . $newFileName, 'name' => $file['name'], 'size' => $file['size'], 'type' => $mimeType];
            }
        }

        if ($content === '' && $messageType === 'text') throw new Exception("Vide");

        $result = $model->sendMessage($userId, $recipientId, $messageType, $content, $fileData);
        echo json_encode(['success' => $result]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>