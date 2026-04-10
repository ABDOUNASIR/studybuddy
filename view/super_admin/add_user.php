<?php
// view/super_admin/add_user.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $role = sanitize($_POST['role'] ?? 'student');
    $password = $_POST['password'] ?? '';

    if (!$first_name || !$last_name || !$email || !$password) {
        redirectWithMessage('add_user.php', 'error', 'Tous les champs obligatoires doivent être remplis.');
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (first_name,last_name,email,role,password,created_at,is_active) VALUES (?, ?, ?, ?, ?, NOW(), 1)");
    $stmt->execute([$first_name, $last_name, $email, $role, $hashed]);
    $newId = $db->lastInsertId();

    logActivity($_SESSION['user_id'], 'user_created', "Utilisateur #$newId créé");
    redirectWithMessage('users.php', 'success', 'Utilisateur créé avec succès.');
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Ajouter utilisateur - Super Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="p-6 max-w-2xl mx-auto">
    <a href="users.php" class="text-sm text-gray-600 hover:underline">← Retour</a>
    <div class="bg-white rounded-xl shadow p-6 mt-4">
      <h1 class="text-xl font-bold mb-4">Nouvel utilisateur</h1>
      <form method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input name="first_name" placeholder="Prénom" class="p-2 border rounded" required>
          <input name="last_name" placeholder="Nom" class="p-2 border rounded" required>
          <input name="email" type="email" placeholder="Email" class="p-2 border rounded" required>
          <select name="role" class="p-2 border rounded">
            <option value="student">Étudiant</option>
            <option value="mentor">Mentor</option>
            <option value="admin">Admin</option>
            <option value="super_admin">Super Admin</option>
          </select>
          <input name="password" type="password" placeholder="Mot de passe" class="p-2 border rounded" required>
          <input name="password_confirm" type="password" placeholder="Confirmer mot de passe" class="p-2 border rounded" required>
        </div>
        <div class="mt-4">
          <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Créer</button>
          <a href="users.php" class="ml-3 text-gray-600">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
