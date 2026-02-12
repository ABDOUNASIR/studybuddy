<?php
// index.php - Page d'accueil dynamique
require_once 'config/config.php';

// Récupération des données depuis la base de données
$db = getDatabaseConnection();

// Statistiques globales
$stats = [
    'hours' => 0,
    'students' => 0,
    'mentors' => 0,
    'rating' => 4.8
];

// Compter les heures de bénévolat
$stmt = $db->query("SELECT COALESCE(SUM(total_hours), 0) as total_hours FROM volunteer_stats");
$stats['hours'] = $stmt->fetch()['total_hours'];

// Compter les étudiants aidés
$stmt = $db->query("SELECT COALESCE(SUM(total_students_helped), 0) as total_students FROM volunteer_stats");
$stats['students'] = $stmt->fetch()['total_students'];

// Compter les mentors vérifiés
$stmt = $db->query("SELECT COUNT(*) as total_mentors FROM users WHERE role = 'mentor' AND is_verified = 1 AND is_active = 1");
$stats['mentors'] = $stmt->fetch()['total_mentors'];

// Récupérer les mentors stars
$mentors = [];
$stmt = $db->prepare("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.avatar,
        u.university,
        u.bio,
        u.teaching_approach,
        vs.total_hours,
        vs.total_students_helped,
        vs.average_rating,
        GROUP_CONCAT(DISTINCT s.name) as subjects,
        GROUP_CONCAT(DISTINCT s.category) as categories
    FROM users u
    LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
    LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
    LEFT JOIN subjects s ON ms.subject_id = s.id
    WHERE u.role = 'mentor' 
        AND u.is_verified = 1 
        AND u.is_active = 1
    GROUP BY u.id
    ORDER BY vs.average_rating DESC, vs.total_sessions DESC
    LIMIT 3
");
$stmt->execute();
$mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les témoignages récents
$testimonials = [];
$stmt = $db->prepare("
    SELECT 
        r.rating,
        r.comment,
        r.created_at,
        u.first_name,
        u.last_name,
        u.avatar,
        s.name as subject_name,
        b.title as session_title
    FROM reviews r
    JOIN users u ON r.author_id = u.id
    JOIN bookings b ON r.booking_id = b.id
    JOIN subjects s ON b.subject_id = s.id
    WHERE r.is_approved = 1 
        AND r.author_role = 'student'
    ORDER BY r.created_at DESC
    LIMIT 3
");
$stmt->execute();
$testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les fonctionnalités depuis la base
$features = [];
$stmt = $db->query("
    SELECT * FROM system_settings 
    WHERE setting_key LIKE 'feature_%' 
    ORDER BY setting_key
");
$features = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Si pas de fonctionnalités en base, utiliser les défauts
if (empty($features)) {
    $features = [
        [
            'icon' => 'fa-euro-sign',
            'color' => 'green',
            'title' => '100% Gratuit',
            'description' => 'Aucun frais, jamais. L\'entraide étudiante basée sur le bénévolat et la solidarité.'
        ],
        [
            'icon' => 'fa-user-check',
            'color' => 'blue',
            'title' => 'Mentors Vérifiés',
            'description' => 'Tous nos mentors sont des étudiants expérimentés validés par notre équipe.'
        ],
        [
            'icon' => 'fa-bolt',
            'color' => 'purple',
            'title' => 'Aide Rapide',
            'description' => 'Trouvez de l\'aide en moins de 24h avec notre système de réservation simple.'
        ]
    ];
}

// Nombre total de sessions
$stmt = $db->query("SELECT COUNT(*) as total_sessions FROM bookings WHERE status = 'completed'");
$total_sessions = $stmt->fetch()['total_sessions'];

// Formater les statistiques
$stats['hours'] = number_format($stats['hours'], 0);
$stats['students'] = number_format($stats['students'], 0);
$stats['mentors'] = number_format($stats['mentors'], 0);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyBuddy - L'entraide étudiante, gratuite et solidaire</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
    .hero-gradient {
        background: linear-gradient(135deg, #10B981 0%, #3B82F6 50%, #8B5CF6 100%);
    }

    .section-padding {
        padding: 5rem 1rem;
    }

    @media (max-width: 768px) {
        .section-padding {
            padding: 3rem 1rem;
        }
    }

    .stats-card,
    .mentor-card,
    .testimonial-card {
        transition: all 0.3s ease;
    }

    .stats-card:hover,
    .mentor-card:hover {
        transform: translateY(-5px);
    }

    .mobile-menu {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    .mobile-menu.open {
        transform: translateX(0);
    }

    .badge-mentor {
        background: linear-gradient(45deg, #fbbf24, #f59e0b);
    }
    </style>
</head>

<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3">
                    <div class="bg-green-500 text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-lg sm:text-xl"></i>
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-lg sm:text-xl font-bold text-gray-800">StudyBuddy</span>
                        <div class="text-green-600 text-xs sm:text-sm font-medium">Entraide étudiante gratuite</div>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="#features"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">Fonctionnalités</a>
                    <a href="#how-it-works"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">Comment ça marche</a>
                    <a href="#mentors"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">Mentors</a>
                    <a href="#testimonials"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">Témoignages</a>
                    <?php if (isLoggedIn()): ?>
                    <a href="view/student_dashboard.php"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                    <a href="logout.php" class="text-red-600 hover:text-red-700 font-medium transition-colors">
                        <i class="fas fa-sign-out-alt mr-1"></i>Déconnexion
                    </a>
                    <?php else: ?>
                    <a href="view/auth/login.php"
                        class="text-gray-600 hover:text-green-600 font-medium transition-colors">Connexion</a>
                    <?php endif; ?>
                </div>

                <!-- Boutons CTA Desktop -->
                <div class="hidden lg:flex items-center space-x-4">
                    <a href="view/auth/register.php?role=student"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-600 transition-colors text-sm">
                        <i class="fas fa-search mr-2"></i>Trouver de l'aide
                    </a>
                    <a href="view/auth/register.php?role=mentor"
                        class="bg-blue-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors text-sm">
                        <i class="fas fa-hands-helping mr-2"></i>Devenir mentor
                    </a>
                </div>

                <!-- Menu Mobile Button -->
                <button id="mobile-menu-button" class="lg:hidden text-gray-600 p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Menu Mobile Overlay -->
        <div id="mobile-menu" class="mobile-menu lg:hidden fixed inset-0 bg-white z-50">
            <div class="flex flex-col h-full">
                <!-- Header -->
                <div class="flex justify-between items-center p-4 border-b">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-500 text-white p-2 rounded-lg">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-800">StudyBuddy</span>
                    </div>
                    <button id="close-mobile-menu" class="text-gray-600 p-2">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Menu Items -->
                <div class="flex-1 p-4 space-y-6">
                    <a href="#features"
                        class="block text-lg text-gray-600 hover:text-green-600 py-2">Fonctionnalités</a>
                    <a href="#how-it-works" class="block text-lg text-gray-600 hover:text-green-600 py-2">Comment ça
                        marche</a>
                    <a href="#mentors" class="block text-lg text-gray-600 hover:text-green-600 py-2">Mentors</a>
                    <a href="#testimonials"
                        class="block text-lg text-gray-600 hover:text-green-600 py-2">Témoignages</a>
                    <?php if (isLoggedIn()): ?>
                    <a href="view/dashboard.php" class="block text-lg text-gray-600 hover:text-green-600 py-2">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <a href="config/logout.php" class="block text-lg text-red-600 hover:text-red-700 py-2">
                        <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                    </a>
                    <?php else: ?>
                    <a href="view/auth/login.php"
                        class="block text-lg text-gray-600 hover:text-green-600 py-2">Connexion</a>
                    <?php endif; ?>
                </div>

                <!-- CTA Buttons Mobile -->
                <div class="p-4 border-t space-y-3">
                    <a href="view/auth/register.php?role=student"
                        class="block bg-green-500 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-600 transition-colors">
                        <i class="fas fa-search mr-2"></i>Trouver de l'aide
                    </a>
                    <a href="view/auth/register.php?role=mentor"
                        class="block bg-blue-500 text-white text-center py-3 rounded-lg font-semibold hover:bg-blue-600 transition-colors">
                        <i class="fas fa-hands-helping mr-2"></i>Devenir mentor
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white">
        <div class="container mx-auto px-4 py-16 md:py-24">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Badge -->
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-star text-yellow-300 mr-2 text-sm"></i>
                    <span class="text-sm font-semibold">Plateforme 100% gratuite - <?php echo $stats['students']; ?>+
                        étudiants</span>
                </div>

                <!-- Titre Principal -->
                <h1
                    class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight animate__animated animate__fadeInDown">
                    L'entraide étudiante,
                    <span class="text-yellow-300 block mt-2">gratuite et solidaire</span>
                </h1>

                <!-- Sous-titre -->
                <p
                    class="text-lg md:text-xl lg:text-2xl mb-8 text-blue-100 leading-relaxed max-w-3xl mx-auto animate__animated animate__fadeInUp">
                    Des étudiants expérimentés vous aident bénévolement dans vos études.
                    Trouvez l'aide dont vous avez besoin, quand vous en avez besoin.
                </p>

                <!-- Boutons CTA -->
                <div
                    class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6 mb-12 animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="view/auth/register.php?role=student"
                        class="w-full sm:w-auto bg-white text-green-600 px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg hover:bg-gray-100 transition-all shadow-2xl transform hover:scale-105 text-center">
                        <i class="fas fa-rocket mr-3"></i>Commencer gratuitement
                    </a>
                    <a href="#how-it-works"
                        class="w-full sm:w-auto border-2 border-white text-white px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg hover:bg-white/10 transition-all text-center">
                        <i class="fas fa-play-circle mr-3"></i>Voir comment ça marche
                    </a>
                </div>

                <!-- Statistiques -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 max-w-2xl mx-auto">
                    <div class="text-center animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-300"><?php echo $stats['hours']; ?>+
                        </div>
                        <div class="text-blue-100 text-sm md:text-base">Heures de bénévolat</div>
                    </div>
                    <div class="text-center animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-300"><?php echo $stats['students']; ?>+
                        </div>
                        <div class="text-blue-100 text-sm md:text-base">Étudiants aidés</div>
                    </div>
                    <div class="text-center animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-300"><?php echo $stats['mentors']; ?>+
                        </div>
                        <div class="text-blue-100 text-sm md:text-base">Mentors bénévoles</div>
                    </div>
                    <div class="text-center animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-300"><?php echo $stats['rating']; ?>/5
                        </div>
                        <div class="text-blue-100 text-sm md:text-base">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 md:mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Pourquoi choisir StudyBuddy ?</h2>
                <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto">
                    Une plateforme conçue spécifiquement pour l'entraide étudiante, sans frais cachés.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 max-w-6xl mx-auto">
                <?php foreach ($features as $index => $feature): ?>
                <div class="bg-gray-50 rounded-2xl p-6 md:p-8 text-center stats-card border border-gray-200 animate__animated"
                    data-animate="fadeInUp">
                    <div
                        class="bg-<?php echo $feature['color'] ?? 'green'; ?>-100 w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6">
                        <i
                            class="fas <?php echo $feature['icon'] ?? 'fa-check'; ?> text-<?php echo $feature['color'] ?? 'green'; ?>-600 text-xl md:text-2xl"></i>
                    </div>
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3 md:mb-4">
                        <?php echo htmlspecialchars($feature['title']); ?></h3>
                    <p class="text-gray-600 text-sm md:text-base">
                        <?php echo htmlspecialchars($feature['description']); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 md:mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Comment ça marche ?</h2>
                <p class="text-lg md:text-xl text-gray-600">En 3 étapes simples, obtenez l'aide dont vous avez besoin.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 max-w-5xl mx-auto">
                <!-- Step 1 -->
                <div class="text-center animate__animated" data-animate="fadeInLeft">
                    <div
                        class="bg-green-500 text-white w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6 text-lg md:text-xl font-bold">
                        1
                    </div>
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3 md:mb-4">Inscrivez-vous</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">
                        Créez votre compte étudiant en 2 minutes. C'est entièrement gratuit.
                    </p>
                    <div class="text-green-500">
                        <i class="fas fa-user-plus text-2xl md:text-3xl"></i>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="text-center animate__animated" data-animate="fadeInUp">
                    <div
                        class="bg-blue-500 text-white w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6 text-lg md:text-xl font-bold">
                        2
                    </div>
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3 md:mb-4">Trouvez un mentor</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">
                        Recherchez par matière, disponibilité ou note. Consultez les profils détaillés.
                    </p>
                    <div class="text-blue-500">
                        <i class="fas fa-search text-2xl md:text-3xl"></i>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="text-center animate__animated" data-animate="fadeInRight">
                    <div
                        class="bg-purple-500 text-white w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6 text-lg md:text-xl font-bold">
                        3
                    </div>
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-3 md:mb-4">Réservez une session</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">
                        Choisissez un créneau et réservez. Rejoignez la session via visioconférence.
                    </p>
                    <div class="text-purple-500">
                        <i class="fas fa-video text-2xl md:text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- CTA Middle -->
            <div class="text-center mt-12 animate__animated" data-animate="fadeInUp">
                <a href="view/auth/register.php?role=student"
                    class="inline-flex items-center bg-green-500 text-white px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg hover:bg-green-600 transition-all shadow-lg">
                    <i class="fas fa-play mr-3"></i>Commencer maintenant
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Mentors Section -->
    <section id="mentors" class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 md:mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Nos mentors stars</h2>
                <p class="text-lg md:text-xl text-gray-600">Des étudiants expérimentés prêts à vous aider bénévolement
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 max-w-7xl mx-auto">
                <?php if (empty($mentors)): ?>
                <!-- Fallback si pas de mentors -->
                <div class="col-span-3 text-center py-12">
                    <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Aucun mentor disponible pour le moment.</p>
                    <p class="text-gray-500">Soyez le premier à rejoindre notre programme de mentorat !</p>
                    <a href="view/auth/register.php?role=mentor"
                        class="inline-block mt-4 bg-blue-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 transition-colors">
                        Devenir mentor
                    </a>
                </div>
                <?php else: ?>
                <?php foreach ($mentors as $mentor): 
                        $subjects = explode(',', $mentor['subjects'] ?? '');
                        $categories = explode(',', $mentor['categories'] ?? '');
                        $avatar = $mentor['avatar'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($mentor['first_name'] . '+' . $mentor['last_name']) . '&size=100&background=10B981&color=fff';
                        $rating = round($mentor['average_rating'] ?? 4.5, 1);
                        $fullStars = floor($rating);
                        $halfStar = ($rating - $fullStars) >= 0.5;
                    ?>
                <div class="bg-white rounded-xl md:rounded-2xl shadow-lg p-4 md:p-6 mentor-card border border-gray-100 animate__animated"
                    data-animate="fadeInUp">
                    <div class="flex items-center mb-4">
                        <img src="<?php echo htmlspecialchars($avatar); ?>"
                            alt="<?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?>"
                            class="w-12 h-12 md:w-16 md:h-16 rounded-full object-cover">
                        <div class="ml-3 md:ml-4">
                            <h3 class="font-bold text-gray-800 text-sm md:text-base">
                                <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?>
                            </h3>
                            <p class="text-gray-600 text-xs md:text-sm">
                                <?php echo htmlspecialchars($mentor['university'] ?? 'Étudiant'); ?>
                            </p>
                            <div class="flex items-center mt-1">
                                <div class="text-yellow-400 text-xs md:text-sm">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <?php if ($i <= $fullStars): ?>
                                    <i class="fas fa-star"></i>
                                    <?php elseif ($i == $fullStars + 1 && $halfStar): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                    <?php else: ?>
                                    <i class="far fa-star"></i>
                                    <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-600 text-xs md:text-sm ml-2"><?php echo $rating; ?>/5</span>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 md:mb-4 flex flex-wrap gap-1">
                        <?php 
                            $subject_colors = ['green', 'blue', 'purple', 'orange', 'red', 'indigo'];
                            $color_index = 0;
                            foreach (array_slice($subjects, 0, 3) as $subject): 
                                $color = $subject_colors[$color_index % count($subject_colors)];
                            ?>
                        <span
                            class="bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-800 text-xs px-2 py-1 rounded">
                            <?php echo htmlspecialchars(trim($subject)); ?>
                        </span>
                        <?php 
                                $color_index++;
                            endforeach; 
                            ?>
                    </div>
                    <div class="flex justify-between text-xs md:text-sm text-gray-600 mb-3 md:mb-4">
                        <div>
                            <i class="fas fa-clock text-green-500 mr-1"></i>
                            <span><?php echo number_format($mentor['total_hours'] ?? 0); ?>h bénévolat</span>
                        </div>
                        <div>
                            <i class="fas fa-users text-blue-500 mr-1"></i>
                            <span><?php echo $mentor['total_students_helped'] ?? 0; ?> aidés</span>
                        </div>
                    </div>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4 line-clamp-2">
                        <?php echo htmlspecialchars($mentor['teaching_approach'] ?? $mentor['bio'] ?? 'Passionné par le partage des connaissances.'); ?>
                    </p>
                    <a href="view/profil?mentor_profil=<?php echo $mentor['id']; ?>"
                        class="w-full bg-green-500 text-white py-2 md:py-3 rounded-lg hover:bg-green-600 transition-colors font-semibold text-sm md:text-base inline-block text-center">
                        <i class="fas fa-calendar-plus mr-2"></i>Réserver
                    </a>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="text-center mt-8 md:mt-12">
                <a href="view/mentors.php"
                    class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors text-sm md:text-base">
                    Voir tous les mentors <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section-padding bg-gray-900 text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 md:mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Ce que disent nos étudiants</h2>
                <p class="text-lg md:text-xl text-gray-300">Découvrez les expériences de ceux qui ont trouvé l'aide
                    qu'il leur fallait</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 max-w-7xl mx-auto">
                <?php if (empty($testimonials)): ?>
                <!-- Témoignages par défaut -->
                <div class="col-span-3 text-center py-12">
                    <i class="fas fa-comments text-6xl text-gray-600 mb-4"></i>
                    <p class="text-gray-400 text-lg">Soyez le premier à laisser un témoignage !</p>
                </div>
                <?php else: ?>
                <?php foreach ($testimonials as $testimonial): 
                        $avatar = $testimonial['avatar'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($testimonial['first_name'] . '+' . $testimonial['last_name']) . '&size=50&background=4B5563&color=fff';
                    ?>
                <div class="bg-gray-800 rounded-xl md:rounded-2xl p-4 md:p-6 testimonial-card animate__animated"
                    data-animate="fadeInUp">
                    <div class="flex items-center mb-3 md:mb-4">
                        <div class="text-yellow-400 text-lg md:text-xl">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div class="text-yellow-400 ml-2 text-sm md:text-base">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php if ($i <= $testimonial['rating']): ?>
                            <i class="fas fa-star"></i>
                            <?php else: ?>
                            <i class="far fa-star"></i>
                            <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-gray-300 text-sm md:text-base mb-3 md:mb-4 line-clamp-4">
                        "<?php echo htmlspecialchars($testimonial['comment']); ?>"
                    </p>
                    <div class="flex items-center">
                        <img src="<?php echo htmlspecialchars($avatar); ?>"
                            alt="<?php echo htmlspecialchars($testimonial['first_name']); ?>"
                            class="w-8 h-8 md:w-10 md:h-10 rounded-full">
                        <div class="ml-3">
                            <div class="font-semibold text-sm md:text-base">
                                <?php echo htmlspecialchars($testimonial['first_name'] . ' ' . substr($testimonial['last_name'], 0, 1) . '.'); ?>
                            </div>
                            <div class="text-gray-400 text-xs md:text-sm">
                                <?php echo htmlspecialchars($testimonial['subject_name']); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="py-12 md:py-20 bg-green-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl md:text-4xl font-bold mb-4 md:mb-6 animate__animated" data-animate="fadeInDown">
                Prêt à trouver l'aide dont vous avez besoin ?
            </h2>
            <p class="text-base md:text-xl mb-6 md:mb-8 text-green-100 max-w-2xl mx-auto animate__animated"
                data-animate="fadeInUp">
                Rejoignez plus de <?php echo $stats['students']; ?> étudiants qui bénéficient déjà de l'entraide
                gratuite sur StudyBuddy.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6 animate__animated"
                data-animate="fadeInUp">
                <a href="view/auth/register.php?role=student"
                    class="w-full sm:w-auto bg-white text-green-600 px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg hover:bg-gray-100 transition-all shadow-2xl text-center">
                    <i class="fas fa-user-graduate mr-3"></i>Je cherche de l'aide
                </a>
                <a href="view/auth/register.php?role=mentor"
                    class="w-full sm:w-auto bg-yellow-500 text-white px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg hover:bg-yellow-600 transition-all shadow-2xl text-center">
                    <i class="fas fa-hands-helping mr-3"></i>Je veux aider
                </a>
            </div>
            <p class="mt-4 md:mt-6 text-green-200 text-sm md:text-base animate__animated" data-animate="fadeInUp">
                <i class="fas fa-lock mr-2"></i>100% gratuit • Aucune carte bancaire requise
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 md:py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8">
                <!-- Logo and Description -->
                <div class="md:col-span-2">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-500 text-white p-2 rounded-lg mr-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <span class="text-lg md:text-xl font-bold">StudyBuddy</span>
                            <div class="text-green-400 text-xs md:text-sm">Entraide étudiante gratuite</div>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-4 text-sm md:text-base max-w-md">
                        StudyBuddy connecte les étudiants qui ont besoin d'aide avec des étudiants expérimentés prêts à
                        partager leurs connaissances bénévolement.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="font-bold text-base md:text-lg mb-3 md:mb-4">Liens rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="/"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Accueil</a>
                        </li>
                        <li><a href="#features"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Fonctionnalités</a>
                        </li>
                        <li><a href="#mentors"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Mentors</a>
                        </li>
                        <li><a href="view/mentors_list.php"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Trouver un
                                mentor</a></li>
                        <li><a href="view/contact.php"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h3 class="font-bold text-base md:text-lg mb-3 md:mb-4">Légal</h3>
                    <ul class="space-y-2">
                        <li><a href="view/legal/terms.php"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Mentions
                                légales</a></li>
                        <li><a href="view/legal/privacy.php"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Politique
                                de confidentialité</a></li>
                        <li><a href="view/legal/cgu.php"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">CGU</a>
                        </li>
                        <li><a href="view/legal/cookies.php"
                                class="text-gray-400 hover:text-white transition-colors text-sm md:text-base">Cookies</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="border-t border-gray-700 mt-6 md:mt-8 pt-6 md:pt-8 text-center text-gray-400 text-sm md:text-base">
                <p>&copy; <?php echo date('Y'); ?> StudyBuddy. Tous droits réservés. Plateforme d'entraide étudiante
                    100% gratuite.</p>
                <p class="mt-2 text-xs">Version
                    <?php echo APP_ENV === 'development' ? 'Développement' : 'Production'; ?></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
    $(document).ready(function() {
        // Mobile Menu Toggle
        $('#mobile-menu-button').click(function() {
            $('#mobile-menu').addClass('open');
            $('body').css('overflow', 'hidden');
        });

        $('#close-mobile-menu').click(function() {
            $('#mobile-menu').removeClass('open');
            $('body').css('overflow', 'auto');
        });

        // Close mobile menu when clicking on links
        $('#mobile-menu a').click(function() {
            $('#mobile-menu').removeClass('open');
            $('body').css('overflow', 'auto');
        });

        // Smooth Scroll
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });

        // Animation on scroll
        function animateOnScroll() {
            $('[data-animate]').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();
                var threshold = 150;

                if (elementBottom > viewportTop + threshold && elementTop < viewportBottom -
                    threshold) {
                    var animation = $(this).data('animate');
                    $(this).addClass('animate__animated animate__' + animation);
                    // Ne pas répéter l'animation
                    $(this).removeAttr('data-animate');
                }
            });
        }

        // Initial check
        setTimeout(function() {
            animateOnScroll();
        }, 300);

        // Check on scroll
        $(window).on('scroll', function() {
            animateOnScroll();
        });

        // Mentor card hover effects
        $('.mentor-card').hover(
            function() {
                $(this).addClass('shadow-xl');
            },
            function() {
                $(this).removeClass('shadow-xl');
            }
        );

        // Handle window resize
        $(window).on('resize', function() {
            if ($(window).width() > 1024) {
                $('#mobile-menu').removeClass('open');
                $('body').css('overflow', 'auto');
            }
        });

        // Load more mentors with AJAX
        let mentorPage = 1;
        $('#load-more-mentors').click(function() {
            mentorPage++;
            $.ajax({
                url: 'ajax/load_mentors.php',
                method: 'POST',
                data: {
                    page: mentorPage
                },
                success: function(response) {
                    if (response.trim()) {
                        $('.mentors-grid').append(response);
                    } else {
                        $('#load-more-mentors').hide();
                    }
                }
            });
        });

        // Newsletter subscription
        $('#newsletter-form').submit(function(e) {
            e.preventDefault();
            var email = $('#newsletter-email').val();

            $.ajax({
                url: 'ajax/newsletter_subscribe.php',
                method: 'POST',
                data: {
                    email: email
                },
                success: function(response) {
                    $('#newsletter-message').html(
                        '<div class="text-green-500">Merci de votre inscription !</div>'
                    );
                    $('#newsletter-email').val('');
                },
                error: function() {
                    $('#newsletter-message').html(
                        '<div class="text-red-500">Une erreur est survenue.</div>');
                }
            });
        });
    });
    </script>

    <!-- Script pour les statistiques en temps réel -->
    <script>
    // Mise à jour des statistiques en temps réel (toutes les 30 secondes)
    setInterval(function() {
        $.ajax({
            url: 'ajax/get_stats.php',
            method: 'GET',
            success: function(stats) {
                $('#stats-hours').text(stats.hours + '+');
                $('#stats-students').text(stats.students + '+');
                $('#stats-mentors').text(stats.mentors + '+');
            }
        });
    }, 30000);
    </script>
</body>

</html>