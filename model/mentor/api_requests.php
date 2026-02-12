<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'MentorRequestsModel.php';
require_once '../NotificationModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$mentorId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new MentorRequestsModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'all';

        if ($action === 'profile') {
            $studentId = $_GET['student_id'];
            echo json_encode(['success' => true, 'profile' => $model->getStudentProfile($studentId)]);
        } else {
            echo json_encode([
                'success' => true,
                'stats' => $model->getStats($mentorId),
                'requests' => $model->getPendingRequests($mentorId),
                'history' => $model->getRequestHistory($mentorId)
            ]);
        }
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action']; // accept, decline
        $id = $input['id'];
        
        $status = ($action === 'accept') ? 'confirmed' : 'rejected';

        // fetch booking to get student id and times
        $bstmt = $db->prepare("SELECT student_id, session_date, start_time, end_time FROM bookings WHERE id = ? AND mentor_id = ? LIMIT 1");
        $bstmt->execute([$id, $mentorId]);
        $booking = $bstmt->fetch(PDO::FETCH_ASSOC);
        if (!$booking) {
            throw new Exception('Demande introuvable');
        }

        if ($model->updateRequest($id, $mentorId, $status)) {
            // notify student
            try {
                $notif = new NotificationModel($db);
                $studentId = $booking['student_id'];
                if ($status === 'confirmed') {
                    $type = 'booking_confirmed';
                    $title = 'Votre demande a été acceptée';
                    $message = sprintf("Votre demande pour le %s de %s à %s a été acceptée.", $booking['session_date'], $booking['start_time'], $booking['end_time']);
                } else {
                    $type = 'booking_cancelled';
                    $title = 'Votre demande a été refusée';
                    $message = sprintf("Votre demande pour le %s de %s à %s a été refusée par le mentor.", $booking['session_date'], $booking['start_time'], $booking['end_time']);
                }
                $actionUrl = '/view/sessions.php';
                $notif->create($studentId, $type, $title, $message, $actionUrl, 'Voir mes sessions', $id, 'booking');
                // send email to student (simple mail fallback)
                try {
                    $es = $db->prepare("SELECT email FROM users WHERE id = ? LIMIT 1");
                    $es->execute([$studentId]);
                    $erow = $es->fetch(PDO::FETCH_ASSOC);
                    if ($erow && filter_var($erow['email'], FILTER_VALIDATE_EMAIL)) {
                        $to = $erow['email'];
                        $subjectMail = ($status === 'confirmed') ? 'Votre demande a été acceptée' : 'Votre demande a été refusée';
                        $body = "<p>Bonjour,</p><p>" . htmlentities($message) . "</p><p>Voir vos sessions: <a href='" . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . "/view/sessions.php'>Mes sessions</a></p>";
                        $headers = 'MIME-Version: 1.0' . "\r\n";
                        $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                        $headers .= 'From: StudyBuddy <no-reply@studybuddy.local>' . "\r\n";
                        @mail($to, $subjectMail, $body, $headers);
                    }
                } catch (Exception $me) {
                    error_log('Mail error (mentor decision): ' . $me->getMessage());
                }
            } catch (Exception $ne) {
                error_log('Notification error (mentor decision): ' . $ne->getMessage());
            }

            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Erreur lors de la mise à jour");
        }
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>