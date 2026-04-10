<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once '../NotificationModel.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$studentId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = getDatabaseConnection();

    if ($method === 'GET') {
        // Récupérer les sessions en attente de confirmation (in_progress)
        $stmt = $db->prepare("
            SELECT b.id, b.session_date, b.start_time, b.end_time, b.duration_minutes, b.modality,
                   b.title, b.objectives, b.student_notes,
                   u.first_name, u.last_name, u.avatar,
                   s.name as subject
            FROM bookings b
            JOIN users u ON b.mentor_id = u.id
            JOIN subjects s ON b.subject_id = s.id
            WHERE b.student_id = ? AND b.status = 'in_progress'
            ORDER BY b.session_date ASC, b.start_time ASC
        ");
        $stmt->execute([$studentId]);
        $inProgressSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Récupérer les sessions complétées
        $stmt = $db->prepare("
            SELECT b.id, b.session_date, b.start_time, b.duration_minutes, b.modality,
                   b.title, b.status,
                   u.first_name, u.last_name, u.avatar,
                   s.name as subject
            FROM bookings b
            JOIN users u ON b.mentor_id = u.id
            JOIN subjects s ON b.subject_id = s.id
            WHERE b.student_id = ? AND b.status IN ('completed', 'confirmed')
            ORDER BY b.session_date DESC
            LIMIT 10
        ");
        $stmt->execute([$studentId]);
        $completedSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'in_progress' => $inProgressSessions,
            'completed' => $completedSessions
        ]);
    } 
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';

        if ($action === 'confirm_presence') {
            $sessionId = $input['session_id'] ?? null;
            if (!$sessionId) {
                throw new Exception("ID de session manquant");
            }

            // Vérifier que la session appartient à l'étudiant et est in_progress
            $stmt = $db->prepare("
                SELECT b.id, b.mentor_id, b.duration_minutes 
                FROM bookings b
                WHERE b.id = ? AND b.student_id = ? AND b.status = 'in_progress' 
                LIMIT 1
            ");
            $stmt->execute([$sessionId, $studentId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                throw new Exception("Session non trouvée ou état invalide");
            }

            $mentorId = $booking['mentor_id'];
            $durationMinutes = $booking['duration_minutes'];

            // Mettre à jour le statut à 'completed'
            $stmt = $db->prepare("UPDATE bookings SET status = 'completed', completed_at = NOW() WHERE id = ?");
            $stmt->execute([$sessionId]);

            // Mettre à jour les statistiques du mentor
            $durationHours = $durationMinutes / 60;
            
            // Vérifier si l'entrée existe déjà
            $stmt = $db->prepare("SELECT id FROM volunteer_stats WHERE user_id = ? LIMIT 1");
            $stmt->execute([$mentorId]);
            $statsExists = $stmt->fetch();

            if ($statsExists) {
                // Mettre à jour les statistiques existantes
                $stmt = $db->prepare("
                    UPDATE volunteer_stats SET
                        total_sessions = total_sessions + 1,
                        total_hours = total_hours + ?,
                        sessions_this_month = sessions_this_month + 1,
                        hours_this_month = hours_this_month + ?,
                        last_session_at = NOW(),
                        updated_at = NOW()
                    WHERE user_id = ?
                ");
                $stmt->execute([$durationHours, $durationHours, $mentorId]);
            } else {
                // Créer une nouvelle entrée
                $stmt = $db->prepare("
                    INSERT INTO volunteer_stats 
                    (user_id, total_sessions, total_hours, sessions_this_month, hours_this_month, last_session_at)
                    VALUES (?, 1, ?, 1, ?, NOW())
                ");
                $stmt->execute([$mentorId, $durationHours, $durationHours]);
            }

            // Mettre à jour le nombre d'étudiants aidés (distinct)
            $stmt = $db->prepare("
                SELECT COUNT(DISTINCT student_id) as count
                FROM bookings
                WHERE mentor_id = ? AND status = 'completed'
            ");
            $stmt->execute([$mentorId]);
            $distinctStudents = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            $stmt = $db->prepare("
                UPDATE volunteer_stats 
                SET total_students_helped = ?
                WHERE user_id = ?
            ");
            $stmt->execute([$distinctStudents, $mentorId]);

            // Notifier le mentor
            try {
                $notif = new NotificationModel($db);
                $notif->create(
                    $mentorId,
                    'session_completed',
                    'Session confirmée par l\'étudiant',
                    'L\'étudiant a confirmé sa présence. La session est terminée.',
                    '/view/mentor/sessions.php',
                    'Voir',
                    $sessionId,
                    'booking'
                );
            } catch (Exception $ne) {
                error_log('Notification error (session confirm): ' . $ne->getMessage());
            }

            echo json_encode(['success' => true, 'message' => 'Présence confirmée et statistiques mises à jour']);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>

