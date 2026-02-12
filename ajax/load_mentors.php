<?php
// ajax/load_mentors.php - Chargement dynamique des mentors
require_once '../config/config.php';

$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit = 3;
$offset = ($page - 1) * $limit;

$db = getDatabaseConnection();

$stmt = $db->prepare("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.avatar,
        u.university,
        u.bio,
        u.teaching_approach,
        vs.total_hours,
        vs.total_students_helped,
        vs.average_rating,
        GROUP_CONCAT(DISTINCT s.name) as subjects
    FROM users u
    LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
    LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
    LEFT JOIN subjects s ON ms.subject_id = s.id
    WHERE u.role = 'mentor' 
        AND u.is_verified = 1 
        AND u.is_active = 1
    GROUP BY u.id
    ORDER BY vs.average_rating DESC
    LIMIT :limit OFFSET :offset
");

$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($mentors as $mentor) {
    // Afficher les cartes mentors (même HTML que dans la page principale)
    // ...
}