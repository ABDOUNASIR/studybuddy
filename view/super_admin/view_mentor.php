<?php
// view/super_admin/view_mentor.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirectWithMessage('mentors.php', 'error', 'Mentor invalide.');
}

$stmt = $db->prepare("SELECT u.*, vs.total_sessions, vs.total_hours, vs.average_rating FROM users u LEFT JOIN volunteer_stats vs ON u.id = vs.user_id WHERE u.id = ? AND u.role = 'mentor' LIMIT 1");
$stmt->execute([$id]);
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$mentor) {
    redirectWithMessage('mentors.php', 'error', 'Mentor introuvable.');
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Voir mentor - Super Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="p-6 max-w-4xl mx-auto">
    <a href="mentors.php" class="text-sm text-gray-600 hover:underline">← Retour à la liste</a>

    <div class="bg-white rounded-xl shadow p-6 mt-4">
      <h1 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?></h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <p><strong>Email:</strong> <?php echo htmlspecialchars($mentor['email']); ?></p>
          <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($mentor['phone'] ?? ''); ?></p>
          <p><strong>Université:</strong> <?php echo htmlspecialchars($mentor['university'] ?? ''); ?></p>
          <p><strong>Inscription:</strong> <?php echo date('d/m/Y', strtotime($mentor['created_at'])); ?></p>
        </div>
        <div>
          <p><strong>Sessions totales:</strong> <?php echo $mentor['total_sessions'] ?? 0; ?></p>
          <p><strong>Heures:</strong> <?php echo $mentor['total_hours'] ?? 0; ?>h</p>
          <p><strong>Note moyenne:</strong> <?php echo round($mentor['average_rating'] ?? 0,1); ?>/5</p>
          <p><strong>Vérifié:</strong> <?php echo $mentor['is_verified'] ? 'Oui' : 'Non'; ?></p>
          <p><strong>Actif:</strong> <?php echo $mentor['is_active'] ? 'Oui' : 'Non'; ?></p>
        </div>
      </div>

      <?php if (!empty($mentor['bio'])): ?>
      <div class="mt-4">
        <h3 class="font-medium">Bio</h3>
        <p class="text-sm text-gray-700 mt-1"><?php echo nl2br(htmlspecialchars($mentor['bio'])); ?></p>
      </div>
      <?php endif; ?>

      <div class="mt-6 flex gap-3">
        <a href="edit_mentor.php?id=<?php echo $mentor['id']; ?>" class="px-4 py-2 bg-green-500 text-white rounded">Modifier</a>
        <a href="mentor_sessions.php?id=<?php echo $mentor['id']; ?>" class="px-4 py-2 bg-blue-500 text-white rounded">Voir sessions</a>
      </div>
    </div>
  </div>
</body>
</html>
