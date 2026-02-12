<?php
// model/chat/Chat.php
require_once __DIR__ . '/../../config/config.php';

class Chat {
    private $db;
    private $uploadDir;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function setUploadDir($dir) {
        $this->uploadDir = $dir;
    }

    // ==================== CONVERSATIONS ====================
    
    public function getUserConversations($userId, $limit = 50, $offset = 0) {
        $query = "
            SELECT 
                c.*,
                cp.role as user_role,
                cp.last_read_at,
                cp.is_pinned,
                cp.is_muted,
                (
                    SELECT COUNT(*) 
                    FROM chat_messages cm 
                    WHERE cm.conversation_id = c.id 
                    AND cm.created_at > COALESCE(cp.last_read_at, '1970-01-01')
                    AND cm.sender_id != ?
                    AND cm.deleted_at IS NULL
                ) as unread_count,
                (
                    SELECT cm.content 
                    FROM chat_messages cm 
                    WHERE cm.conversation_id = c.id 
                    AND cm.deleted_at IS NULL 
                    ORDER BY cm.created_at DESC 
                    LIMIT 1
                ) as last_message,
                (
                    SELECT cm.message_type 
                    FROM chat_messages cm 
                    WHERE cm.conversation_id = c.id 
                    AND cm.deleted_at IS NULL 
                    ORDER BY cm.created_at DESC 
                    LIMIT 1
                ) as last_message_type,
                (
                    SELECT cm.created_at 
                    FROM chat_messages cm 
                    WHERE cm.conversation_id = c.id 
                    AND cm.deleted_at IS NULL 
                    ORDER BY cm.created_at DESC 
                    LIMIT 1
                ) as last_message_time,
                (
                    SELECT u.first_name 
                    FROM chat_messages cm 
                    JOIN users u ON cm.sender_id = u.id 
                    WHERE cm.conversation_id = c.id 
                    AND cm.deleted_at IS NULL 
                    ORDER BY cm.created_at DESC 
                    LIMIT 1
                ) as last_message_sender,
                GROUP_CONCAT(
                    DISTINCT CONCAT(u2.id, ':', u2.first_name, ' ', u2.last_name, ':', u2.avatar)
                ) as participants_info
            FROM conversations c
            JOIN conversation_participants cp ON c.id = cp.conversation_id
            LEFT JOIN conversation_participants cp2 ON c.id = cp2.conversation_id
            LEFT JOIN users u2 ON cp2.user_id = u2.id AND u2.id != ?
            WHERE cp.user_id = ?
            AND c.is_active = TRUE
            GROUP BY c.id, cp.role, cp.last_read_at, cp.is_pinned, cp.is_muted
            ORDER BY 
                cp.is_pinned DESC,
                COALESCE(c.last_message_at, c.created_at) DESC
            LIMIT ? OFFSET ?
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("iiiii", $userId, $userId, $userId, $limit, $offset);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $conversations = $result->fetch_all(MYSQLI_ASSOC);
        
        // Formater les données
        foreach ($conversations as &$conversation) {
            if ($conversation['type'] === 'private') {
                $participants = explode(',', $conversation['participants_info'] ?? '');
                foreach ($participants as $participant) {
                    if (!empty($participant)) {
                        $parts = explode(':', $participant, 3);
                        if(count($parts) === 3) {
                            $conversation['other_user'] = [
                                'id' => $parts[0],
                                'name' => $parts[1],
                                'avatar' => $parts[2]
                            ];
                        }
                        break;
                    }
                }
            }
            
            // Nom par défaut
            if (empty($conversation['name'])) {
                if ($conversation['type'] === 'private' && isset($conversation['other_user'])) {
                    $conversation['name'] = $conversation['other_user']['name'];
                } else {
                    $conversation['name'] = 'Groupe';
                }
            }
            
            // Format date
            $conversation['last_activity'] = $this->formatLastActivity(
                $conversation['last_message_time'] ?? $conversation['created_at']
            );
        }
        
        return $conversations;
    }

    public function getConversationDetails($conversationId, $userId) {
        // Vérifier accès
        $access = $this->db->prepare("SELECT 1 FROM conversation_participants WHERE conversation_id = ? AND user_id = ?");
        $access->bind_param("ii", $conversationId, $userId);
        $access->execute();
        if ($access->get_result()->num_rows === 0) return null;

        // Récupérer infos
        $query = "SELECT c.* FROM conversations c WHERE c.id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $conversationId);
        $stmt->execute();
        $conversation = $stmt->get_result()->fetch_assoc();
        
        if(!$conversation) return null;

        // Récupérer participants
        $queryPart = "
            SELECT u.id, u.first_name, u.last_name, u.avatar, u.role, 
                   cp.role as conversation_role, cp.joined_at,
                   uos.status as online_status, uos.last_seen_at
            FROM conversation_participants cp
            JOIN users u ON cp.user_id = u.id
            LEFT JOIN user_online_status uos ON u.id = uos.user_id
            WHERE cp.conversation_id = ?
        ";
        $stmtPart = $this->db->prepare($queryPart);
        $stmtPart->bind_param("i", $conversationId);
        $stmtPart->execute();
        $conversation['participants'] = $stmtPart->get_result()->fetch_all(MYSQLI_ASSOC);
        
        // Compter les messages
        $countQuery = "SELECT COUNT(*) as message_count FROM chat_messages WHERE conversation_id = ? AND deleted_at IS NULL";
        $countStmt = $this->db->prepare($countQuery);
        $countStmt->bind_param("i", $conversationId);
        $countStmt->execute();
        $countResult = $countStmt->get_result()->fetch_assoc();
        $conversation['message_count'] = $countResult['message_count'];
        $conversation['participant_count'] = count($conversation['participants']);

        return $conversation;
    }

    // rechercher un

    public function createPrivateConversation($user1Id, $user2Id, $initialMessage = null) {
        $this->db->begin_transaction();
        try {
            // Vérifier existence
            $check = $this->db->prepare("
                SELECT c.id FROM conversations c
                JOIN conversation_participants cp1 ON c.id = cp1.conversation_id
                JOIN conversation_participants cp2 ON c.id = cp2.conversation_id
                WHERE c.type = 'private' AND cp1.user_id = ? AND cp2.user_id = ?
            ");
            $check->bind_param("ii", $user1Id, $user2Id);
            $check->execute();
            $existing = $check->get_result()->fetch_assoc();

            if($existing) {
                $this->db->commit();
                return ['success' => true, 'conversation_id' => $existing['id'], 'already_exists' => true];
            }

            // Créer
            $this->db->query("INSERT INTO conversations (type) VALUES ('private')");
            $convId = $this->db->insert_id;

            // Participants
            $ins = $this->db->prepare("INSERT INTO conversation_participants (conversation_id, user_id, role) VALUES (?, ?, ?)");
            $role = 'creator'; $ins->bind_param("iis", $convId, $user1Id, $role); $ins->execute();
            $role = 'member'; $ins->bind_param("iis", $convId, $user2Id, $role); $ins->execute();

            // Message initial
            if($initialMessage) {
                $this->sendMessage($convId, $user1Id, $initialMessage, 'text');
            }

            $this->db->commit();
            return ['success' => true, 'conversation_id' => $convId, 'already_exists' => false];
        } catch (Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function createGroupConversation($creatorId, $name, $participants, $subject=null, $desc=null) {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO conversations (name, type, subject, description, created_by) VALUES (?, 'group', ?, ?, ?)");
            $stmt->bind_param("sssi", $name, $subject, $desc, $creatorId);
            $stmt->execute();
            $convId = $this->db->insert_id;

            $ins = $this->db->prepare("INSERT INTO conversation_participants (conversation_id, user_id, role) VALUES (?, ?, ?)");
            // Creator
            $role = 'creator'; $ins->bind_param("iis", $convId, $creatorId, $role); $ins->execute();
            // Members
            $role = 'member';
            foreach($participants as $uid) {
                if($uid != $creatorId) {
                    $ins->bind_param("iis", $convId, $uid, $role);
                    $ins->execute();
                }
            }
            $this->db->commit();
            return ['success' => true, 'conversation_id' => $convId];
        } catch (Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ==================== MESSAGES ====================

    public function getMessages($conversationId, $userId, $limit = 50, $offset = 0, $beforeId = null) {
        // 1. VÉRIFICATION DE SÉCURITÉ
        $accessQuery = "SELECT 1 FROM conversation_participants WHERE conversation_id = ? AND user_id = ?";
        $accessStmt = $this->db->prepare($accessQuery);
        $accessStmt->bind_param("ii", $conversationId, $userId);
        $accessStmt->execute();
        
        if ($accessStmt->get_result()->num_rows === 0) {
            return ['messages' => [], 'total' => 0, 'has_more' => false];
        }

        // 2. CONSTRUCTION DE LA REQUÊTE
        $sql = "
            SELECT 
                cm.*, 
                u.first_name, 
                u.last_name, 
                u.avatar,
                u.first_name as sender_name,
                u.avatar as sender_avatar,
                u.role as user_role,
                rm.content as reply_content, 
                rm.message_type as reply_type,
                ru.first_name as reply_sender_name,
                cp.last_read_at as participant_last_read
            FROM chat_messages cm
            JOIN users u ON cm.sender_id = u.id
            LEFT JOIN chat_messages rm ON cm.reply_to_id = rm.id
            LEFT JOIN users ru ON rm.sender_id = ru.id
            LEFT JOIN conversation_participants cp ON cm.conversation_id = cp.conversation_id AND cp.user_id = ?
            WHERE cm.conversation_id = ? 
            AND cm.deleted_at IS NULL
        ";

        $params = [];
        // For the cp.last_read_at join we need the user id first
        $params[] = $userId;
        $params[] = $conversationId;
        $types = "ii";

        if ($beforeId) {
            $sql .= " AND cm.id < ?";
            $params[] = $beforeId;
            $types .= "i";
        }

        $sql .= " ORDER BY cm.created_at DESC LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";

        // 3. EXÉCUTION DE LA REQUÊTE
        $stmt = $this->db->prepare($sql);
        // Use safe binder to avoid mismatches between types string and parameters
        if (!$this->bindParamsSafe($stmt, $types, $params)) {
            error_log('Failed to bind params in getMessages: types=' . $types . ' params=' . json_encode($params));
            return ['messages' => [], 'total' => 0, 'has_more' => false];
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $messages = $result->fetch_all(MYSQLI_ASSOC);

        // 4. RÉCUPÉRATION DU NOMBRE TOTAL
        $countSql = "SELECT COUNT(*) as total FROM chat_messages WHERE conversation_id = ? AND deleted_at IS NULL";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->bind_param("i", $conversationId);
        $countStmt->execute();
        $total = $countStmt->get_result()->fetch_assoc()['total'];

        // 5. FORMATAGE DES DONNÉES
        foreach ($messages as &$msg) {
            // Formater l'heure
            $msg['time'] = date('H:i', strtotime($msg['created_at']));
            $msg['date'] = date('d/m/Y', strtotime($msg['created_at']));
            
            // Normaliser le chemin du fichier (garder juste le basename)
            if (!empty($msg['file_path'])) {
                $msg['file_path'] = basename($msg['file_path']);
                $msg['file_url'] = $msg['file_path'];
                $msg['file_size_formatted'] = $this->formatFileSize($msg['file_size']);
            }

            // Déterminer si le message est lu pour l'utilisateur courant
            $msg['is_read'] = 0;
            if (!empty($msg['participant_last_read'])) {
                $lastRead = strtotime($msg['participant_last_read']);
                $created = strtotime($msg['created_at']);
                if ($created <= $lastRead) {
                    $msg['is_read'] = 1;
                }
            }

            // Récupérer les réactions
            $msg['reactions'] = $this->getMessageReactions($msg['id']);
        }

        // 6. RETOUR
        return [
            'messages' => array_reverse($messages),
            'total' => $total,
            'has_more' => ($offset + count($messages)) < $total
        ];
    }

    private function formatFileSize($bytes) {
        if (!$bytes || $bytes == 0) return '0 Bytes';
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    // Safe wrapper for bind_param to ensure types length matches number of params
    private function bindParamsSafe($stmt, $types, $params) {
        if (!is_string($types)) {
            error_log('bindParamsSafe: types is not a string');
            return false;
        }
        $expected = strlen($types);
        $actual = is_array($params) ? count($params) : 0;
        if ($expected !== $actual) {
            error_log("bindParamsSafe mismatch: types='$types' (len=$expected) vs params_count=$actual");
            error_log('bindParamsSafe types: ' . $types . ' params: ' . json_encode($params));
            return false;
        }

        // mysqli requires references when using call_user_func_array; build refs
        $refs = [];
        foreach ($params as $key => $value) {
            $refs[$key] = &$params[$key];
        }

        array_unshift($refs, $types);
        return call_user_func_array([$stmt, 'bind_param'], $refs);
    }

  public function sendMessage($conversationId, $senderId, $content, $messageType = 'text', $fileData = null) {
    // Initialiser toutes les variables de fichier avec des valeurs par défaut
    $filePath = null;
    $fileName = null;
    $fileSize = null;
    $fileType = null;
    $thumbnail = null;
    $duration = null;

    // Extraire les données du fichier si elles existent
    if ($fileData && is_array($fileData)) {
        $filePath = $fileData['file_path'] ?? $fileData['path'] ?? null;
        $fileName = $fileData['file_name'] ?? $fileData['name'] ?? null;
        $fileSize = $fileData['file_size'] ?? $fileData['size'] ?? null;
        $fileType = $fileData['file_type'] ?? $fileData['type'] ?? null;
        $thumbnail = $fileData['thumbnail_path'] ?? null;
        $duration = $fileData['duration_seconds'] ?? null;
    }

    // DEBUG: Log des données reçues
    error_log("DEBUG sendMessage - Données reçues:");
    error_log("conversationId: $conversationId");
    error_log("senderId: $senderId");
    error_log("content: " . substr($content, 0, 50));
    error_log("messageType: $messageType");
    error_log("filePath: " . ($filePath ? $filePath : 'NULL'));
    error_log("fileName: " . ($fileName ? $fileName : 'NULL'));
    error_log("fileSize: " . ($fileSize ? $fileSize : 'NULL'));
    error_log("fileType: " . ($fileType ? $fileType : 'NULL'));

    // Construire la requête SQL dynamiquement
    if ($filePath) {
        // Message avec fichier
        $query = "INSERT INTO chat_messages 
                  (conversation_id, sender_id, message_type, content, 
                   file_path, file_name, file_size, file_type, 
                   thumbnail_path, duration_seconds, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($query);
        
        if (!$stmt) {
            error_log("Erreur SQL Prepare: " . $this->db->error);
            return ['success' => false, 'error' => 'Erreur SQL Prepare: ' . $this->db->error];
        }
        
        // Convertir fileSize en int si ce n'est pas null
        if ($fileSize !== null) {
            $fileSize = (int)$fileSize;
        }
        
        if ($duration !== null) {
            $duration = (int)$duration;
        }
        
        // Types: i=int, s=string, d=double
        // 2 ints + 8 strings + 1 int = "iisssssssi"
        $bindSuccess = $stmt->bind_param(
            "iisssssssi", 
            $conversationId, 
            $senderId, 
            $messageType, 
            $content, 
            $filePath, 
            $fileName, 
            $fileSize, 
            $fileType, 
            $thumbnail, 
            $duration
        );
    } else {
        // Message texte sans fichier
        $query = "INSERT INTO chat_messages 
                  (conversation_id, sender_id, message_type, content, created_at) 
                  VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($query);
        
        if (!$stmt) {
            error_log("Erreur SQL Prepare: " . $this->db->error);
            return ['success' => false, 'error' => 'Erreur SQL Prepare: ' . $this->db->error];
        }
        
        $bindSuccess = $stmt->bind_param(
            "iiss", 
            $conversationId, 
            $senderId, 
            $messageType, 
            $content
        );
    }

    if (!$bindSuccess) {
        error_log("Erreur Binding: " . $stmt->error);
        return ['success' => false, 'error' => 'Erreur Binding: ' . $stmt->error];
    }
    
    if($stmt->execute()) {
        $id = $this->db->insert_id;
        
        // Mise à jour de la conversation
        $updateConv = $this->db->prepare("UPDATE conversations SET last_message_at = NOW() WHERE id = ?");
        if ($updateConv) {
            $updateConv->bind_param("i", $conversationId);
            $updateConv->execute();
        }

        // 🚀 AJOUT NOTIFICATION
        // 1. Trouver l'ID du destinataire
        $sql = "SELECT user_id FROM conversation_participants WHERE conversation_id = ? AND user_id != ?";
        $stmtRec = $this->db->prepare($sql);
        $stmtRec->bind_param("ii", $conversationId, $senderId);
        $stmtRec->execute();
        $res = $stmtRec->get_result();
        
        require_once __DIR__ . '/../NotificationSender.php';
        $sender = new NotificationSender();
        
        while($row = $res->fetch_assoc()) {
            $sender->sendToUser(
                $row['user_id'],
                "Nouveau message : " . substr($content, 0, 30) . "...",
                "StudyBuddy Chat 💬",
                "https://studybuddy.com/view/messages.php?conversation=" . $conversationId
            );
        }
    
        // Récupérer le message inséré
        $message = $this->getMessageById($id);
        
        // DEBUG: Log de réussite
        error_log("DEBUG sendMessage - Message inséré avec ID: $id");
        
        return ['success' => true, 'message_id' => $id, 'message' => $message];
    }
    
    error_log("Erreur Execute: " . $stmt->error);
    return ['success' => false, 'error' => 'Erreur Execute: ' . $stmt->error];
}

    public function getMessageById($id) {
        $sql = "SELECT cm.*, u.first_name, u.last_name, u.avatar, 
                       CONCAT(u.first_name, ' ', u.last_name) as sender_name,
                       u.avatar as sender_avatar
                FROM chat_messages cm 
                JOIN users u ON cm.sender_id = u.id 
                WHERE cm.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function deleteMessage($messageId, $userId) {
        $stmt = $this->db->prepare("UPDATE chat_messages SET deleted_at = NOW() WHERE id = ? AND sender_id = ?");
        $stmt->bind_param("ii", $messageId, $userId);
        $stmt->execute();
        return ['success' => $stmt->affected_rows > 0];
    }

    public function editMessage($messageId, $userId, $content) {
        $stmt = $this->db->prepare("UPDATE chat_messages SET content = ?, is_edited = 1, updated_at = NOW() WHERE id = ? AND sender_id = ?");
        $stmt->bind_param("sii", $content, $messageId, $userId);
        $stmt->execute();
        return ['success' => $stmt->affected_rows > 0];
    }

    // ==================== FICHIERS ====================

  public function uploadFile($file, $userId, $convId = null) {
    if (!$this->uploadDir) {
        return ['success' => false, 'error' => 'Dossier upload non configuré'];
    }
    
    // 1. Vérifier si le dossier existe
    if (!file_exists($this->uploadDir)) {
        mkdir($this->uploadDir, 0777, true);
    }
    
    // 2. Vérifier les erreurs d'upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la limite autorisée par le serveur',
            UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la limite autorisée par le formulaire',
            UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été que partiellement uploadé',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été uploadé',
            UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
            UPLOAD_ERR_CANT_WRITE => 'Échec de l\'écriture du fichier sur le disque',
            UPLOAD_ERR_EXTENSION => 'Une extension PHP a arrêté l\'upload du fichier'
        ];
        
        $errorMsg = $errorMessages[$file['error']] ?? 'Erreur d\'upload inconnue';
        return ['success' => false, 'error' => $errorMsg];
    }
    
    // 3. Vérifier la taille (max 50MB)
  
    if ($file['size'] > 50 * 1024 * 1024) {
        error_log('Taille du fichier : ' . $file['size']); // Ajoute la taille dans les logs
        return ['success' => false, 'error' => 'Le fichier est trop volumineux (max 50MB)'];
    }
    
    // 4. Sécuriser le nom du fichier
    $originalName = basename($file['name']);
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    
    // Générer un nom unique
    $fileName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $target = $this->uploadDir . $fileName;
    
    // 5. Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $target)) {
        // 6. Retourner les données formatées pour la base de données
        return [
            'success'   => true,
            'file_path' => $fileName,      // Nom unique pour le stockage
            'path'      => $fileName,      // Alias pour compatibilité
            'file_name' => $originalName,  // Nom d'origine pour l'affichage
            'name'      => $originalName,  // Alias pour compatibilité
            'file_size' => $file['size'],
            'size'      => $file['size'],  // Alias pour compatibilité
            'file_type' => $file['type'],
            'type'      => $file['type']   // Alias pour compatibilité
        ];
    }
    
    return ['success' => false, 'error' => 'Échec du déplacement du fichier'];
}

    public function startCall($conversationId, $callerId, $type) {
        $callId = uniqid('call_');
        $roomName = 'room_' . $conversationId . '_' . time();
        $sql = "INSERT INTO chat_calls (conversation_id, caller_id, call_type, room_name, call_id, status) VALUES (?, ?, ?, ?, ?, 'calling')";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iisss", $conversationId, $callerId, $type, $roomName, $callId);
        $stmt->execute();
        
        $msg = "Appel " . ($type=='video'?'vidéo':'audio') . " démarré";
        $this->sendMessage($conversationId, $callerId, $msg, 'call');
        
        return ['success' => true, 'call_id' => $callId, 'room_name' => $roomName];
    }

    public function endCall($callId, $userId) {
        $stmt = $this->db->prepare("UPDATE chat_calls SET status = 'completed', ended_at = NOW() WHERE call_id = ?");
        $stmt->bind_param("s", $callId);
        $stmt->execute();
        return ['success' => true];
    }

    // ==================== RÉACTIONS ====================

    public function addReaction($messageId, $userId, $reaction) {
        $sql = "INSERT INTO message_reactions (message_id, user_id, reaction) VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE reaction = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iiss", $messageId, $userId, $reaction, $reaction);
        $stmt->execute();
        return ['success' => true];
    }

    public function removeReaction($messageId, $userId) {
        $sql = "DELETE FROM message_reactions WHERE message_id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $messageId, $userId);
        $stmt->execute();
        return ['success' => true];
    }

    public function getMessageReactions($messageId) {
        $sql = "SELECT reaction, COUNT(*) as count FROM message_reactions WHERE message_id = ? GROUP BY reaction";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $messageId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        $out = [];
        foreach($res as $r) $out[$r['reaction']] = $r['count'];
        return $out;
    }

    // ==================== HELPERS ====================

    private function formatLastActivity($timestamp) {
        if(!$timestamp) return '';
        $time = strtotime($timestamp);
        $diff = time() - $time;
        if($diff < 60) return "À l'instant";
        if($diff < 3600) return floor($diff/60)." min";
        if($diff < 86400) return floor($diff/3600)." h";
        return date('d/m/Y', $time);
    }

    // Nouvelle méthode pour marquer les messages comme lus
    public function markMessagesAsRead($conversationId, $userId) {
        // Utiliser un upsert pour créer la ligne si elle n'existe pas
        $query = "INSERT INTO conversation_participants (conversation_id, user_id, last_read_at)
                  VALUES (?, ?, NOW())
                  ON DUPLICATE KEY UPDATE last_read_at = NOW()";
        $stmt = $this->db->prepare($query);
        if (!$stmt) {
            error_log('markMessagesAsRead prepare error: ' . $this->db->error);
            return ['success' => false, 'error' => $this->db->error];
        }
        $stmt->bind_param("ii", $conversationId, $userId);
        $stmt->execute();
        if ($stmt->error) {
            error_log('markMessagesAsRead execute error: ' . $stmt->error);
            return ['success' => false, 'error' => $stmt->error];
        }
        return ['success' => true];
    }
}
?>