<?php
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once '../../config/config.php';
require_once 'MentorStatsModel.php';

if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false, 'error' => 'Non connecté']); exit; }

$mentorId = $_SESSION['user_id'];

try {
    $db = getDatabaseConnection();
    $model = new MentorStatsModel($db);

    echo json_encode([
        'success' => true,
        'global' => $model->getGlobalStats($mentorId),
        'subjects' => $model->getSubjectsDistribution($mentorId),
        'ratings' => $model->getRatingsDistribution($mentorId),
        'progress' => $model->getMonthlyProgress($mentorId),
        'reviews' => $model->getRecentReviews($mentorId)
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>