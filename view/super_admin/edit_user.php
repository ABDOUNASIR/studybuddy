<?php
// view/super_admin/edit_user.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) redirectWithMessage('users.php', 'error', 'Utilisateur invalide.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $role = sanitize($_POST['role'] ?? 'student');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $is_verified = isset($_POST['is_verified']) ? 1 : 0;

    $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, role = ?, is_active = ?, is_verified = ? WHERE id = ?");
    $stmt->execute([$first_name, $last_name, $email, $role, $is_active, $is_verified, $id]);

    logActivity($_SESSION['user_id'], 'user_updated', "Utilisateur #$id mis à jour");
    redirectWithMessage('users.php', 'success', 'Utilisateur mis à jour.');
}

$stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) redirectWithMessage('users.php', 'error', 'Utilisateur introuvable.');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Modifier utilisateur - Super Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="p-6 max-w-3xl mx-auto">
    <a href="users.php" class="text-sm text-gray-600 hover:underline">← Retour</a>
    <div class="bg-white rounded-xl shadow p-6 mt-4">
      <h1 class="text-xl font-bold mb-4">Modifier <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h1>
      <form method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" class="p-2 border rounded" placeholder="Prénom">
          <input name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" class="p-2 border rounded" placeholder="Nom">
          <input name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="p-2 border rounded" placeholder="Email">
          <select name="role" class="p-2 border rounded">
            <option value="student" <?php echo $user['role']=='student' ? 'selected' : ''; ?>>Étudiant</option>
            <option value="mentor" <?php echo $user['role']=='mentor' ? 'selected' : ''; ?>>Mentor</option>
            <option value="admin" <?php echo $user['role']=='admin' ? 'selected' : ''; ?>>Admin</option>
            <option value="super_admin" <?php echo $user['role']=='super_admin' ? 'selected' : ''; ?>>Super Admin</option>
          </select>
          <label class="inline-flex items-center"><input type="checkbox" name="is_active" <?php echo $user['is_active'] ? 'checked' : ''; ?> class="mr-2">Actif</label>
          <label class="inline-flex items-center"><input type="checkbox" name="is_verified" <?php echo $user['is_verified'] ? 'checked' : ''; ?> class="mr-2">Vérifié</label>
        </div>

        <div class="mt-4">
          <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Enregistrer</button>
          <a href="users.php" class="ml-3 text-gray-600">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
