<?php
// model/mentor/profile_api.php

require_once 'ProfileModel.php';

// Démarrer la session si nécessaire (profile endpoints called directly via AJAX)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Vérifier l'authentification
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Non authentifié']);
    exit();
}

$profileModel = new ProfileModel();
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get_profile':
            $result = $profileModel->getProfile();
            echo json_encode($result);
            break;
            
        case 'update_profile':
            $input = json_decode(file_get_contents('php://input'), true);
            $result = $profileModel->updateProfile($input);
            echo json_encode($result);
            break;
            
        case 'update_avatar':
            if (isset($_FILES['avatar'])) {
                $result = $profileModel->updateAvatar($_FILES['avatar']);
                echo json_encode($result);
            } else {
                echo json_encode(['success' => false, 'error' => 'Aucun fichier uploadé']);
            }
            break;
            
        case 'add_skill':
            $input = json_decode(file_get_contents('php://input'), true);
            $result = $profileModel->addSkill($input);
            echo json_encode($result);
            break;
            
        case 'remove_skill':
            $skillId = $_GET['skill_id'] ?? 0;
            $result = $profileModel->removeSkill($skillId);
            echo json_encode($result);
            break;
            
        case 'deactivate_account':
            $reason = $_POST['reason'] ?? '';
            $result = $profileModel->deactivateAccount($reason);
            echo json_encode($result);
            break;
            
        case 'request_deletion':
            $reason = $_POST['reason'] ?? '';
            $result = $profileModel->requestAccountDeletion($reason);
            echo json_encode($result);
            break;
            
        case 'cancel_deletion':
            $result = $profileModel->cancelDeletionRequest();
            echo json_encode($result);
            break;
            
        case 'change_password':
            $input = json_decode(file_get_contents('php://input'), true);
            $currentPassword = $input['current_password'] ?? '';
            $newPassword = $input['new_password'] ?? '';
            $result = $profileModel->changePassword($currentPassword, $newPassword);
            echo json_encode($result);
            break;
            
        case 'get_recent_stats':
            $result = $profileModel->getRecentStats();
            echo json_encode(['success' => true, 'stats' => $result]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Action non reconnue']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>