<?php
// model/api_sessions.php

ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once '../../config/config.php';
require_once 'SessionModel.php';
require_once '../NotificationModel.php';
require_once '../NotificationSender.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();
    $model = new SessionModel($db);

    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'list';

        if ($action === 'stats') {
            echo json_encode(['success' => true, 'stats' => $model->getStats($userId)]);
        } 
        else {
            $tab = $_GET['tab'] ?? 'upcoming';
            $sessions = $model->getSessionsByStatus($userId, $tab);
            echo json_encode(['success' => true, 'sessions' => $sessions]);
        }
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Create booking
        if (($input['action'] ?? '') === 'create') {
            // Required: mentor_id, session_date, start_time, end_time, duration_minutes, subject (id or name)
            $mentorId = $input['mentor_id'] ?? null;
            $sessionDate = $input['session_date'] ?? null;
            $startTime = $input['start_time'] ?? null;
            $endTime = $input['end_time'] ?? null;
            $duration = $input['duration_minutes'] ?? null;
            $subject = $input['subject'] ?? null; // could be id or name
            $studentNotes = $input['student_notes'] ?? null;

            if (!$mentorId || !$sessionDate || !$startTime || !$endTime || !$duration || !$subject) {
                echo json_encode(['success' => false, 'error' => 'Champs manquants']);
                exit;
            }

            // Resolve subject id if name provided
            $subjectId = null;
            if (is_numeric($subject)) {
                $subjectId = (int)$subject;
            } else {
                $q = $db->prepare("SELECT id FROM subjects WHERE name = ? LIMIT 1");
                $q->execute([$subject]);
                $row = $q->fetch(PDO::FETCH_ASSOC);
                if ($row) $subjectId = $row['id'];
            }

            if (!$subjectId) {
                echo json_encode(['success' => false, 'error' => 'Matière introuvable']);
                exit;
            }

            $bookingData = [
                'mentor_id' => $mentorId,
                'subject_id' => $subjectId,
                'title' => $input['title'] ?? null,
                'description' => $input['description'] ?? null,
                'objectives' => $input['objectives'] ?? null,
                'difficulty_level' => $input['difficulty_level'] ?? 'intermediate',
                'session_date' => $sessionDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_minutes' => $duration,
                'modality' => $input['modality'] ?? 'online',
                'meeting_link' => $input['meeting_link'] ?? null,
                'location' => $input['location'] ?? null,
                'student_notes' => $studentNotes
            ];

            try {
                $id = $model->createBooking($userId, $bookingData);
                // Create notification for mentor
                try {
                    $notifModel = new NotificationModel($db);
                    // get student name
                    $uq = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ? LIMIT 1");
                    $uq->execute([$userId]);
                    $urow = $uq->fetch(PDO::FETCH_ASSOC);
                    $studentName = $urow ? trim(($urow['first_name'] ?? '') . ' ' . ($urow['last_name'] ?? '')) : 'Étudiant';
                    $title = 'Nouvelle réservation';
                    $message = sprintf("%s a réservé une session le %s de %s à %s", $studentName, $bookingData['session_date'], $bookingData['start_time'], $bookingData['end_time']);
                    $actionUrl = '../../view/sessions.php';
                    $referenceId = $id;
                    $referenceType = 'booking';
                    $notifModel->create($bookingData['mentor_id'], 'booking_request', $title, $message, $actionUrl, 'Voir la réservation', $referenceId, $referenceType);
                } catch (Exception $ne) {
                    // ignore notification errors but log if possible
                    error_log("Notification error: " . $ne->getMessage());
                }

                $notif = new NotificationSender();
$notif->sendToUser(
    $mentorId, 
    "Nouvelle demande de session de " . $studentName, 
    "Nouvelle Réservation 📅",
    "https://ton-site.com/mentor/requests.php"
);

                echo json_encode(['success' => true, 'booking_id' => $id]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            exit;
        }

        if (($input['action'] ?? '') === 'cancel') {
            $id = $input['session_id'];
            $reason = $input['reason'] ?? 'Autre';

            // fetch booking to get mentor id and times
            $bst = $db->prepare("SELECT mentor_id, session_date, start_time, end_time FROM bookings WHERE id = ? AND student_id = ? LIMIT 1");
            $bst->execute([$id, $userId]);
            $booking = $bst->fetch(PDO::FETCH_ASSOC);

            // perform cancel
            $model->cancelSession($id, $userId, $reason);

            // notify mentor if booking existed
            if ($booking && !empty($booking['mentor_id'])) {
                try {
                    $notif = new NotificationModel($db);
                    // get student name
                    $uq = $db->prepare("SELECT first_name, last_name FROM users WHERE id = ? LIMIT 1");
                    $uq->execute([$userId]);
                    $urow = $uq->fetch(PDO::FETCH_ASSOC);
                    $studentName = $urow ? trim(($urow['first_name'] ?? '') . ' ' . ($urow['last_name'] ?? '')) : 'Étudiant';

                    $title = 'Session annulée';
                    $message = sprintf("%s a annulé la session prévue le %s de %s à %s.", $studentName, $booking['session_date'], $booking['start_time'], $booking['end_time']);
                    $actionUrl = '/view/sessions.php';
                    $notif->create($booking['mentor_id'], 'booking_cancelled', $title, $message, $actionUrl, 'Voir la session', $id, 'booking');
                } catch (Exception $ne) {
                    error_log('Notification error (cancel): ' . $ne->getMessage());
                }
            }

            echo json_encode(['success' => true]);
        }

        // Confirmer que l'étudiant a assisté à la session (in_person)
        if (($input['action'] ?? '') === 'confirm_in_person') {
            $sessionId = $input['session_id'] ?? null;

            if (!$sessionId) {
                echo json_encode(['success' => false, 'error' => 'Session manquante']);
                exit;
            }

            // Vérifier que la session appartient à l'étudiant et est in_progress
            $bst = $db->prepare("SELECT id, mentor_id, duration_minutes FROM bookings WHERE id = ? AND student_id = ? AND status = 'in_progress' LIMIT 1");
            $bst->execute([$sessionId, $userId]);
            $booking = $bst->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                echo json_encode(['success' => false, 'error' => 'Session non trouvée ou état invalide']);
                exit;
            }

            $mentorId = $booking['mentor_id'];
            $durationMinutes = $booking['duration_minutes'];
            $durationHours = $durationMinutes / 60;

            // Mettre à jour la session à 'completed'
            $upd = $db->prepare("UPDATE bookings SET status = 'completed', completed_at = NOW() WHERE id = ?");
            $upd->execute([$sessionId]);

            // Mettre à jour les stats du mentor
            $vst = $db->prepare("SELECT id FROM volunteer_stats WHERE user_id = ? LIMIT 1");
            $vst->execute([$mentorId]);
            $statsExists = $vst->fetch();

            if ($statsExists) {
                $vupd = $db->prepare("
                    UPDATE volunteer_stats SET
                        total_sessions = total_sessions + 1,
                        total_hours = total_hours + ?,
                        sessions_this_month = sessions_this_month + 1,
                        hours_this_month = hours_this_month + ?,
                        last_session_at = NOW(),
                        updated_at = NOW()
                    WHERE user_id = ?
                ");
                $vupd->execute([$durationHours, $durationHours, $mentorId]);
            } else {
                $vins = $db->prepare("
                    INSERT INTO volunteer_stats 
                    (user_id, total_sessions, total_hours, sessions_this_month, hours_this_month, last_session_at)
                    VALUES (?, 1, ?, 1, ?, NOW())
                ");
                $vins->execute([$mentorId, $durationHours, $durationHours]);
            }

            // Mettre à jour le nombre d'étudiants aidés
            $dst = $db->prepare("SELECT COUNT(DISTINCT student_id) as count FROM bookings WHERE mentor_id = ? AND status = 'completed'");
            $dst->execute([$mentorId]);
            $distinctStudents = $dst->fetch(PDO::FETCH_ASSOC)['count'];

            $dstupd = $db->prepare("UPDATE volunteer_stats SET total_students_helped = ? WHERE user_id = ?");
            $dstupd->execute([$distinctStudents, $mentorId]);

            // Notifier le mentor
            try {
                $notif = new NotificationModel($db);
                $notif->create(
                    $mentorId,
                    'session_completed',
                    'Session confirmée par l\'étudiant',
                    'L\'étudiant a confirmé sa présence. Les statistiques ont été mises à jour.',
                    '/view/mentor/sessions.php',
                    'Voir',
                    $sessionId,
                    'booking'
                );
            } catch (Exception $ne) {
                error_log('Notification error (confirm in_person): ' . $ne->getMessage());
            }

            echo json_encode(['success' => true, 'message' => 'Présence confirmée et statistiques mises à jour']);
        }

        // Rejeter la confirmation (l'étudiant indique qu'il n'était pas présent)
        if (($input['action'] ?? '') === 'reject_in_person') {
            $sessionId = $input['session_id'] ?? null;

            if (!$sessionId) {
                echo json_encode(['success' => false, 'error' => 'Session manquante']);
                exit;
            }

            // Vérifier que la session appartient à l'étudiant et est in_progress
            $bst = $db->prepare("SELECT id, mentor_id FROM bookings WHERE id = ? AND student_id = ? AND status = 'in_progress' LIMIT 1");
            $bst->execute([$sessionId, $userId]);
            $booking = $bst->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                echo json_encode(['success' => false, 'error' => 'Session non trouvée']);
                exit;
            }

            // Marquer la session comme "no_show"
            $upd = $db->prepare("UPDATE bookings SET status = 'no_show' WHERE id = ?");
            $upd->execute([$sessionId]);

            // Notifier le mentor
            try {
                $notif = new NotificationModel($db);
                $notif->create(
                    $booking['mentor_id'],
                    'session_no_show',
                    'Absence signalée',
                    'L\'étudiant indique qu\'il n\'a pas assisté à la session.',
                    '/view/mentor/sessions.php',
                    'Voir',
                    $sessionId,
                    'booking'
                );
            } catch (Exception $ne) {
                error_log('Notification error (reject in_person): ' . $ne->getMessage());
            }

            echo json_encode(['success' => true, 'message' => 'Absence signalée']);
        }
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>