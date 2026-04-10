<?php
// view/super_admin/edit_mentor.php
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';
requireSuperAdmin();
$db = getDatabaseConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) redirectWithMessage('mentors.php', 'error', 'Mentor invalide.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $university = sanitize($_POST['university'] ?? '');
    $field = sanitize($_POST['field_of_study'] ?? '');
    $is_verified = isset($_POST['is_verified']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, university = ?, field_of_study = ?, is_verified = ?, is_active = ? WHERE id = ? AND role = 'mentor'");
    $stmt->execute([$first_name, $last_name, $email, $university, $field, $is_verified, $is_active, $id]);

    redirectWithMessage('mentors.php', 'success', 'Mentor mis à jour.');
}

$stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND role = 'mentor' LIMIT 1");
$stmt->execute([$id]);
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$mentor) redirectWithMessage('mentors.php', 'error', 'Mentor introuvable.');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Modifier mentor - Super Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <div class="p-6 max-w-3xl mx-auto">
    <a href="mentors.php" class="text-sm text-gray-600 hover:underline">← Retour</a>
    <div class="bg-white rounded-xl shadow p-6 mt-4">
      <h1 class="text-xl font-bold mb-4">Modifier <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?></h1>
      <form method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input name="first_name" value="<?php echo htmlspecialchars($mentor['first_name']); ?>" class="p-2 border rounded" placeholder="Prénom">
          <input name="last_name" value="<?php echo htmlspecialchars($mentor['last_name']); ?>" class="p-2 border rounded" placeholder="Nom">
          <input name="email" value="<?php echo htmlspecialchars($mentor['email']); ?>" class="p-2 border rounded" placeholder="Email">
          <input name="university" value="<?php echo htmlspecialchars($mentor['university']); ?>" class="p-2 border rounded" placeholder="Université">
          <input name="field_of_study" value="<?php echo htmlspecialchars($mentor['field_of_study']); ?>" class="p-2 border rounded" placeholder="Filière">
        </div>

        <div class="mt-4 flex items-center gap-4">
          <label class="inline-flex items-center"><input type="checkbox" name="is_verified" <?php echo $mentor['is_verified'] ? 'checked' : ''; ?> class="mr-2">Vérifié</label>
          <label class="inline-flex items-center"><input type="checkbox" name="is_active" <?php echo $mentor['is_active'] ? 'checked' : ''; ?> class="mr-2">Actif</label>
        </div>

        <div class="mt-6">
          <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Enregistrer</button>
          <a href="mentors.php" class="ml-3 text-gray-600">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
