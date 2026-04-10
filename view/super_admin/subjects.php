<?php
// view/super_admin/subjects.php
// Gestion complète des matières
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
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$active_filter = isset($_GET['active']) ? $_GET['active'] : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Construction de la requête
$where_conditions = [];
$params = [];

if ($category_filter) {
    $where_conditions[] = "category = ?";
    $params[] = $category_filter;
}

if ($active_filter !== '') {
    $where_conditions[] = "is_active = ?";
    $params[] = $active_filter;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Compter le total des matières
$count_sql = "SELECT COUNT(*) as total FROM subjects $where_clause";
$count_stmt = $db->prepare($count_sql);
$count_stmt->execute($params);
$total_subjects = $count_stmt->fetch()['total'] ?? 0;
$total_pages = ceil($total_subjects / $limit);

// Récupérer les matières
$sql = "
    SELECT 
        s.id,
        s.name,
        s.category,
        s.description,
        s.icon,
        s.is_active,
        s.created_at,
        
        -- Nombre de mentors pour cette matière
        COUNT(DISTINCT ms.user_id) as mentors_count,
        
        -- Nombre de sessions complétées
        COUNT(DISTINCT CASE WHEN b.status = 'completed' THEN b.id END) as sessions_completed,
        
        -- Nombre de sessions totales
        COUNT(DISTINCT b.id) as sessions_total,
        
        -- Note moyenne
        COALESCE(AVG(r.rating), 0) as average_rating,
        
        -- Mentor le plus actif
        (
            SELECT CONCAT(u.first_name, ' ', u.last_name)
            FROM mentor_subjects ms2
            JOIN users u ON ms2.user_id = u.id
            WHERE ms2.subject_id = s.id AND u.is_verified = 1
            ORDER BY ms2.years_experience DESC
            LIMIT 1
        ) as top_mentor,
        
        -- Nombre de mentors vérifiés
        COUNT(DISTINCT CASE WHEN ms.is_verified = 1 THEN ms.user_id END) as verified_mentors
        
    FROM subjects s
    LEFT JOIN mentor_subjects ms ON s.id = ms.subject_id
    LEFT JOIN bookings b ON s.id = b.subject_id
    LEFT JOIN reviews r ON b.id = r.booking_id
    $where_clause
    GROUP BY s.id
    ORDER BY s.name ASC
    LIMIT ? OFFSET ?
";

$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer toutes les catégories pour les statistiques
$categories = [
    'sciences' => 'Sciences',
    'lettres' => 'Lettres',
    'langues' => 'Langues',
    'sante' => 'Santé',
    'droit' => 'Droit',
    'economie' => 'Économie',
    'informatique' => 'Informatique',
    'autres' => 'Autres'
];

// Statistiques globales
$stats = [];

// Total matières
$stmt = $db->query("SELECT COUNT(*) as total FROM subjects");
$stats['total'] = $stmt->fetch()['total'] ?? 0;

// Matières actives
$stmt = $db->query("SELECT COUNT(*) as total FROM subjects WHERE is_active = 1");
$stats['active'] = $stmt->fetch()['total'] ?? 0;

// Matières inactives
$stmt = $db->query("SELECT COUNT(*) as total FROM subjects WHERE is_active = 0");
$stats['inactive'] = $stmt->fetch()['total'] ?? 0;

// Total mentors (unique) par matière
$stmt = $db->query("SELECT COUNT(DISTINCT user_id) as total FROM mentor_subjects");
$stats['total_mentors'] = $stmt->fetch()['total'] ?? 0;

// Total sessions par matière
$stmt = $db->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'completed'");
$stats['total_sessions'] = $stmt->fetch()['total'] ?? 0;

// Note moyenne globale
$stmt = $db->query("SELECT COALESCE(AVG(rating), 0) as avg FROM reviews WHERE is_approved = 1");
$stats['avg_rating'] = round($stmt->fetch()['avg'] ?? 0, 1);

// Distribution par catégorie
$stmt = $db->query("
    SELECT category, COUNT(*) as count 
    FROM subjects 
    GROUP BY category 
    ORDER BY count DESC
");
$category_distribution = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top 5 matières par nombre de mentors
$stmt = $db->query("
    SELECT s.name, COUNT(ms.user_id) as mentors_count
    FROM subjects s
    JOIN mentor_subjects ms ON s.id = ms.subject_id
    WHERE s.is_active = 1
    GROUP BY s.id, s.name
    ORDER BY mentors_count DESC
    LIMIT 5
");
$top_subjects_mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Top 5 matières par nombre de sessions
$stmt = $db->query("
    SELECT s.name, COUNT(b.id) as sessions_count
    FROM subjects s
    JOIN bookings b ON s.id = b.subject_id
    WHERE b.status = 'completed'
    GROUP BY s.id, s.name
    ORDER BY sessions_count DESC
    LIMIT 5
");
$top_subjects_sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Actions CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ajouter une matière
    if (isset($_POST['add_subject'])) {
        $name = sanitize($_POST['name']);
        $category = sanitize($_POST['category']);
        $description = sanitize($_POST['description']);
        $icon = sanitize($_POST['icon']);
        
        $stmt = $db->prepare("
            INSERT INTO subjects (name, category, description, icon, is_active, created_at)
            VALUES (?, ?, ?, ?, 1, NOW())
        ");
        
        if ($stmt->execute([$name, $category, $description, $icon])) {
            logActivity($_SESSION['user_id'], 'subject_added', "Matière ajoutée: $name", $_SERVER['REMOTE_ADDR']);
            redirectWithMessage('subjects.php', 'success', 'Matière ajoutée avec succès.');
        } else {
            redirectWithMessage('subjects.php', 'error', 'Erreur lors de l\'ajout de la matière.');
        }
    }
    
    // Modifier une matière
    if (isset($_POST['edit_subject'])) {
        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name']);
        $category = sanitize($_POST['category']);
        $description = sanitize($_POST['description']);
        $icon = sanitize($_POST['icon']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $db->prepare("
            UPDATE subjects 
            SET name = ?, category = ?, description = ?, icon = ?, is_active = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        if ($stmt->execute([$name, $category, $description, $icon, $is_active, $id])) {
            logActivity($_SESSION['user_id'], 'subject_updated', "Matière modifiée: $name", $_SERVER['REMOTE_ADDR']);
            redirectWithMessage('subjects.php', 'success', 'Matière modifiée avec succès.');
        } else {
            redirectWithMessage('subjects.php', 'error', 'Erreur lors de la modification.');
        }
    }
    
    // Actions en masse
    if (isset($_POST['bulk_action'])) {
        $action = $_POST['bulk_action'];
        $selected_subjects = $_POST['selected_subjects'] ?? [];
        
        if (!empty($selected_subjects)) {
            $placeholders = implode(',', array_fill(0, count($selected_subjects), '?'));
            
            switch ($action) {
                case 'activate':
                    $sql = "UPDATE subjects SET is_active = 1 WHERE id IN ($placeholders)";
                    break;
                case 'deactivate':
                    $sql = "UPDATE subjects SET is_active = 0 WHERE id IN ($placeholders)";
                    break;
                case 'delete':
                    // Vérifier si des mentors ou sessions sont liés
                    $check = $db->prepare("
                        SELECT COUNT(*) as count FROM mentor_subjects WHERE subject_id IN ($placeholders)
                    ");
                    $check->execute($selected_subjects);
                    $mentor_count = $check->fetch()['count'] ?? 0;
                    
                    $check2 = $db->prepare("
                        SELECT COUNT(*) as count FROM bookings WHERE subject_id IN ($placeholders)
                    ");
                    $check2->execute($selected_subjects);
                    $session_count = $check2->fetch()['count'] ?? 0;
                    
                    if ($mentor_count > 0 || $session_count > 0) {
                        redirectWithMessage('subjects.php', 'error', 
                            "Impossible de supprimer : $mentor_count mentor(s) et $session_count session(s) sont liés à ces matières.");
                    }
                    
                    $sql = "DELETE FROM subjects WHERE id IN ($placeholders)";
                    break;
            }
            
            if (isset($sql)) {
                $stmt = $db->prepare($sql);
                $stmt->execute($selected_subjects);
                
                logActivity($_SESSION['user_id'], 'bulk_subject_update', 
                           "Action '$action' sur " . count($selected_subjects) . " matières", 
                           $_SERVER['REMOTE_ADDR']);
                
                redirectWithMessage('subjects.php', 'success', count($selected_subjects) . ' matière(s) mise(s) à jour avec succès.');
            }
        }
    }
}

// Supprimer une matière (GET)
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Vérifier si des mentors ou sessions sont liés
    $check = $db->prepare("SELECT COUNT(*) as count FROM mentor_subjects WHERE subject_id = ?");
    $check->execute([$id]);
    $mentor_count = $check->fetch()['count'] ?? 0;
    
    $check2 = $db->prepare("SELECT COUNT(*) as count FROM bookings WHERE subject_id = ?");
    $check2->execute([$id]);
    $session_count = $check2->fetch()['count'] ?? 0;
    
    if ($mentor_count > 0 || $session_count > 0) {
        redirectWithMessage('subjects.php', 'error', 
            "Impossible de supprimer : $mentor_count mentor(s) et $session_count session(s) sont liés à cette matière.");
    }
    
    $stmt = $db->prepare("DELETE FROM subjects WHERE id = ?");
    if ($stmt->execute([$id])) {
        logActivity($_SESSION['user_id'], 'subject_deleted', "Matière #$id supprimée", $_SERVER['REMOTE_ADDR']);
        redirectWithMessage('subjects.php', 'success', 'Matière supprimée avec succès.');
    }
}

// Activer/Désactiver (GET)
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $db->prepare("SELECT is_active FROM subjects WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch()['is_active'] ?? 0;
    
    $new_status = $current ? 0 : 1;
    $stmt = $db->prepare("UPDATE subjects SET is_active = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    
    logActivity($_SESSION['user_id'], 'subject_toggled', "Matière #$id " . ($new_status ? 'activée' : 'désactivée'), $_SERVER['REMOTE_ADDR']);
    redirectWithMessage('subjects.php', 'success', 'Statut de la matière modifié avec succès.');
}

// Récupérer les icônes Font Awesome disponibles
$available_icons = [
    'fas fa-calculator' => 'Calculatrice',
    'fas fa-atom' => 'Atome',
    'fas fa-flask' => 'Flacon',
    'fas fa-laptop-code' => 'Ordinateur',
    'fas fa-book' => 'Livre',
    'fas fa-language' => 'Langue',
    'fas fa-chart-line' => 'Graphique',
    'fas fa-gavel' => 'Marteau',
    'fas fa-heartbeat' => 'Cœur',
    'fas fa-monument' => 'Monument',
    'fas fa-dna' => 'ADN',
    'fas fa-brain' => 'Cerveau',
    'fas fa-code' => 'Code',
    'fas fa-database' => 'Base de données',
    'fas fa-music' => 'Musique',
    'fas fa-paint-brush' => 'Peinture',
    'fas fa-camera' => 'Photo',
    'fas fa-basketball-ball' => 'Sport',
    'fas fa-flask' => 'Chimie',
    'fas fa-cogs' => 'Engrenages',
    'fas fa-balance-scale' => 'Balance',
    'fas fa-landmark' => 'Gouvernement',
    'fas fa-microscope' => 'Microscope',
    'fas fa-robot' => 'Robot',
    'fas fa-globe' => 'Monde',
    'fas fa-pencil-alt' => 'Crayon'
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des matières - Super Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min."></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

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

    .subject-card {
        transition: all 0.3s ease;
    }

    .subject-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .icon-preview {
        transition: all 0.3s ease;
    }

    .icon-preview:hover {
        transform: scale(1.2);
    }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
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
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Gestion des matières</h1>
                        <p class="text-gray-600 mt-1">Gérez les matières enseignées sur la plateforme</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex space-x-3">
                        <button onclick="openAddModal()"
                            class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Ajouter une matière
                        </button>
                    </div>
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

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Total matières</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['total'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Actives</p>
                                <h3 class="text-2xl font-bold text-green-600">
                                    <?php echo number_format($stats['active'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Inactives</p>
                                <h3 class="text-2xl font-bold text-red-600">
                                    <?php echo number_format($stats['inactive'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-red-100 p-3 rounded-lg">
                                <i class="fas fa-ban text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Mentors actifs</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['total_mentors'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fas fa-chalkboard-teacher text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Sessions complétées</p>
                                <h3 class="text-2xl font-bold text-gray-800">
                                    <?php echo number_format($stats['total_sessions'] ?? 0); ?></h3>
                            </div>
                            <div class="bg-indigo-100 p-3 rounded-lg">
                                <i class="fas fa-check-double text-indigo-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-500 text-xs">Note moyenne</p>
                                <h3 class="text-2xl font-bold text-yellow-600">
                                    <?php echo $stats['avg_rating'] ?? 0; ?>/5</h3>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-lg">
                                <i class="fas fa-star text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Distribution par catégorie</h2>
                        <div class="chart-container">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Top 5 matières par mentors</h2>
                        <div class="space-y-4">
                            <?php if (!empty($top_subjects_mentors)): ?>
                            <?php $max_mentors = $top_subjects_mentors[0]['mentors_count'] ?? 1; ?>
                            <?php foreach ($top_subjects_mentors as $subject): ?>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span
                                        class="text-gray-700"><?php echo htmlspecialchars($subject['name'] ?? ''); ?></span>
                                    <span
                                        class="font-semibold text-gray-900"><?php echo $subject['mentors_count'] ?? 0; ?>
                                        mentors</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full"
                                        style="width: <?php echo $max_mentors > 0 ? (($subject['mentors_count'] ?? 0) / $max_mentors) * 100 : 0; ?>%">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">Aucune donnée disponible</p>
                            <?php endif; ?>
                        </div>

                        <h2 class="text-lg font-bold text-gray-800 mt-6 mb-4">Top 5 matières par sessions</h2>
                        <div class="space-y-4">
                            <?php if (!empty($top_subjects_sessions)): ?>
                            <?php $max_sessions = $top_subjects_sessions[0]['sessions_count'] ?? 1; ?>
                            <?php foreach ($top_subjects_sessions as $subject): ?>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span
                                        class="text-gray-700"><?php echo htmlspecialchars($subject['name'] ?? ''); ?></span>
                                    <span
                                        class="font-semibold text-gray-900"><?php echo $subject['sessions_count'] ?? 0; ?>
                                        sessions</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full"
                                        style="width: <?php echo $max_sessions > 0 ? (($subject['sessions_count'] ?? 0) / $max_sessions) * 100 : 0; ?>%">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-4">Aucune donnée disponible</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form method="GET" id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                            <select name="category"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Toutes les catégories</option>
                                <?php foreach ($categories as $key => $label): ?>
                                <option value="<?php echo $key; ?>"
                                    <?php echo $category_filter == $key ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                            <select name="active"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">Tous</option>
                                <option value="1" <?php echo $active_filter === '1' ? 'selected' : ''; ?>>Actives
                                </option>
                                <option value="0" <?php echo $active_filter === '0' ? 'selected' : ''; ?>>Inactives
                                </option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                            <div class="flex">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                    placeholder="Nom, description..."
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded-r-lg hover:bg-green-600">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="subjects.php"
                                    class="ml-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Bulk Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <form id="bulk-action-form" method="POST" class="flex items-center space-x-4">
                        <select name="bulk_action"
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Actions en masse</option>
                            <option value="activate">✓ Activer</option>
                            <option value="deactivate">✗ Désactiver</option>
                            <option value="delete" class="text-red-600">🗑 Supprimer</option>
                        </select>
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors"
                            onclick="return confirmBulkAction()">
                            Appliquer
                        </button>
                        <span id="selected-count" class="text-sm text-gray-600">0 matière(s) sélectionnée(s)</span>
                    </form>
                </div>

                <!-- Subjects Grid/List -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php if (empty($subjects)): ?>
                    <div class="col-span-full bg-white rounded-xl shadow-sm p-12 text-center">
                        <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Aucune matière trouvée</h3>
                        <p class="text-gray-600">Modifiez vos filtres ou ajoutez une nouvelle matière.</p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($subjects as $subject): ?>
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden subject-card">
                        <div class="p-6">
                            <!-- En-tête -->
                            <div class="flex items-start justify-between">
                                <div class="flex items-center space-x-3">
                                    <!-- Checkbox -->
                                    <input type="checkbox" value="<?php echo $subject['id']; ?>"
                                        class="subject-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500">

                                    <!-- Icône -->
                                    <div
                                        class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-500 to-blue-500 flex items-center justify-center text-white">
                                        <i class="<?php echo $subject['icon'] ?? 'fas fa-book'; ?> text-xl"></i>
                                    </div>

                                    <!-- Nom et catégorie -->
                                    <div>
                                        <h3 class="font-bold text-gray-800">
                                            <?php echo htmlspecialchars($subject['name']); ?>
                                        </h3>
                                        <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full">
                                            <?php echo $categories[$subject['category']] ?? $subject['category']; ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Badge statut -->
                                <?php if ($subject['is_active']): ?>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                    <i class="fas fa-circle text-[8px] mr-1"></i>Actif
                                </span>
                                <?php else: ?>
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">
                                    <i class="fas fa-circle text-[8px] mr-1"></i>Inactif
                                </span>
                                <?php endif; ?>
                            </div>

                            <!-- Description -->
                            <?php if ($subject['description']): ?>
                            <p class="text-sm text-gray-600 mt-3 line-clamp-2">
                                <?php echo htmlspecialchars($subject['description']); ?>
                            </p>
                            <?php endif; ?>

                            <!-- Statistiques -->
                            <div class="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-gray-100">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-gray-800">
                                        <?php echo number_format($subject['mentors_count'] ?? 0); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Mentors</div>
                                    <?php if (($subject['verified_mentors'] ?? 0) > 0): ?>
                                    <div class="text-[10px] text-green-600">
                                        <?php echo $subject['verified_mentors']; ?> vérifiés
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-gray-800">
                                        <?php echo number_format($subject['sessions_completed'] ?? 0); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Sessions</div>
                                    <div class="text-[10px] text-yellow-600">
                                        ★ <?php echo round($subject['average_rating'] ?? 0, 1); ?>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="text-sm font-medium text-gray-800 truncate"
                                        title="<?php echo htmlspecialchars($subject['top_mentor'] ?? ''); ?>">
                                        <?php echo htmlspecialchars($subject['top_mentor'] ?? '—'); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Top mentor</div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-end space-x-2 mt-4 pt-4 border-t border-gray-100">
                                <button onclick="openEditModal(<?php echo $subject['id']; ?>, 
                                                '<?php echo addslashes($subject['name']); ?>', 
                                                '<?php echo $subject['category']; ?>', 
                                                '<?php echo addslashes($subject['description'] ?? ''); ?>', 
                                                '<?php echo $subject['icon'] ?? 'fas fa-book'; ?>', 
                                                <?php echo $subject['is_active'] ? 1 : 0; ?>)"
                                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                    title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?toggle=1&id=<?php echo $subject['id']; ?>"
                                    class="p-2 text-<?php echo $subject['is_active'] ? 'orange' : 'green'; ?>-600 hover:bg-<?php echo $subject['is_active'] ? 'orange' : 'green'; ?>-50 rounded-lg transition-colors"
                                    title="<?php echo $subject['is_active'] ? 'Désactiver' : 'Activer'; ?>">
                                    <i class="fas fa-<?php echo $subject['is_active'] ? 'ban' : 'check'; ?>"></i>
                                </a>
                                <a href="?delete=1&id=<?php echo $subject['id']; ?>"
                                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Supprimer"
                                    onclick="return confirm('⚠️ Supprimer définitivement cette matière ?\n\nCette action est irréversible et ne peut être effectuée que si aucun mentor ni session n\'est lié à cette matière.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-8 bg-white rounded-xl shadow-sm px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Page <span class="font-medium"><?php echo $page; ?></span> sur
                            <span class="font-medium"><?php echo $total_pages; ?></span>
                            (<?php echo number_format($total_subjects); ?> matières)
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&category=<?php echo $category_filter; ?>&active=<?php echo $active_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-1"></i>Précédent
                            </a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for ($i = $start; $i <= $end; $i++):
                            ?>
                            <a href="?page=<?php echo $i; ?>&category=<?php echo $category_filter; ?>&active=<?php echo $active_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 <?php echo $i == $page ? 'bg-green-500 text-white' : 'bg-white border border-gray-300 hover:bg-gray-50'; ?> rounded-md text-sm">
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&category=<?php echo $category_filter; ?>&active=<?php echo $active_filter; ?>&search=<?php echo urlencode($search); ?>"
                                class="px-3 py-1 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">
                                Suivant<i class="fas fa-chevron-right ml-1"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Ajout -->
    <div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Ajouter une matière</h3>
                <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST">
                <input type="hidden" name="add_subject" value="1">

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la matière *</label>
                        <input type="text" name="name" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                        <select name="category" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Sélectionnez</option>
                            <?php foreach ($categories as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Icône</label>
                        <select name="icon"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="fas fa-book">Sélectionnez une icône</option>
                            <?php foreach ($available_icons as $icon => $label): ?>
                            <option value="<?php echo $icon; ?>"
                                <?php echo $icon == 'fas fa-book' ? 'selected' : ''; ?>>
                                <?php echo $label; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Icône Font Awesome</p>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Description de la matière..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                        Ajouter la matière
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Modification -->
    <div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-lg bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Modifier la matière</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form method="POST">
                <input type="hidden" name="edit_subject" value="1">
                <input type="hidden" name="id" id="edit_id">

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la matière *</label>
                        <input type="text" name="name" id="edit_name" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                        <select name="category" id="edit_category" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Sélectionnez</option>
                            <?php foreach ($categories as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Icône</label>
                        <select name="icon" id="edit_icon"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="fas fa-book">Sélectionnez une icône</option>
                            <?php foreach ($available_icons as $icon => $label): ?>
                            <option value="<?php echo $icon; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="edit_description" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Description de la matière..."></textarea>
                    </div>

                    <div class="col-span-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" id="edit_is_active"
                                class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-700">Matière active</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        Modifier la matière
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Mobile sidebar toggle
        $('#sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Sélection multiple
        $('#select-all').change(function() {
            $('.subject-checkbox').prop('checked', $(this).prop('checked'));
            updateSelectedCount();
        });

        $('.subject-checkbox').change(function() {
            updateSelectedCount();
            updateSelectAll();
        });

        function updateSelectedCount() {
            var count = $('.subject-checkbox:checked').length;
            $('#selected-count').text(count + ' matière(s) sélectionnée(s)');
        }

        function updateSelectAll() {
            var allChecked = $('.subject-checkbox:checked').length === $('.subject-checkbox').length;
            $('#select-all').prop('checked', allChecked);
        }

        // Auto-submit filters
        $('select[name="category"], select[name="active"]').change(function() {
            $('#filterForm').submit();
        });

        // Graphique des catégories
        var ctx = document.getElementById('categoryChart');
        if (ctx) {
            ctx = ctx.getContext('2d');

            var categoryLabels = [];
            var categoryData = [];

            <?php foreach ($category_distribution as $cat): ?>
            categoryLabels.push('<?php echo $categories[$cat['category']] ?? $cat['category']; ?>');
            categoryData.push(<?php echo $cat['count']; ?>);
            <?php endforeach; ?>

            var colors = [
                '#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444',
                '#EC4899', '#14B8A6', '#6366F1', '#F97316', '#6B7280'
            ];

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryData,
                        backgroundColor: colors.slice(0, categoryData.length),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15
                            }
                        }
                    }
                }
            });
        }
    });

    // Modals
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function openEditModal(id, name, category, description, icon, isActive) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_category').value = category;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_icon').value = icon || 'fas fa-book';
        document.getElementById('edit_is_active').checked = isActive == 1;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Confirmation pour les actions en masse
    function confirmBulkAction() {
        var action = $('select[name="bulk_action"]').val();
        var count = $('.subject-checkbox:checked').length;

        if (!action) {
            alert('Veuillez sélectionner une action');
            return false;
        }

        if (count === 0) {
            alert('Veuillez sélectionner au moins une matière');
            return false;
        }

        if (action === 'delete') {
            return confirm('⚠️ Êtes-vous sûr de vouloir supprimer définitivement ' + count +
                ' matière(s) ?\n\nCette action est irréversible et ne peut être effectuée que si aucun mentor ni session n\'est lié à ces matières.'
            );
        }

        return confirm('Appliquer "' + action + '" à ' + count + ' matière(s) ?');
    }

    // Fermer les modals en cliquant dehors
    window.onclick = function(event) {
        var addModal = document.getElementById('addModal');
        var editModal = document.getElementById('editModal');
        if (event.target == addModal) {
            closeAddModal();
        }
        if (event.target == editModal) {
            closeEditModal();
        }
    }
    </script>
</body>

</html>