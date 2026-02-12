<?php
// ajax/get_stats.php - Récupération des statistiques en temps réel
require_once '../config/config.php';

header('Content-Type: application/json');

$db = getDatabaseConnection();

$stats = [
    'hours' => 0,
    'students' => 0,
    'mentors' => 0
];

// Heures de bénévolat
$stmt = $db->query("SELECT COALESCE(SUM(total_hours), 0) as total_hours FROM volunteer_stats");
$stats['hours'] = number_format($stmt->fetch()['total_hours'], 0);

// Étudiants aidés
$stmt = $db->query("SELECT COALESCE(SUM(total_students_helped), 0) as total_students FROM volunteer_stats");
$stats['students'] = number_format($stmt->fetch()['total_students'], 0);

// Mentors
$stmt = $db->query("SELECT COUNT(*) as total_mentors FROM users WHERE role = 'mentor' AND is_verified = 1 AND is_active = 1");
$stats['mentors'] = number_format($stmt->fetch()['total_mentors'], 0);

echo json_encode($stats);