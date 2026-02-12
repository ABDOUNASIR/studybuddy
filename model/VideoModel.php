<?php
class VideoModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // --- CŒUR DU SYSTÈME : GESTION D'ACCÈS ---

    public function accessSession($bookingId, $userId) {
        // 1. Vérifier la réservation
        $sql = "SELECT b.id, b.mentor_id, b.student_id, b.status,
                       m.first_name as mentor_first, m.last_name as mentor_last,
                       s.first_name as student_first, s.last_name as student_last,
                       sub.name as subject_name
                FROM bookings b
                JOIN users m ON b.mentor_id = m.id
                JOIN users s ON b.student_id = s.id
                JOIN subjects sub ON b.subject_id = sub.id
                WHERE b.id = :bid";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':bid' => $bookingId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) return ['error' => "Réservation introuvable."];
        
        // Sécurité : Participant uniquement
        if ($booking['mentor_id'] != $userId && $booking['student_id'] != $userId) {
            return ['error' => "Accès interdit."];
        }

        // 2. Gestion de la salle (video_rooms)
        $stmtRoom = $this->db->prepare("SELECT * FROM video_rooms WHERE booking_id = ?");
        $stmtRoom->execute([$bookingId]);
        $room = $stmtRoom->fetch(PDO::FETCH_ASSOC);

        if (!$room) {
            // CRÉATION DE LA SALLE
            // On force le statut 'active' immédiatement pour éviter l'attente
            $roomId = 'SB_' . $bookingId . '_' . bin2hex(random_bytes(6)); // ID Unique
            $roomName = $booking['subject_name'] . ' - ' . $booking['id'];
            
            $sqlInsert = "INSERT INTO video_rooms (booking_id, room_id, room_name, created_by, status, start_time) 
                          VALUES (?, ?, ?, ?, 'active', NOW())";
            $this->db->prepare($sqlInsert)->execute([$bookingId, $roomId, $roomName, $booking['mentor_id']]);
            
            // Init tableau blanc
            $this->db->prepare("INSERT INTO whiteboard_sessions (room_id, session_data, created_by) VALUES (?, '{}', ?)")
                     ->execute([$roomId, $booking['mentor_id']]);
        } else {
            $roomId = $room['room_id'];
            // Si la salle existe mais était en attente, on l'active
            if ($room['status'] === 'waiting') {
                $this->db->prepare("UPDATE video_rooms SET status = 'active', start_time = NOW() WHERE room_id = ?")->execute([$roomId]);
            }
        }

        // 3. Enregistrer / mettre à jour le participant (video_participants)
        $role = ($booking['mentor_id'] == $userId) ? 'host' : 'participant';
        $participantId = $userId . '_' . time();

        $sqlPart = "
            INSERT INTO video_participants 
                (room_id, user_id, participant_id, role, joined_at, left_at) 
            VALUES 
                (?, ?, ?, ?, NOW(), NULL)
            ON DUPLICATE KEY UPDATE
                participant_id = VALUES(participant_id),
                role = VALUES(role),
                joined_at = NOW(),
                left_at = NULL
        ";

        $stmtPart = $this->db->prepare($sqlPart);
        $stmtPart->execute([$roomId, $userId, $participantId, $role]);

        // 4. Retourner les infos
        $displayName = ($userId == $booking['mentor_id']) 
            ? $booking['mentor_first'] . ' (Mentor)' 
            : $booking['student_first'];

        return [
            'success' => true,
            'room_id' => $roomId,           // Pour la BDD
            'jitsi_room' => $roomId,        // Pour Jitsi (Même ID pour simplifier)
            'subject' => $booking['subject_name'],
            'user_name' => $displayName,
            'role' => $role
        ];
    }

    // --- CHAT ---

    public function sendMessage($roomId, $userId, $message, $type = 'text', $fileData = null) {
        $sql = "INSERT INTO video_chat_messages (room_id, user_id, message, message_type, file_path, file_name, file_size) 
                VALUES (:rid, :uid, :msg, :type, :path, :name, :size)";
        
        $params = [
            ':rid' => $roomId, ':uid' => $userId, ':msg' => $message, ':type' => $type,
            ':path' => $fileData['path'] ?? null, ':name' => $fileData['name'] ?? null, ':size' => $fileData['size'] ?? null
        ];
        
        return $this->db->prepare($sql)->execute($params);
    }

    public function getMessages($roomId) {
        $sql = "SELECT cm.*, u.first_name, u.last_name, u.avatar 
                FROM video_chat_messages cm 
                JOIN users u ON cm.user_id = u.id 
                WHERE cm.room_id = ? ORDER BY cm.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$roomId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- TABLEAU BLANC ---

    public function updateWhiteboard($roomId, $jsonData) {
        $sql = "UPDATE whiteboard_sessions SET session_data = ?, updated_at = NOW() WHERE room_id = ? AND is_active = 1";
        return $this->db->prepare($sql)->execute([$jsonData, $roomId]);
    }

    public function getWhiteboard($roomId) {
        $stmt = $this->db->prepare("SELECT session_data FROM whiteboard_sessions WHERE room_id = ? AND is_active = 1 ORDER BY updated_at DESC LIMIT 1");
        $stmt->execute([$roomId]);
        return $stmt->fetchColumn();
    }

    // --- FICHIERS ---
    
    public function saveFileShare($roomId, $userId, $fileData) {
        $sql = "INSERT INTO session_files (room_id, user_id, file_name, file_path, file_type, file_size) 
                VALUES (:rid, :uid, :name, :path, :type, :size)";
        return $this->db->prepare($sql)->execute([
            ':rid' => $roomId, ':uid' => $userId, 
            ':name' => $fileData['name'], ':path' => $fileData['path'], 
            ':type' => $fileData['type'], ':size' => $fileData['size']
        ]);
    }

    public function getSessionFiles($roomId) {
        $sql = "SELECT f.*, u.first_name FROM session_files f JOIN users u ON f.user_id = u.id WHERE f.room_id = ? ORDER BY f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$roomId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>