<?php
// view/super_admin/users.php
// Gestion complète des utilisateurs
session_start();
require_once '../../config/config.php';
require_once '../../config/super_admin_check.php';

requireSuperAdmin();

$db = getDatabaseConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Filtres
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$verified_filter = isset($_GET['verified']) ? $_GET['verified'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = [];
$params = [];

if ($role_filter) {
    $where_conditions[] = "role = ?";
    $params[] = $role_filter;
}

if ($verified_filter !== '') {
    $where_conditions[] = "is_verified = ?";
    $params[] = $verified_filter;
}

if ($search) {
    $where_conditions[] = "(first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Compter le total
$count_sql = "SELECT COUNT(*) as total FROM users $where_clause";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_users = $count_stmt->fetch()['total'];
$total_pages = ceil($total_users / $limit);

// Récupérer les utilisateurs
$sql = "
    SELECT 
        u.*,
        vs.total_sessions,
        vs.total_hours,
        vs.average_rating
    FROM users u
    LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
    $where_clause
    ORDER BY u.created_at DESC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Actions en masse
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_users = $_POST['selected_users'] ?? [];
    
    if (!empty($selected_users)) {
        $placeholders = implode(',', array_fill(0, count($selected_users), '?'));
        
        switch ($action) {
            case 'verify':
                $sql = "UPDATE users SET is_verified = 1, email_verified_at = NOW() WHERE id IN ($placeholders)";
                break;
            case 'unverify':
                $sql = "UPDATE users SET is_verified = 0 WHERE id IN ($placeholders)";
                break;
            case 'activate':
                $sql = "UPDATE users SET is_active = 1 WHERE id IN ($placeholders)";
                break;
            case 'deactivate':
                $sql = "UPDATE users SET is_active = 0 WHERE id IN ($placeholders)";
                break;
            case 'delete':
                // Log avant suppression
                foreach ($selected_users as $user_id) {
                    logActivity($db, $_SESSION['user_id'], "Suppression de l'utilisateur ID $user_id");
                }
                $sql = "DELETE FROM users WHERE id IN ($placeholders)";
                break;
        }
        
        if (isset($sql)) {
            $stmt = $db->prepare($sql);
            $stmt->execute($selected_users);
            redirectWithMessage('users.php', 'success', count($selected_users) . ' utilisateur(s) mis à jour avec succès.');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
    .sidebar {
        transition: transform 0.3s ease;
    }

    @media (max-width: 768px) {
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            transform: translateX(-100%);
            z-index: 50;
        }

        .sidebar.open {
            transform: translateX(0);
        }
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar (inclure le même sidebar que dashboard) -->
        <?php include 'side.php'; ?>

        <!-- Mobile sidebar toggle -->
        <button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 bg-gray-900 text-white p-2 rounded-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6 md:p-8">
                <!-- Header -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des utilisateurs</h1>
                        <p class="text-gray-600 mt-1">Total: <?php echo number_format($total_users, 0); ?> utilisateurs
                        </p>
                    </div>
                    <a href="add_user.php"
                        class="mt-4 md:mt-0 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Nouvel utilisateur
                    </a>
                </div>

                <!-- Messages Flash -->
                <?php if (isset($_SESSION['success'])): ?>
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <?php 
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                </div>
                <?php endif; ?>

                <!-- Filtres et recherche -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
                            <select name="role"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Tous les rôles</option>
                                <option value="student" <?php echo $role_filter == 'student' ? 'selected' : ''; ?>>
                                    Étudiant</option>
                                <option value="mentor" <?php echo $role_filter == 'mentor' ? 'selected' : ''; ?>>Mentor
                                </option>
                                <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>Admin
                                </option>
                                <option value="super_admin"
                                    <?php echo $role_filter == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                            <select name="verified"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Tous</option>
                                <option value="1" <?php echo $verified_filter === '1' ? 'selected' : ''; ?>>Vérifié
                                </option>
                                <option value="0" <?php echo $verified_filter === '0' ? 'selected' : ''; ?>>Non vérifié
                                </option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                            <div class="flex">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                    placeholder="Nom, email..."
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="users.php"
                                    class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Actions en masse -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form id="bulk-action-form" method="POST" class="flex items-center space-x-4">
                        <select name="bulk_action"
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Actions en masse</option>
                            <option value="verify">Vérifier</option>
                            <option value="unverify">Dévérifier</option>
                            <option value="activate">Activer</option>
                            <option value="deactivate">Désactiver</option>
                            <option value="delete" class="text-red-600">Supprimer</option>
                        </select>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600"
                            onclick="return confirm('Confirmer l\'action sur les utilisateurs sélectionnés ?')">
                            Appliquer
                        </button>
                        <span id="selected-count" class="text-sm text-gray-600">0 utilisateur(s) sélectionné(s)</span>
                    </form>
                </div>

                <!-- Tableau des utilisateurs -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left">
                                        <input type="checkbox" id="select-all"
                                            class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Utilisateur</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Rôle</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Statut</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Université</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Statistiques</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Inscription</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($users as $user): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" name="selected_users[]"
                                            value="<?php echo $user['id']; ?>"
                                            class="user-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <?php if ($user['avatar']): ?>
                                                <img class="h-10 w-10 rounded-full"
                                                    src="<?php echo htmlspecialchars($user['avatar']); ?>" alt="">
                                                <?php else: ?>
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                    <i class="fas fa-user text-gray-500"></i>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars($user['email']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            <?php 
                                            switch($user['role']) {
                                                case 'super_admin':
                                                    echo 'bg-purple-100 text-purple-800';
                                                    break;
                                                case 'admin':
                                                    echo 'bg-red-100 text-red-800';
                                                    break;
                                                case 'mentor':
                                                    echo 'bg-green-100 text-green-800';
                                                    break;
                                                default:
                                                    echo 'bg-blue-100 text-blue-800';
                                            }
                                            ?>">
                                            <?php echo $user['role']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col space-y-1">
                                            <span
                                                class="px-2 py-1 text-xs rounded-full <?php echo $user['is_verified'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                                <?php echo $user['is_verified'] ? 'Vérifié' : 'Non vérifié'; ?>
                                            </span>
                                            <span
                                                class="px-2 py-1 text-xs rounded-full <?php echo $user['is_active'] ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800'; ?>">
                                                <?php echo $user['is_active'] ? 'Actif' : 'Inactif'; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($user['university'] ?? 'Non renseignée'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($user['role'] === 'mentor'): ?>
                                        <div class="text-sm">
                                            <div><?php echo $user['total_sessions'] ?? 0; ?> sessions</div>
                                            <div class="text-yellow-600">
                                                <?php echo round($user['average_rating'] ?? 0, 1); ?>/5
                                            </div>
                                        </div>
                                        <?php else: ?>
                                        <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="edit_user.php?id=<?php echo $user['id']; ?>"
                                                class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="view_user.php?id=<?php echo $user['id']; ?>"
                                                class="text-green-600 hover:text-green-900">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="delete_user.php?id=<?php echo $user['id']; ?>"
                                                class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Supprimer cet utilisateur ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                Page <?php echo $page; ?> sur <?php echo $total_pages; ?> (<?php echo $total_users; ?>
                                utilisateurs)
                            </div>
                            <div class="flex space-x-2">
                                <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page-1; ?>&role=<?php echo $role_filter; ?>&verified=<?php echo $verified_filter; ?>&search=<?php echo urlencode($search); ?>"
                                    class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                    Précédent
                                </a>
                                <?php endif; ?>

                                <?php
                                $start = max(1, $page - 2);
                                $end = min($total_pages, $page + 2);
                                for ($i = $start; $i <= $end; $i++):
                                ?>
                                <a href="?page=<?php echo $i; ?>&role=<?php echo $role_filter; ?>&verified=<?php echo $verified_filter; ?>&search=<?php echo urlencode($search); ?>"
                                    class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                    <?php echo $i; ?>
                                </a>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page+1; ?>&role=<?php echo $role_filter; ?>&verified=<?php echo $verified_filter; ?>&search=<?php echo urlencode($search); ?>"
                                    class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                    Suivant
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Select all checkboxes
    $('#select-all').change(function() {
        $('.user-checkbox').prop('checked', $(this).prop('checked'));
        updateSelectedCount();
    });

    // Update selected count
    $('.user-checkbox').change(function() {
        updateSelectedCount();
    });

    function updateSelectedCount() {
        var count = $('.user-checkbox:checked').length;
        $('#selected-count').text(count + ' utilisateur(s) sélectionné(s)');
    }

    // Handle bulk action form
    $('#bulk-action-form').submit(function(e) {
        var action = $('select[name="bulk_action"]').val();
        var selected = $('.user-checkbox:checked').length;

        if (!action) {
            e.preventDefault();
            alert('Veuillez sélectionner une action');
            return;
        }

        if (selected === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un utilisateur');
            return;
        }

        if (action === 'delete' && !confirm('Êtes-vous sûr de vouloir supprimer ' + selected +
                ' utilisateur(s) ?')) {
            e.preventDefault();
            return;
        }

        // Add selected users to form
        $('.user-checkbox:checked').each(function() {
            $('<input>').attr({
                type: 'hidden',
                name: 'selected_users[]',
                value: $(this).val()
            }).appendTo('#bulk-action-form');
        });
    });

    // Mobile sidebar toggle
    $('#sidebar-toggle').click(function() {
        $('#sidebar').toggleClass('open');
    });
    </script>
</body>

</html>