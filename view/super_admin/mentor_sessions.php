<?php
// view/super_admin/mentor_sessions.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$mentor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($mentor_id <= 0) redirectWithMessage('mentors.php', 'error', 'Mentor invalide.');

// Récupérer les sessions du mentor
$stmt = $db->prepare("SELECT b.*, s.first_name as student_first, s.last_name as student_last FROM bookings b LEFT JOIN users s ON b.student_id = s.id WHERE b.mentor_id = ? ORDER BY b.session_date DESC LIMIT 200");
$stmt->execute([$mentor_id]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer mentor
$stmt = $db->prepare("SELECT id, first_name, last_name FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$mentor_id]);
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$mentor) redirectWithMessage('mentors.php', 'error', 'Mentor introuvable.');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sessions du mentor - Super Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="p-6 max-w-5xl mx-auto">
    <a href="mentors.php" class="text-sm text-gray-600 hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold mt-4">Sessions de <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?></h1>

    <div class="bg-white rounded-xl shadow mt-4 overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left">Date</th>
            <th class="px-4 py-2 text-left">Étudiant</th>
            <th class="px-4 py-2 text-left">Statut</th>
            <th class="px-4 py-2 text-left">Durée (min)</th>
            <th class="px-4 py-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($sessions)): ?>
            <tr><td class="p-4" colspan="5">Aucune session trouvée.</td></tr>
          <?php else: ?>
            <?php foreach ($sessions as $s): ?>
            <tr class="border-t">
              <td class="px-4 py-2"><?php echo date('d/m/Y H:i', strtotime($s['session_date'])); ?></td>
              <td class="px-4 py-2"><?php echo htmlspecialchars($s['student_first'] . ' ' . $s['student_last']); ?></td>
              <td class="px-4 py-2"><?php echo htmlspecialchars($s['status']); ?></td>
              <td class="px-4 py-2"><?php echo $s['duration_minutes']; ?></td>
              <td class="px-4 py-2"><a href="../../model/session/view_booking.php?id=<?php echo $s['id']; ?>" class="text-blue-600">Détails</a></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
