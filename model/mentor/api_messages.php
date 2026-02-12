<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'MentorMessageModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new MentorMessageModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'conversations';

        if ($action === 'conversations') {
            echo json_encode(['success' => true, 'conversations' => $model->getConversations($userId)]);
        } 
        elseif ($action === 'messages') {
            echo json_encode(['success' => true, 'messages' => $model->getMessages($_GET['conv_id'])]);
        }
        // C'est ici que votre JS appelle pour la modale
        elseif ($action === 'get_all_contacts') {
            echo json_encode(['success' => true, 'contacts' => $model->getAllContacts($userId)]);
        }
    } 
    elseif ($method === 'POST') {
        // Gérer l'upload de fichier
        if (isset($_FILES['file'])) {
            $file = $_FILES['file'];
            $convId = $_POST['conversation_id'];
            $uploadDir = '../../uploads/chat/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $newName = uniqid() . '_' . basename($file['name']);
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
                $mime = mime_content_type($uploadDir . $newName);
                $type = (strpos($mime, 'image') === 0) ? 'image' : ((strpos($mime, 'video') === 0) ? 'video' : 'file');
                
                $fileData = ['path' => 'uploads/chat/' . $newName, 'name' => $file['name'], 'size' => $file['size'], 'type' => $mime];
                $model->sendMessage($convId, $userId, $type, null, $fileData);
                echo json_encode(['success' => true]);
            }
        } 
        else {
            // Actions JSON (Envoyer texte, Créer conv)
            $input = json_decode(file_get_contents('php://input'), true);
            
            if ($input['action'] === 'send_text') {
                $model->sendMessage($input['conv_id'], $userId, 'text', $input['content']);
                echo json_encode(['success' => true]);
            }
            elseif ($input['action'] === 'create_conv') {
                $targetId = $input['target_id'];
                $convId = $model->createPrivateConversation($userId, $targetId);
                echo json_encode(['success' => true, 'conversation_id' => $convId]);
            }
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>