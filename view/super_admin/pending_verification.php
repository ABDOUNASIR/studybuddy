<?php
// view/super_admin/pending_verification.php
// Vérification des mentors en attente
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

requireSuperAdmin();

$db = getDatabaseConnection();

// Récupérer les mentors en attente de vérification
$stmt = $db->prepare("
    SELECT 
        u.*,
        vs.total_sessions,
        vs.total_hours,
        vs.average_rating,
        GROUP_CONCAT(DISTINCT CONCAT(s.name, '|', ms.expertise_level) SEPARATOR '||') as subjects_data
    FROM users u
    LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
    LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
    LEFT JOIN subjects s ON ms.subject_id = s.id
    WHERE u.role = 'mentor' 
        AND u.is_verified = 0 
        AND u.is_active = 1
    GROUP BY u.id
    ORDER BY u.created_at ASC
");
$stmt->execute();
$pending_mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement de la vérification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mentor_id = $_POST['mentor_id'] ?? 0;
    $action = $_POST['action'] ?? '';
    
    if ($action === 'verify') {
        // Vérifier le mentor
        $stmt = $db->prepare("
            UPDATE users 
            SET is_verified = 1, 
                email_verified_at = NOW(),
                updated_at = NOW()
            WHERE id = ? AND role = 'mentor'
        ");
        $stmt->execute([$mentor_id]);
        
        // Vérifier toutes ses compétences
        $stmt = $db->prepare("UPDATE mentor_subjects SET is_verified = 1, verified_by = ?, verified_at = NOW() WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id'], $mentor_id]);
        
        // Créer une notification
        $stmt = $db->prepare("
            INSERT INTO notifications (user_id, type, title, message, action_url, reference_id, reference_type)
            VALUES (?, 'mentor_validated', 'Félicitations ! Votre compte mentor a été vérifié', 
                    'Votre profil est maintenant visible par tous les étudiants. Vous pouvez commencer à donner des sessions de mentorat.',
                    '/view/mentor/dashboard.php', ?, 'mentor_verification')
        ");
        $stmt->execute([$mentor_id, $mentor_id]);
        
        // Log
        logActivity($_SESSION['user_id'], 'mentor_verified', "Mentor #$mentor_id vérifié", $_SERVER['REMOTE_ADDR']);
        
        redirectWithMessage('pending_verification.php', 'success', 'Mentor vérifié avec succès.');
        
    } elseif ($action === 'reject') {
        $reason = sanitize($_POST['rejection_reason'] ?? '');
        
        // Notifier le rejet
        $stmt = $db->prepare("
            INSERT INTO notifications (user_id, type, title, message, reference_id, reference_type)
            VALUES (?, 'system', 'Demande de mentorat non approuvée', 
                    'Votre demande pour devenir mentor n\'a pas été approuvée. Raison: ' . ?, 
                    ?, 'mentor_rejection')
        ");
        $stmt->execute([$mentor_id, $reason, $mentor_id]);
        
        // Désactiver le compte ou changer le rôle
        $stmt = $db->prepare("UPDATE users SET role = 'student', is_verified = 0 WHERE id = ?");
        $stmt->execute([$mentor_id]);
        
        // Log
        logActivity($_SESSION['user_id'], 'mentor_rejected', "Mentor #$mentor_id rejeté: $reason", $_SERVER['REMOTE_ADDR']);
        
        redirectWithMessage('pending_verification.php', 'info', 'Demande de mentor rejetée.');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification des mentors - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
    .document-preview {
        transition: all 0.3s ease;
    }

    .document-preview:hover {
        transform: scale(1.02);
    }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <?php include 'side.php'; ?>
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Vérification des mentors</h1>
            <p class="text-gray-600 mb-8"><?php echo count($pending_mentors); ?> demande(s) en attente de
                vérification </p>

            <!-- Messages Flash -->
            <?php if (isset($_SESSION['success'])): ?>
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
            <?php endif; ?>

            <?php if (empty($pending_mentors)): ?>
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Aucune demande en attente</h3>
                <p class="text-gray-600">Tous les mentors ont été vérifiés.</p>
            </div>
            <?php else: ?>
            <?php foreach ($pending_mentors as $mentor): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
                <!-- En-tête -->
                <div class="bg-gradient-to-r from-blue-500 to-green-500 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white rounded-full w-16 h-16 flex items-center justify-center">
                                <?php if ($mentor['avatar']): ?>
                                <img src="<?php echo htmlspecialchars($mentor['avatar']); ?>"
                                    class="w-16 h-16 rounded-full object-cover">
                                <?php else: ?>
                                <i class="fas fa-user-graduate text-3xl text-gray-600"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-white">
                                    <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?>
                                </h2>
                                <p class="text-blue-100"><?php echo htmlspecialchars($mentor['email']); ?></p>
                                <p class="text-sm text-white/80 mt-1">
                                    <i class="fas fa-calendar mr-1"></i> Inscrit le
                                    <?php echo date('d/m/Y', strtotime($mentor['created_at'])); ?>
                                </p>
                            </div>
                        </div>
                        <span class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-sm font-semibold">
                            En attente
                        </span>
                    </div>
                </div>

                <!-- Corps -->
                <div class="p-6">
                    <div class="grid grid-cols-3 gap-6">
                        <!-- Informations personnelles -->
                        <div class="col-span-1">
                            <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-user text-green-500 mr-2"></i>
                                Informations personnelles
                            </h3>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-600">Téléphone:</span>
                                    <?php echo htmlspecialchars($mentor['phone'] ?? 'Non renseigné'); ?></p>
                                <p><span class="text-gray-600">Date naissance:</span>
                                    <?php echo $mentor['date_of_birth'] ? date('d/m/Y', strtotime($mentor['date_of_birth'])) : 'Non renseignée'; ?>
                                </p>
                                <p><span class="text-gray-600">Ville:</span>
                                    <?php echo htmlspecialchars($mentor['city'] ?? 'Non renseignée'); ?></p>
                            </div>
                        </div>

                        <!-- Informations académiques -->
                        <div class="col-span-1">
                            <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-graduation-cap text-blue-500 mr-2"></i>
                                Parcours académique
                            </h3>
                            <div class="space-y-2 text-sm">
                                <p><span class="text-gray-600">Université:</span>
                                    <?php echo htmlspecialchars($mentor['university'] ?? 'Non renseignée'); ?></p>
                                <p><span class="text-gray-600">Filière:</span>
                                    <?php echo htmlspecialchars($mentor['field_of_study'] ?? 'Non renseignée'); ?>
                                </p>
                                <p><span class="text-gray-600">Année:</span>
                                    <?php echo $mentor['year_of_study'] ?? 'Non renseignée'; ?></p>
                            </div>
                        </div>

                        <!-- Compétences -->
                        <div class="col-span-1">
                            <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-tools text-purple-500 mr-2"></i>
                                Compétences
                            </h3>
                            <?php if ($mentor['subjects_data']): ?>
                            <div class="space-y-2">
                                <?php 
                                            $subjects = explode('||', $mentor['subjects_data']);
                                            foreach ($subjects as $subject_data):
                                                list($subject_name, $level) = explode('|', $subject_data);
                                            ?>
                                <div class="flex items-center justify-between">
                                    <span
                                        class="text-sm font-medium"><?php echo htmlspecialchars($subject_name); ?></span>
                                    <span class="text-xs px-2 py-1 rounded-full
                                                    <?php
                                                    switch($level) {
                                                        case 'expert':
                                                            echo 'bg-purple-100 text-purple-800';
                                                            break;
                                                        case 'intermediate':
                                                            echo 'bg-blue-100 text-blue-800';
                                                            break;
                                                        default:
                                                            echo 'bg-green-100 text-green-800';
                                                    }
                                                    ?>">
                                        <?php echo $level; ?>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <p class="text-sm text-gray-500">Aucune compétence renseignée</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Bio et motivation -->
                    <div class="mt-6 grid grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-info-circle text-green-500 mr-2"></i>
                                Bio
                            </h3>
                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">
                                <?php echo nl2br(htmlspecialchars($mentor['bio'] ?? 'Aucune bio renseignée')); ?>
                            </p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-heart text-red-500 mr-2"></i>
                                Motivation
                            </h3>
                            <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">
                                <?php echo nl2br(htmlspecialchars($mentor['motivation'] ?? 'Aucune motivation renseignée')); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="mt-6">
                        <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-file-alt text-orange-500 mr-2"></i>
                            Documents fournis
                        </h3>
                        <div class="grid grid-cols-3 gap-4">
                            <?php if ($mentor['cv_path']): ?>
                            <a href="../../uploads/documents/<?php echo $mentor['cv_path']; ?>" target="_blank"
                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 document-preview">
                                <i class="fas fa-file-pdf text-red-500 text-2xl mr-3"></i>
                                <div>
                                    <div class="text-sm font-medium">CV</div>
                                    <div class="text-xs text-gray-500">Cliquer pour voir</div>
                                </div>
                            </a>
                            <?php endif; ?>

                            <?php if ($mentor['student_card_path']): ?>
                            <a href="../../uploads/documents/<?php echo $mentor['student_card_path']; ?>"
                                target="_blank"
                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 document-preview">
                                <i class="fas fa-id-card text-blue-500 text-2xl mr-3"></i>
                                <div>
                                    <div class="text-sm font-medium">Carte étudiant</div>
                                    <div class="text-xs text-gray-500">Cliquer pour voir</div>
                                </div>
                            </a>
                            <?php endif; ?>

                            <?php if ($mentor['diploma_path']): ?>
                            <a href="../../uploads/documents/<?php echo $mentor['diploma_path']; ?>" target="_blank"
                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 document-preview">
                                <i class="fas fa-certificate text-green-500 text-2xl mr-3"></i>
                                <div>
                                    <div class="text-sm font-medium">Diplôme</div>
                                    <div class="text-xs text-gray-500">Cliquer pour voir</div>
                                </div>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 flex justify-end space-x-4 border-t pt-6">
                        <button onclick="openRejectModal(<?php echo $mentor['id']; ?>)"
                            class="px-4 py-2 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 transition-colors">
                            <i class="fas fa-times mr-2"></i>Rejeter
                        </button>
                        <form method="POST" class="inline"
                            onsubmit="return confirm('Vérifier ce mentor ? Il pourra immédiatement donner des sessions.')">
                            <input type="hidden" name="mentor_id" value="<?php echo $mentor['id']; ?>">
                            <input type="hidden" name="action" value="verify">
                            <button type="submit"
                                class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                <i class="fas fa-check mr-2"></i>Vérifier le mentor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal de rejet -->
    <div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-5xl mb-4"></i>
                <h3 class="text-lg font-bold text-gray-900 mb-4">Rejeter la demande de mentorat</h3>
                <form method="POST" id="rejectForm">
                    <input type="hidden" name="mentor_id" id="reject_mentor_id">
                    <input type="hidden" name="action" value="reject">

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Raison du rejet</label>
                        <textarea name="rejection_reason" rows="3" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Expliquez pourquoi cette demande est rejetée..."></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                            Confirmer le rejet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function openRejectModal(mentorId) {
        document.getElementById('reject_mentor_id').value = mentorId;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
        document.getElementById('rejectForm').reset();
    }

    // Fermer le modal en cliquant en dehors
    window.onclick = function(event) {
        var modal = document.getElementById('rejectModal');
        if (event.target == modal) {
            closeRejectModal();
        }
    }
    </script>
</body>

</html>