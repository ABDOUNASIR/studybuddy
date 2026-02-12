<?php
// model/chat/ChatController.php
require_once 'Chat.php';

class ChatController {
    private $chat;
    
    public function __construct() {
        $this->chat = new Chat();
        // Définir le dossier d'upload
        $uploadDir = __DIR__ . '/uploads/';
        if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
        $this->chat->setUploadDir($uploadDir);
    }
    
    public function handleRequest($action, $data, $files) {
      
        
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['success' => false, 'error' => 'Non authentifié'], 401);
        }
        
        $userId = $_SESSION['user_id'];
        
        switch ($action) {
            // Conversations
            case 'get_conversations':
                $this->getConversations($userId);
                break;
            case 'get_conversation_details':
                $this->getConversationDetails($userId);
                break;
            case 'start_conversation':
                $this->startConversation($userId, $data);
                break;
            case 'create_group':
                $this->createGroup($userId, $data);
                break;
            case 'search_conversations':
                $this->searchConversations($userId, $data);
                break;
            case 'leave_conversation':
                $this->leaveConversation($userId, $data);
                break;
            case 'mark_as_read':
                $this->markAsRead($userId, $data);
                break;
                
            // Messages
            case 'get_messages':
                $this->getMessages($userId);
                break;
            case 'send_message':
                $this->sendMessage($userId, $data, $files);
                break;
            case 'delete_message':
                $this->deleteMessage($userId, $data);
                break;
            case 'edit_message':
                $this->editMessage($userId, $data);
                break;
            case 'check_new_messages':
                $this->checkNewMessages($userId, $data);
                break;
                
            // Réactions
            case 'add_reaction':
                $this->addReaction($userId, $data);
                break;
            case 'remove_reaction':
                $this->removeReaction($userId, $data);
                break;
            case 'get_reactions':
                $this->getReactions($userId, $data);
                break;
                
            // Fichiers
            case 'upload_file':
                $this->uploadFile($userId, $files, $data);
                break;
            case 'download_file':
                $this->downloadFile($userId, $data);
                break;
                
            // Appels
            case 'start_call':
                $this->startCall($userId, $data);
                break;
            case 'end_call':
                $this->endCall($userId, $data);
                break;
            case 'join_call':
                $this->joinCall($userId, $data);
                break;
                
            // Recherche
            case 'search_users':
                $this->searchUsers($userId, $data);
                break;
            // case 'search_messages':
            //     $this->searchMessages($userId, $data);
            //     break;
                
            // Paramètres
            case 'get_chat_settings':
                $this->getChatSettings($userId);
                break;
            case 'update_chat_settings':
                $this->updateChatSettings($userId, $data);
                break;
                
            // Statut
            case 'update_online_status':
                $this->updateOnlineStatus($userId, $data);
                break;
            case 'get_online_status':
                $this->getOnlineStatus($userId, $data);
                break;
                
            default:
                $this->jsonResponse(['success' => false, 'error' => 'Action non reconnue'], 400);
        }
    }
    
    // ==================== CONVERSATIONS ====================
    
    private function getConversations($userId) {
        try {
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
            $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
            
            $conversations = $this->chat->getUserConversations($userId, $limit, $offset);
            
            $this->jsonResponse([
                'success' => true,
                'conversations' => $conversations,
                'total' => count($conversations)
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function getConversationDetails($userId) {
        try {
            $conversationId = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;
            
            if (!$conversationId) {
                $this->jsonResponse(['success' => false, 'error' => 'ID de conversation manquant'], 400);
            }
            
            $details = $this->chat->getConversationDetails($conversationId, $userId);
            
            if (!$details) {
                $this->jsonResponse(['success' => false, 'error' => 'Conversation non trouvée'], 404);
            }
            
            $this->jsonResponse([
                'success' => true,
                'conversation' => $details
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function startConversation($userId, $data) {
        try {
            if (!isset($data['participant_id']) || !is_numeric($data['participant_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Participant ID manquant'], 400);
            }
            
            $initialMessage = $data['initial_message'] ?? null;
            $result = $this->chat->createPrivateConversation($userId, $data['participant_id'], $initialMessage);
            
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function createGroup($userId, $data) {
        try {
            if (!isset($data['group_name']) || empty(trim($data['group_name']))) {
                $this->jsonResponse(['success' => false, 'error' => 'Nom du groupe requis'], 400);
            }
            
            if (!isset($data['participant_ids']) || !is_array($data['participant_ids'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Participants manquants'], 400);
            }
            
            $groupName = trim($data['group_name']);
            $participantIds = $data['participant_ids'];
            $subject = $data['subject'] ?? null;
            $description = $data['description'] ?? null;
            $initialMessage = $data['initial_message'] ?? null;
            
            $result = $this->chat->createGroupConversation($userId, $groupName, $participantIds, $subject, $description);
            
            // Envoyer un message de bienvenue
            if ($result['success'] && $initialMessage) {
                $this->chat->sendMessage($result['conversation_id'], $userId, $initialMessage, 'text');
            }
            
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function markAsRead($userId, $data) {
        try {
            if (!isset($data['conversation_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Conversation ID manquant'], 400);
            }
            
            $result = $this->chat->markMessagesAsRead($data['conversation_id'], $userId);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // ==================== MESSAGES ====================
    
    private function getMessages($userId) {
        try {
            $conversationId = isset($_GET['conversation_id']) ? intval($_GET['conversation_id']) : 0;
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
            $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
            $beforeId = isset($_GET['before_id']) ? intval($_GET['before_id']) : null;
            
            if (!$conversationId) {
                $this->jsonResponse(['success' => false, 'error' => 'ID de conversation manquant'], 400);
            }
            
            $result = $this->chat->getMessages($conversationId, $userId, $limit, $offset, $beforeId);
            
            $this->jsonResponse([
                'success' => true,
                'messages' => $result['messages'],
                'has_more' => $result['has_more'],
                'total' => $result['total']
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
  private function sendMessage($userId, $data, $files) {
    try {
        // Validation de base
        if (!isset($data['conversation_id'])) {
            $this->jsonResponse(['success' => false, 'error' => 'ID conversation manquant'], 400);
        }
        
        $conversationId = intval($data['conversation_id']);
        $content = $data['content'] ?? '';
        $messageType = $data['message_type'] ?? 'text';
        
        $fileData = null;
        
        // Gestion de l'upload de fichier
        if (isset($files['file']) && $files['file']['error'] === UPLOAD_ERR_OK) {
            error_log("DEBUG ChatController - Fichier détecté, début de l'upload");
            
            // Upload du fichier
            $uploadResult = $this->chat->uploadFile($files['file'], $userId, $conversationId);
            
            error_log("DEBUG ChatController - Résultat upload: " . json_encode($uploadResult));
            
            if (!$uploadResult['success']) {
                $this->jsonResponse($uploadResult, 400);
            }
            
            // Construire les données de fichier
            $fileData = [
                'file_path' => $uploadResult['file_path'],
                'file_name' => $uploadResult['file_name'],
                'file_size' => $uploadResult['file_size'],
                'file_type' => $uploadResult['file_type'],
                'thumbnail_path' => null,
                'duration_seconds' => null
            ];
            
            error_log("DEBUG ChatController - Données fichier construites: " . json_encode($fileData));
            
            // Déterminer le type de message
            $fileType = $uploadResult['file_type'];
            if (strpos($fileType, 'image') !== false) {
                $messageType = 'image';
            } elseif (strpos($fileType, 'video') !== false) {
                $messageType = 'video';
            } elseif (strpos($fileType, 'audio') !== false) {
                $messageType = 'audio';
            } else {
                $messageType = 'file';
            }
            
            error_log("DEBUG ChatController - Type de message déterminé: $messageType");
        }
        
        error_log("DEBUG ChatController - Appel de chat->sendMessage avec:");
        error_log("conversationId: $conversationId, userId: $userId");
        error_log("content: $content, messageType: $messageType");
        error_log("fileData: " . ($fileData ? json_encode($fileData) : 'NULL'));
        // Si aucun fichier n'a été envoyé via multipart mais que le frontend a
        // d'abord uploadé le fichier séparément et envoie les métadonnées
        // dans `file_data` (JSON), utiliser ces données.
        if ($fileData === null && isset($data['file_data']) && is_array($data['file_data'])) {
            $fd = $data['file_data'];
            $fileData = [
                'file_path' => $fd['path'] ?? $fd['file_path'] ?? null,
                'file_name' => $fd['name'] ?? $fd['file_name'] ?? null,
                'file_size' => $fd['size'] ?? $fd['file_size'] ?? null,
                'file_type' => $fd['type'] ?? $fd['file_type'] ?? null,
                'thumbnail_path' => $fd['thumbnail_path'] ?? null,
                'duration_seconds' => $fd['duration_seconds'] ?? null
            ];

            // Ajuster le type de message si nécessaire
            if (isset($fileData['file_type'])) {
                $ft = $fileData['file_type'];
                if (strpos($ft, 'image') !== false) $messageType = 'image';
                elseif (strpos($ft, 'video') !== false) $messageType = 'video';
                elseif (strpos($ft, 'audio') !== false) $messageType = 'audio';
                else $messageType = 'file';
            }
        }

        error_log("DEBUG ChatController - fileData after JSON check: " . ($fileData ? json_encode($fileData) : 'NULL'));

        // Envoyer le message
        $result = $this->chat->sendMessage(
            $conversationId, 
            $userId, 
            $content, 
            $messageType, 
            $fileData
        );
        
        error_log("DEBUG ChatController - Résultat sendMessage: " . json_encode($result));
        
        $this->jsonResponse($result);
    } catch (Exception $e) {
        error_log("Erreur dans sendMessage: " . $e->getMessage());
        $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
    private function deleteMessage($userId, $data) {
        try {
            if (!isset($data['message_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Message ID manquant'], 400);
            }
            
            $result = $this->chat->deleteMessage($data['message_id'], $userId);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function editMessage($userId, $data) {
        try {
            if (!isset($data['message_id']) || !isset($data['content'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Données manquantes'], 400);
            }
            
            $result = $this->chat->editMessage($data['message_id'], $userId, $data['content']);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function checkNewMessages($userId, $data) {
        try {
            if (!isset($data['conversation_id']) || !isset($data['last_message_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Données manquantes'], 400);
            }
            
            $db = Database::getInstance()->getConnection();
            $query = "
                SELECT cm.*, u.first_name, u.last_name, u.avatar,
                       CONCAT(u.first_name, ' ', u.last_name) as sender_name,
                       u.avatar as sender_avatar
                FROM chat_messages cm
                JOIN users u ON cm.sender_id = u.id
                WHERE cm.conversation_id = ?
                AND cm.id > ?
                AND cm.deleted_at IS NULL
                ORDER BY cm.created_at ASC
            ";
            
            $stmt = $db->prepare($query);
            $stmt->bind_param("ii", $data['conversation_id'], $data['last_message_id']);
            $stmt->execute();
            
            $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'new_messages' => $messages,
                'count' => count($messages)
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // ==================== FICHIERS ====================
    
    private function uploadFile($userId, $files, $data) {
        try {
            if (!isset($files['file'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Aucun fichier fourni'], 400);
            }
            
            $conversationId = $data['conversation_id'] ?? null;
            $result = $this->chat->uploadFile($files['file'], $userId, $conversationId);
            
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function downloadFile($userId, $data) {
        try {
            if (!isset($data['file_path'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Chemin du fichier manquant'], 400);
            }
            
            $filePath = __DIR__ . '/uploads/' . basename($data['file_path']);
            if (!file_exists($filePath)) {
                $this->jsonResponse(['success' => false, 'error' => 'Fichier non trouvé'], 404);
            }
            
            // Vérifier si l'utilisateur a accès à ce fichier
            $db = Database::getInstance()->getConnection();
            $query = "
                SELECT 1 FROM chat_messages cm
                JOIN conversation_participants cp ON cm.conversation_id = cp.conversation_id
                WHERE cm.file_path = ? AND cp.user_id = ?
            ";
            $stmt = $db->prepare($query);
            $stmt->bind_param("si", $data['file_path'], $userId);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows === 0) {
                $this->jsonResponse(['success' => false, 'error' => 'Accès refusé'], 403);
            }
            
            // Envoyer le fichier
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // ==================== RECHERCHE ====================
    
    private function searchUsers($userId, $data) {
        try {
            $searchTerm = $data['search'] ?? '';
            $limit = isset($data['limit']) ? intval($data['limit']) : 20;
            
            $db = Database::getInstance()->getConnection();
            
            $query = "
                SELECT 
                    u.id, 
                    u.first_name, 
                    u.last_name, 
                    u.avatar, 
                    u.role, 
                    u.university, 
                    u.field_of_study,
                    uos.status as online_status
                FROM users u
                LEFT JOIN user_online_status uos ON u.id = uos.user_id
                WHERE u.id != ?
                AND u.is_active = 1
                AND (
                    u.first_name LIKE ?
                    OR u.last_name LIKE ?
                    OR u.email LIKE ?
                    OR u.university LIKE ?
                )
                ORDER BY 
                    CASE 
                        WHEN u.first_name LIKE ? THEN 1
                        WHEN u.last_name LIKE ? THEN 2
                        WHEN u.email LIKE ? THEN 3
                        ELSE 4
                    END,
                    u.first_name
                LIMIT ?
            ";
            
            $searchPattern = "%$searchTerm%";
            $stmt = $db->prepare($query);
            
            $stmt->bind_param("isssssssi", 
                $userId, 
                $searchPattern, 
                $searchPattern, 
                $searchPattern, 
                $searchPattern,
                $searchPattern, 
                $searchPattern, 
                $searchPattern,
                $limit
            );
            
            $stmt->execute();
            
            $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'users' => $users,
                'count' => count($users)
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function searchConversations($userId, $data) {
        try {
            $searchTerm = $data['search'] ?? '';
            
            $db = Database::getInstance()->getConnection();
            $query = "
                SELECT DISTINCT c.*
                FROM conversations c
                JOIN conversation_participants cp ON c.id = cp.conversation_id
                WHERE cp.user_id = ?
                AND c.is_active = 1
                AND (
                    c.name LIKE ?
                    OR c.subject LIKE ?
                    OR EXISTS (
                        SELECT 1 FROM chat_messages cm
                        WHERE cm.conversation_id = c.id
                        AND cm.content LIKE ?
                        AND cm.deleted_at IS NULL
                    )
                )
                ORDER BY c.last_message_at DESC
            ";
            
            $searchPattern = "%$searchTerm%";
            $stmt = $db->prepare($query);
            $stmt->bind_param("isss", $userId, $searchPattern, $searchPattern, $searchPattern);
            $stmt->execute();
            
            $conversations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'conversations' => $conversations,
                'count' => count($conversations)
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    // ==================== AUTRES MÉTHODES ====================
    
    private function addReaction($userId, $data) {
        try {
            if (!isset($data['message_id']) || !isset($data['reaction'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Données manquantes'], 400);
            }
            
            $result = $this->chat->addReaction($data['message_id'], $userId, $data['reaction']);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function removeReaction($userId, $data) {
        try {
            if (!isset($data['message_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Message ID manquant'], 400);
            }
            
            $result = $this->chat->removeReaction($data['message_id'], $userId);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function getReactions($userId, $data) {
        try {
            if (!isset($data['message_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Message ID manquant'], 400);
            }
            
            $reactions = $this->chat->getMessageReactions($data['message_id']);
            
            $this->jsonResponse([
                'success' => true,
                'reactions' => $reactions
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function startCall($userId, $data) {
        try {
            if (!isset($data['conversation_id']) || !isset($data['call_type'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Données manquantes'], 400);
            }
            
            $result = $this->chat->startCall($data['conversation_id'], $userId, $data['call_type']);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function endCall($userId, $data) {
        try {
            if (!isset($data['call_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Call ID manquant'], 400);
            }
            
            $result = $this->chat->endCall($data['call_id'], $userId);
            $this->jsonResponse($result);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function joinCall($userId, $data) {
        try {
            if (!isset($data['call_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Call ID manquant'], 400);
            }
            
            $db = Database::getInstance()->getConnection();
            $query = "SELECT id FROM chat_calls WHERE call_id = ?";
            $stmt = $db->prepare($query);
            $stmt->bind_param("s", $data['call_id']);
            $stmt->execute();
            $call = $stmt->get_result()->fetch_assoc();
            
            if (!$call) {
                $this->jsonResponse(['success' => false, 'error' => 'Appel non trouvé'], 404);
            }
            
            $insertQuery = "
                INSERT INTO chat_call_participants (call_id, user_id, joined_at)
                VALUES (?, ?, NOW())
                ON DUPLICATE KEY UPDATE joined_at = NOW()
            ";
            
            $insertStmt = $db->prepare($insertQuery);
            $insertStmt->bind_param("ii", $call['id'], $userId);
            $insertStmt->execute();
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Participant ajouté à l\'appel'
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function leaveConversation($userId, $data) {
        try {
            if (!isset($data['conversation_id'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Conversation ID manquant'], 400);
            }
            
            $db = Database::getInstance()->getConnection();
            
            $conversationQuery = "SELECT type FROM conversations WHERE id = ?";
            $conversationStmt = $db->prepare($conversationQuery);
            $conversationStmt->bind_param("i", $data['conversation_id']);
            $conversationStmt->execute();
            $conversation = $conversationStmt->get_result()->fetch_assoc();
            
            if ($conversation['type'] === 'private') {
                $this->jsonResponse(['success' => false, 'error' => 'Impossible de quitter une conversation privée'], 400);
            }
            
            $deleteQuery = "DELETE FROM conversation_participants WHERE conversation_id = ? AND user_id = ?";
            $deleteStmt = $db->prepare($deleteQuery);
            $deleteStmt->bind_param("ii", $data['conversation_id'], $userId);
            $deleteStmt->execute();
            
            // Message système
            $userName = $this->getUserName($userId);
            $systemMessage = "$userName a quitté le groupe";
            $this->sendSystemMessage($data['conversation_id'], $systemMessage);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Conversation quittée avec succès'
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function sendSystemMessage($conversationId, $content) {
        try {
            $db = Database::getInstance()->getConnection();
            $query = "
                INSERT INTO chat_messages (conversation_id, sender_id, content, message_type)
                VALUES (?, 0, ?, 'system')
            ";
            
            $stmt = $db->prepare($query);
            $stmt->bind_param("is", $conversationId, $content);
            $stmt->execute();
        } catch (Exception $e) {
            // Ignorer l'erreur
        }
    }
    
    private function getUserName($userId) {
        try {
            $db = Database::getInstance()->getConnection();
            $query = "SELECT CONCAT(first_name, ' ', last_name) as name FROM users WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            
            return $result['name'] ?? 'Utilisateur';
        } catch (Exception $e) {
            return 'Utilisateur';
        }
    }
    
    private function getChatSettings($userId) {
        try {
            $db = Database::getInstance()->getConnection();
            $query = "SELECT * FROM chat_settings WHERE user_id = ?";
            $stmt = $db->prepare($query);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            
            $settings = $stmt->get_result()->fetch_assoc();
            
            if (!$settings) {
                $settings = $this->createDefaultSettings($userId);
            }
            
            $this->jsonResponse([
                'success' => true,
                'settings' => $settings
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function updateChatSettings($userId, $data) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $checkQuery = "SELECT id FROM chat_settings WHERE user_id = ?";
            $checkStmt = $db->prepare($checkQuery);
            $checkStmt->bind_param("i", $userId);
            $checkStmt->execute();
            
            if ($checkStmt->get_result()->num_rows === 0) {
                $this->createDefaultSettings($userId);
            }
            
            $updateFields = [];
            $updateValues = [];
            $types = '';
            
            $allowedFields = [
                'show_read_receipts', 'show_typing_indicator', 'message_preview',
                'notification_sounds', 'theme', 'font_size', 'language',
                'auto_download_media', 'media_quality'
            ];
            
            foreach ($data as $key => $value) {
                if (in_array($key, $allowedFields)) {
                    $updateFields[] = "$key = ?";
                    $updateValues[] = $value;
                    $types .= $this->getBindType($value);
                }
            }
            
            if (empty($updateFields)) {
                $this->jsonResponse(['success' => false, 'error' => 'Aucun champ valide à mettre à jour'], 400);
            }
            
            $updateValues[] = $userId;
            $types .= 'i';
            
            $query = "UPDATE chat_settings SET " . implode(', ', $updateFields) . " WHERE user_id = ?";
            $stmt = $db->prepare($query);
            $stmt->bind_param($types, ...$updateValues);
            $stmt->execute();
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Paramètres mis à jour avec succès'
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function createDefaultSettings($userId) {
        $db = Database::getInstance()->getConnection();
        $query = "INSERT INTO chat_settings (user_id) VALUES (?)";
        
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        $query = "SELECT * FROM chat_settings WHERE user_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_assoc();
    }
    
    private function updateOnlineStatus($userId, $data) {
        try {
            if (!isset($data['status'])) {
                $this->jsonResponse(['success' => false, 'error' => 'Statut manquant'], 400);
            }
            
            $db = Database::getInstance()->getConnection();
            
            $checkQuery = "SELECT id FROM user_online_status WHERE user_id = ?";
            $checkStmt = $db->prepare($checkQuery);
            $checkStmt->bind_param("i", $userId);
            $checkStmt->execute();
            
            if ($checkStmt->get_result()->num_rows === 0) {
                $insertQuery = "INSERT INTO user_online_status (user_id, status, last_seen_at) VALUES (?, ?, NOW())";
                $insertStmt = $db->prepare($insertQuery);
                $insertStmt->bind_param("is", $userId, $data['status']);
                $insertStmt->execute();
            } else {
                $updateQuery = "UPDATE user_online_status SET status = ?, last_seen_at = NOW() WHERE user_id = ?";
                $updateStmt = $db->prepare($updateQuery);
                $updateStmt->bind_param("si", $data['status'], $userId);
                $updateStmt->execute();
            }
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Statut mis à jour'
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function getOnlineStatus($userId, $data) {
        try {
            $targetUserId = $data['user_id'] ?? $userId;
            
            $db = Database::getInstance()->getConnection();
            $query = "SELECT status, last_seen_at FROM user_online_status WHERE user_id = ?";
            
            $stmt = $db->prepare($query);
            $stmt->bind_param("i", $targetUserId);
            $stmt->execute();
            
            $status = $stmt->get_result()->fetch_assoc();
            
            if (!$status) {
                $status = [
                    'status' => 'offline',
                    'last_seen_at' => date('Y-m-d H:i:s')
                ];
            }
            
            $this->jsonResponse([
                'success' => true,
                'status' => $status
            ]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    private function getBindType($value) {
        if (is_int($value)) return 'i';
        if (is_double($value)) return 'd';
        return 's';
    }
    
    private function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}
?>