<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
// Assurez-vous que le nom du fichier correspond bien à la classe
require_once 'MentorSessionModel.php'; 
require_once '../NotificationModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$mentorId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new MentorSessionPageModel($db);

    if ($method === 'GET') {
        echo json_encode([
            'success' => true,
            'stats' => $model->getStats($mentorId),
            'requests' => $model->getPendingRequests($mentorId),
            'sessions' => $model->getConfirmedSessions($mentorId),
            'availabilities' => $model->getAvailabilities($mentorId)
        ]);
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        if ($action === 'respond_request') {
            $reqId = $input['id'];
            $status = $input['status'];
            $ok = $model->updateRequestStatus($reqId, $mentorId, $status);
            if ($ok) {
                // fetch booking to notify student
                try {
                    $bst = $db->prepare("SELECT student_id, session_date, start_time, end_time FROM bookings WHERE id = ? AND mentor_id = ? LIMIT 1");
                    $bst->execute([$reqId, $mentorId]);
                    $booking = $bst->fetch(PDO::FETCH_ASSOC);
                    if ($booking) {
                        $notif = new NotificationModel($db);
                        $studentId = $booking['student_id'];
                        if ($status === 'confirmed') {
                            $type = 'booking_confirmed';
                            $title = 'Votre session a été confirmée';
                            $message = sprintf("Votre session prévue le %s de %s à %s a été confirmée par le mentor.", $booking['session_date'], $booking['start_time'], $booking['end_time']);
                        } else {
                            $type = 'booking_cancelled';
                            $title = 'Votre session a été refusée';
                            $message = sprintf("Votre demande pour le %s de %s à %s a été refusée par le mentor.", $booking['session_date'], $booking['start_time'], $booking['end_time']);
                        }
                        $actionUrl = '/view/sessions.php';
                        $notif->create($studentId, $type, $title, $message, $actionUrl, 'Voir mes sessions', $reqId, 'booking');
                    }
                } catch (Exception $ne) {
                    error_log('Notification error (mentor respond): ' . $ne->getMessage());
                }

                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Impossible de mettre à jour la demande']);
            }
        }
        elseif ($action === 'add_availability') {
            $model->addAvailability($mentorId, $input);
            echo json_encode(['success' => true]);
        }
        
        elseif ($action === 'delete_availability') {
            if (!isset($input['id'])) {
                throw new Exception("ID de disponibilité manquant");
            }
            $model->deleteAvailability($input['id'], $mentorId);
            echo json_encode(['success' => true]);
        }
        
        elseif ($action === 'start_in_person') {
            $sessionId = $input['session_id'] ?? null;
            if (!$sessionId) {
                throw new Exception("ID de session manquant");
            }
            
            // Vérifier que la session appartient au mentor
            $stmt = $db->prepare("SELECT id FROM bookings WHERE id = ? AND mentor_id = ? LIMIT 1");
            $stmt->execute([$sessionId, $mentorId]);
            if (!$stmt->fetch()) {
                throw new Exception("Session non trouvée ou accès refusé");
            }
            
            // Mettre à jour le statut de la session à 'in_progress'
            $stmt = $db->prepare("UPDATE bookings SET status = 'in_progress' WHERE id = ? AND mentor_id = ?");
            $stmt->execute([$sessionId, $mentorId]);
            
            // Notifier l'étudiant
            try {
                $stmt = $db->prepare("SELECT student_id, session_date, start_time FROM bookings WHERE id = ? LIMIT 1");
                $stmt->execute([$sessionId]);
                $booking = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($booking) {
                    $notif = new NotificationModel($db);
                    $notif->create(
                        $booking['student_id'],
                        'session_started',
                        'Session démarrée',
                        'Le mentor a démarré la session. Veuillez confirmer votre présence.',
                        '/view/sessions.php',
                        'Confirmer ma présence',
                        $sessionId,
                        'booking'
                    );
                }
            } catch (Exception $ne) {
                error_log('Notification error (session start): ' . $ne->getMessage());
            }
            
            echo json_encode(['success' => true, 'message' => 'Session démarrée']);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>