<?php
// view/super_admin/view_user.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) redirectWithMessage('users.php', 'error', 'Utilisateur invalide.');

$stmt = $db->prepare("SELECT u.*, vs.total_sessions, vs.total_hours, vs.average_rating FROM users u LEFT JOIN volunteer_stats vs ON u.id = vs.user_id WHERE u.id = ? LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) redirectWithMessage('users.php', 'error', 'Utilisateur introuvable.');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Voir utilisateur - Super Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="p-6 max-w-4xl mx-auto">
    <a href="users.php" class="text-sm text-gray-600 hover:underline">← Retour</a>

    <div class="bg-white rounded-xl shadow p-6 mt-4">
      <h1 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
          <p><strong>Rôle:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
          <p><strong>Inscription:</strong> <?php echo date('d/m/Y', strtotime($user['created_at'])); ?></p>
        </div>
        <div>
          <p><strong>Vérifié:</strong> <?php echo $user['is_verified'] ? 'Oui' : 'Non'; ?></p>
          <p><strong>Actif:</strong> <?php echo $user['is_active'] ? 'Oui' : 'Non'; ?></p>
          <p><strong>Note (mentor):</strong> <?php echo round($user['average_rating'] ?? 0,1); ?>/5</p>
        </div>
      </div>

      <div class="mt-6">
        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="px-4 py-2 bg-green-500 text-white rounded">Modifier</a>
        <a href="users.php" class="ml-3 text-gray-600">Fermer</a>
      </div>
    </div>
  </div>
</body>
</html>
