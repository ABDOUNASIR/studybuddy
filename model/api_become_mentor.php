<?php
// model/api_become_mentor.php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Désactiver l'affichage des erreurs pour ne pas corrompre le JSON
ob_start();

header('Content-Type: application/json; charset=utf-8');

// Démarrer session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour envoyer une réponse JSON propre
function sendJson($data, $code = 200)
{
    http_response_code($code);
    ob_clean(); // Nettoyer tout contenu précédent (Notices, Warnings, etc)
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit;
}

try {
    if (!isset($_SESSION['user_id'])) {
        sendJson(['success' => false, 'error' => 'Non connecté'], 401);
    }

    require_once '../config/config.php';
    require_once 'MentorModel.php';

    $userId = $_SESSION['user_id'];
    $method = $_SERVER['REQUEST_METHOD'];

    if (!function_exists('getDatabaseConnection')) {
        sendJson(['success' => false, 'error' => 'Fonction getDatabaseConnection non trouvée. Vérifiez config.php'], 500);
    }

    $db = getDatabaseConnection();
    if (!$db) {
        sendJson(['success' => false, 'error' => 'Impossible de se connecter à la base de données'], 500);
    }

    $model = new MentorModel($db);

    // GET : Récupérer infos étudiant et liste matières
    if ($method === 'GET') {
        $status = $model->getApplicationStatus($userId);

        sendJson([
            'success' => true,
            'student' => $model->getStudentInfo($userId),
            'subjects' => $model->getAllSubjects(),
            'application_status' => $status // <--- On envoie le statut ici
        ]);
    }

    // POST : Soumission formulaire
    if ($method === 'POST') {

        // 1. Gestion des uploads
        // Utiliser le chemin absolu pour éviter les problèmes avec les répertoires relatifs
        $uploadDir = dirname(__DIR__) . '/uploads/documents/' . $userId . '/';

        // Vérifier que le répertoire parent existe
        $parentDir = dirname(__DIR__) . '/uploads/documents/';
        if (!is_dir($parentDir)) {
            throw new Exception("Le répertoire parent d'upload n'existe pas: $parentDir");
        }

        // Vérification et création du dossier utilisateur
        if (!is_dir($uploadDir)) {
            if (!@mkdir($uploadDir, 0755, true)) {
                throw new Exception("Impossible de créer le dossier d'upload: $uploadDir. Vérifiez les permissions du répertoire " . $parentDir);
            }
        }

        $filePaths = [];
        $filesToUpload = ['student_card', 'transcripts', 'cv'];

        foreach ($filesToUpload as $key) {
            if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION);
                $filename = $key . '_' . time() . '.' . $ext;
                $dest = $uploadDir . $filename;

                if (!move_uploaded_file($_FILES[$key]['tmp_name'], $dest)) {
                    throw new Exception("Erreur lors de l'upload du fichier: $key");
                }
                // On stocke le chemin relatif pour la BDD
                $filePaths[$key] = 'uploads/documents/' . $userId . '/' . $filename;
            } elseif (isset($_FILES[$key]) && $_FILES[$key]['error'] !== UPLOAD_ERR_NO_FILE) {
                throw new Exception("Erreur d'upload pour $key: " . $_FILES[$key]['error']);
            }
        }

        // Vérification Carte étudiante obligatoire
        if (!isset($filePaths['student_card'])) {
            throw new Exception("La carte étudiante est obligatoire.");
        }

        // 2. Récupération des données POST
        // Note: Quand on envoie des fichiers via FormData, subjects est une string séparée par des virgules ou plusieurs entrées
        $subjects = isset($_POST['subjects']) ? array_filter(explode(',', $_POST['subjects'])) : [];

        if (empty($subjects)) {
            throw new Exception("Au moins une matière est requise.");
        }

        // Mapper les données POST hacia le format attendu par le modèle
        $data = [
            'year_of_study' => $_POST['mentor_year_of_study'] ?? null,
            'expertise_level' => $_POST['expertise_level'] ?? 'beginner',
            'motivation' => $_POST['motivation'] ?? '',
            'teaching_approach' => $_POST['teaching_approach'] ?? '',
            'subjects' => $subjects
        ];

        // Valider les données requises
        if (!$data['year_of_study']) {
            throw new Exception("L'année d'étude est requise.");
        }
        if (!$data['motivation']) {
            throw new Exception("La motivation est requise.");
        }
        if (!$data['teaching_approach']) {
            throw new Exception("L'approche pédagogique est requise.");
        }

        // 3. Appel du modèle
        $model->submitApplication($userId, $data, $filePaths);

        sendJson(['success' => true, 'message' => 'Candidature envoyée avec succès']);
    }
} catch (Exception $e) {
    sendJson(['success' => false, 'error' => $e->getMessage()], 500);
}
