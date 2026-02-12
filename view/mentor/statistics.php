<?php include '../partials/headerMentor.php'; ?>

<div class="flex flex-col lg:flex-row flex-1 overflow-hidden">
    <?php include 'partials/sidebar.php'; ?>

    <main class="flex-1 lg:ml-0 w-full transition-all duration-300 overflow-y-auto h-screen">
        <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
            <!-- Header -->
            <div class="mb-6 sm:mb-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-4 sm:mb-6">
                    <div>
                        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2 flex items-center">
                            <i class="fas fa-chart-bar text-primary-500 mr-2 sm:mr-3 text-lg sm:text-xl"></i>
                            Mes Statistiques
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base md:text-lg">
                            Analysez votre performance et votre impact en tant que mentor
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 sm:space-x-3 w-full sm:w-auto">
                        <select class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg px-3 sm:px-4 py-2 text-gray-700 dark:text-gray-300 focus:ring-2 focus:ring-primary-500 text-sm sm:text-base w-full sm:w-auto">
                            <option>Ce mois</option>
                            <option>3 derniers mois</option>
                            <option>Cette année</option>
                            <option>Tout le temps</option>
                        </select>
                        <button class="bg-primary-500 text-white px-3 sm:px-4 py-2 rounded-lg hover:bg-primary-600 transition-colors font-semibold flex items-center justify-center space-x-1 sm:space-x-2 text-sm sm:text-base w-full sm:w-auto">
                            <i class="fas fa-download"></i>
                            <span>Exporter</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-xs sm:text-sm">Sessions totales</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-sessions">-</p>
                        </div>
                        <i class="fas fa-calendar-check text-lg sm:text-xl md:text-2xl text-blue-200"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-green-500 to-teal-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-xs sm:text-sm">Heures de bénévolat</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-hours">-</p>
                        </div>
                        <i class="fas fa-clock text-lg sm:text-xl md:text-2xl text-green-200"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-orange-500 to-red-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-xs sm:text-sm">Étudiants aidés</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-students">-</p>
                        </div>
                        <i class="fas fa-users text-lg sm:text-xl md:text-2xl text-orange-200"></i>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-xs sm:text-sm">Note moyenne</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-rating">-</p>
                        </div>
                        <i class="fas fa-star text-lg sm:text-xl md:text-2xl text-purple-200"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 md:gap-8 mb-6 sm:mb-8">
                <!-- Sessions Evolution Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Évolution des Sessions</h2>
                    </div>
                    <div class="h-60 sm:h-80 w-full">
                        <canvas id="sessionsChart"></canvas>
                    </div>
                </div>

                <!-- Subjects Distribution -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">Répartition par Matière</h2>
                    </div>
                    <div class="space-y-3 sm:space-y-4" id="subjectsContainer">
                        <!-- Injecté par JS -->
                        <div class="text-center text-gray-500 text-sm">Chargement...</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 mb-6 sm:mb-8">
                <!-- Ratings Distribution -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Distribution des Notes</h2>
                    <div class="space-y-3 sm:space-y-4" id="ratingsContainer">
                        <!-- Injecté par JS -->
                    </div>
                </div>

                <!-- Performance Metrics -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Indicateurs de Performance</h2>
                    <div class="space-y-4 sm:space-y-6">
                        <div>
                            <div class="flex justify-between items-center mb-1 sm:mb-2">
                                <span class="text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300">Taux de réponse</span>
                                <span class="text-xs sm:text-sm font-bold text-green-600 dark:text-green-400">98%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 sm:h-3">
                                <div class="bg-green-500 h-2 sm:h-3 rounded-full" style="width: 98%"></div>
                            </div>
                        </div>
                        <!-- Autres barres statiques pour l'instant -->
                    </div>
                </div>

                <!-- Recent Achievements -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Récompenses Récentes</h2>
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex items-center space-x-2 sm:space-x-3 p-2 sm:p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-yellow-100 dark:bg-yellow-800 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-trophy text-yellow-600 dark:text-yellow-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">Mentor du Mois</p>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">Décembre 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Comparison -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 md:gap-8 mb-6 sm:mb-8">
                <!-- Monthly Progress -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Progression Mensuelle</h2>
                    <div class="space-y-3 sm:space-y-4" id="monthlyProgressContainer">
                        <!-- Injecté par JS -->
                    </div>
                </div>

                <!-- Goals (Statique) -->
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Mes Objectifs</h2>
                    <div class="space-y-4 sm:space-y-6">
                        <div>
                            <div class="flex justify-between items-center mb-1 sm:mb-2">
                                <span class="text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300">Sessions mensuelles</span>
                                <span class="text-xs sm:text-sm font-bold text-gray-700 dark:text-gray-300">12/20</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 sm:h-3">
                                <div class="bg-blue-500 h-2 sm:h-3 rounded-full" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Feedback -->
            <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700 mb-6 sm:mb-8">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-4 sm:mb-6">Avis des Étudiants</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6" id="reviewsContainer">
                    <!-- Injecté par JS -->
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Footer -->
<?php include 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        const apiUrl = '../../model/mentor/api_stats.php';

        $.get(apiUrl, function(res) {
            if (res.success) {
                renderGlobalStats(res.global);
                renderSubjects(res.subjects);
                renderRatings(res.ratings);
                renderProgress(res.progress);
                renderReviews(res.reviews);
                initChart(); // Chart.js factice pour l'instant
            }
        });

        function renderGlobalStats(stats) {
            $('#stat-sessions').text(stats.total_sessions);
            $('#stat-hours').text(stats.total_hours + 'h');
            $('#stat-students').text(stats.students_helped);
            $('#stat-rating').text(stats.average_rating + '/5');
        }

        function renderSubjects(subjects) {
            const container = $('#subjectsContainer');
            container.empty();

            if (subjects.length === 0) {
                container.html('<p class="text-gray-500 text-center text-sm">Aucune donnée disponible.</p>');
                return;
            }

            const total = subjects.reduce((sum, s) => sum + s.count, 0);

            subjects.forEach((s, index) => {
                const percent = Math.round((s.count / total) * 100);
                const colors = ['blue', 'purple', 'green', 'orange'];
                const color = colors[index % colors.length];

                const html = `
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2 sm:space-x-3 flex-1 min-w-0">
                            <div class="w-6 h-6 sm:w-8 sm:h-8 bg-${color}-100 dark:bg-${color}-900 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-book text-${color}-600 dark:text-${color}-400 text-xs sm:text-sm"></i>
                            </div>
                            <span class="font-medium text-gray-800 dark:text-white text-sm sm:text-base truncate">${s.name}</span>
                        </div>
                        <div class="flex items-center space-x-2 sm:space-x-4 ml-2">
                            <div class="w-20 sm:w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 sm:h-2">
                                <div class="bg-${color}-500 h-1.5 sm:h-2 rounded-full" style="width: ${percent}%"></div>
                            </div>
                            <span class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-300 w-6 sm:w-12 text-right">${percent}%</span>
                        </div>
                    </div>
                `;
                container.append(html);
            });
        }

        function renderRatings(dist) {
            const container = $('#ratingsContainer');
            container.empty();

            const total = Object.values(dist).reduce((a, b) => a + b, 0);

            for (let i = 5; i >= 1; i--) {
                const count = dist[i] || 0;
                const percent = total > 0 ? Math.round((count / total) * 100) : 0;

                const html = `
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-1 sm:space-x-2 w-20 sm:w-24 flex-shrink-0">
                            <div class="text-yellow-400 text-xs">
                                ${'<i class="fas fa-star"></i>'.repeat(i)}
                                ${'<i class="far fa-star"></i>'.repeat(5-i)}
                            </div>
                            <span class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">(${count})</span>
                        </div>
                        <div class="flex items-center space-x-2 sm:space-x-3 flex-1 ml-2">
                            <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 sm:h-2">
                                <div class="bg-${i >= 4 ? 'green' : (i == 3 ? 'yellow' : 'red')}-500 h-1.5 sm:h-2 rounded-full" style="width: ${percent}%"></div>
                            </div>
                            <span class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-300 w-6 sm:w-8 text-right">${percent}%</span>
                        </div>
                    </div>
                `;
                container.append(html);
            }
        }

        function renderProgress(prog) {
            const container = $('#monthlyProgressContainer');
            container.empty();

            const current = parseInt(prog.sessions_current);
            const last = parseInt(prog.sessions_last);
            const diff = current - last;
            const percent = last > 0 ? Math.round((diff / last) * 100) : (current > 0 ? 100 : 0);
            const color = diff >= 0 ? 'green' : 'red';
            const sign = diff >= 0 ? '+' : '';

            container.html(`
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <div class="w-6 h-6 sm:w-8 sm:h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 text-xs sm:text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-gray-800 dark:text-white text-sm sm:text-base truncate">Sessions</p>
                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">vs mois dernier</p>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0 ml-2">
                        <p class="font-bold text-gray-800 dark:text-white text-sm sm:text-base">${sign}${percent}%</p>
                        <p class="text-xs sm:text-sm text-${color}-600 dark:text-${color}-400">${sign}${diff} sessions</p>
                    </div>
                </div>
            `);
        }

        function renderReviews(reviews) {
            const container = $('#reviewsContainer');
            container.empty();

            if (reviews.length === 0) {
                container.html('<p class="col-span-full text-center text-gray-500 text-sm">Aucun avis récent.</p>');
                return;
            }

            reviews.forEach(r => {
                const stars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
                const html = `
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg sm:rounded-xl p-3 sm:p-4">
                        <div class="flex items-center space-x-2 sm:space-x-3 mb-2 sm:mb-3">
                            <img src="${r.avatar || '../assets/default-avatar.png'}" class="w-6 h-6 sm:w-8 sm:h-8 rounded-full object-cover flex-shrink-0">
                            <div class="min-w-0">
                                <p class="font-medium text-gray-800 dark:text-white text-sm sm:text-base truncate">${r.first_name} ${r.last_name}</p>
                                <div class="text-yellow-400 text-xs">${stars}</div>
                            </div>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 line-clamp-3">"${r.comment}"</p>
                    </div>
                `;
                container.append(html);
            });
        }

        function initChart() {
            const ctx = document.getElementById('sessionsChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                    datasets: [{
                        label: 'Sessions',
                        data: [12, 19, 3, 5, 2, 3],
                        borderColor: '#3b82f6',
                        tension: 0.4,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                font: {
                                    size: window.innerWidth < 640 ? 10 : 12
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: {
                                    size: window.innerWidth < 640 ? 10 : 12
                                }
                            }
                        },
                        y: {
                            ticks: {
                                font: {
                                    size: window.innerWidth < 640 ? 10 : 12
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
</body>

</html>