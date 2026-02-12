<?php
// model/mentor/get_subjects.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../../config/Database.php';

header('Content-Type: application/json');

try {
    // Utiliser le singleton Database
    $dbInstance = Database::getInstance();
    $conn = $dbInstance->getConnection();

    $query = "SELECT id, name FROM subjects WHERE is_active = 1 ORDER BY name";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();

    $subjects = [];
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }

    echo json_encode($subjects);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur interne', 'details' => $e->getMessage()]);
}
?>