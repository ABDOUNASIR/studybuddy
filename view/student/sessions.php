<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Sessions</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <?php include '../partials/headerMentor.php'; ?>

    <div class="flex flex-col lg:flex-row flex-1 overflow-hidden">
        <!-- Sidebar -->
        <?php include 'partials/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 w-full transition-all duration-300 overflow-y-auto h-screen">
            <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
                <!-- Header Section -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2">
                        Mes Sessions
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base">
                        Suivez vos sessions de mentorat et confirmez votre présence
                    </p>
                </div>

                <div class="space-y-6">
                    <!-- Section À Confirmer -->
                    <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center gap-2 mb-4 sm:mb-6">
                            <i class="fas fa-hourglass-half text-orange-500 text-lg"></i>
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">
                                Sessions à confirmer
                            </h2>
                            <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 text-xs px-2 py-1 rounded-full font-semibold" id="badgeInProgress">
                                0
                            </span>
                        </div>
                        <!-- Container des sessions in_progress -->
                        <div class="space-y-3 sm:space-y-4" id="inProgressContainer">
                            <div class="text-center py-4 sm:py-6">
                                <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-orange-500"></i>
                            </div>
                        </div>
                    </section>

                    <!-- Section Sessions Complétées -->
                    <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center gap-2 mb-4 sm:mb-6">
                            <i class="fas fa-check-circle text-green-500 text-lg"></i>
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">
                                Sessions complétées
                            </h2>
                        </div>
                        <!-- Container des sessions complétées -->
                        <div class="space-y-3 sm:space-y-4" id="completedContainer">
                            <div class="text-center py-4 sm:py-6">
                                <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-green-500"></i>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal de Confirmation -->
    <div id="confirmationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        Confirmer sa présence
                    </h3>
                    <button onclick="$('#confirmationModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-lg sm:text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 sm:p-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-4">
                    <p class="text-sm sm:text-base text-blue-900 dark:text-blue-100">
                        Vous confirmez que vous avez bien assisté à cette session de mentorat. Le mentor recevra la confirmation et les statistiques seront mises à jour.
                    </p>
                </div>

                <div id="sessionDetailsModal" class="mb-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <!-- Les détails de la session seront injectés ici -->
                </div>

                <div class="flex gap-2 sm:gap-3">
                    <button onclick="$('#confirmationModal').addClass('hidden')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white px-4 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors font-semibold text-sm sm:text-base">
                        Annuler
                    </button>
                    <button id="btnConfirmPresence" class="flex-1 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors font-semibold text-sm sm:text-base">
                        Confirmer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const apiUrl = '../../model/student/api_sessions.php';
            let pendingSessionId = null;

            // Charger les données au démarrage
            loadSessions();

            function loadSessions() {
                $.get(apiUrl, function(res) {
                    if (res.success) {
                        renderInProgressSessions(res.in_progress);
                        renderCompletedSessions(res.completed);
                    }
                });
            }

            function renderInProgressSessions(sessions) {
                const container = $('#inProgressContainer');
                container.empty();
                $('#badgeInProgress').text(sessions.length);

                if (sessions.length === 0) {
                    container.html('<p class="text-center text-gray-500 py-3 sm:py-4 text-sm">Aucune session à confirmer.</p>');
                    return;
                }

                sessions.forEach(session => {
                    const date = new Date(session.session_date);
                    const dateStr = date.toLocaleDateString('fr-FR', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'short'
                    });
                    const timeStr = session.start_time.substring(0, 5);
                    const modalityIcon = session.modality === 'online' ? 'fa-video' : 'fa-map-marker-alt';
                    const modalityText = session.modality === 'online' ? 'En ligne' : 'Présentiel';

                    const html = `
                        <div class="session-card bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3 flex-1 min-w-0">
                                    <div class="bg-orange-100 dark:bg-orange-900 text-orange-600 dark:text-orange-400 rounded-full p-2 sm:p-3 flex-shrink-0">
                                        <i class="fas ${modalityIcon} text-sm sm:text-base"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                                            <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${session.subject}</h4>
                                            <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 text-xs px-2 py-0.5 rounded-full font-semibold">En attente</span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">avec ${session.first_name} ${session.last_name}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">${dateStr} à ${timeStr} • ${session.duration_minutes} min • ${modalityText}</p>
                                    </div>
                                </div>
                                <button class="bg-green-500 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-green-600 transition-colors font-semibold text-xs sm:text-sm btn-confirm" data-session='${JSON.stringify(session)}'>
                                    <i class="fas fa-check mr-1"></i><span class="hidden sm:inline">Confirmer</span>
                                </button>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            function renderCompletedSessions(sessions) {
                const container = $('#completedContainer');
                container.empty();

                if (sessions.length === 0) {
                    container.html('<p class="text-center text-gray-500 py-3 sm:py-4 text-sm">Aucune session complétée.</p>');
                    return;
                }

                sessions.forEach(session => {
                    const date = new Date(session.session_date);
                    const dateStr = date.toLocaleDateString('fr-FR', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'short'
                    });
                    const timeStr = session.start_time.substring(0, 5);
                    const modalityText = session.modality === 'online' ? 'En ligne' : 'Présentiel';
                    const statusColor = session.status === 'completed' ? 'green' : 'blue';

                    const html = `
                        <div class="session-card bg-${statusColor}-50 dark:bg-${statusColor}-900/20 border border-${statusColor}-200 dark:border-${statusColor}-800 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3">
                                <div class="flex items-center gap-3 flex-1 min-w-0">
                                    <div class="bg-${statusColor}-100 dark:bg-${statusColor}-900 text-${statusColor}-600 dark:text-${statusColor}-400 rounded-full p-2 sm:p-3 flex-shrink-0">
                                        <i class="fas fa-check text-sm sm:text-base"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                                            <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${session.subject}</h4>
                                            <span class="bg-${statusColor}-100 dark:bg-${statusColor}-900 text-${statusColor}-800 dark:text-${statusColor}-200 text-xs px-2 py-0.5 rounded-full font-semibold">Complétée</span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 truncate">avec ${session.first_name} ${session.last_name}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">${dateStr} à ${timeStr} • ${session.duration_minutes} min • ${modalityText}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(html);
                });
            }

            // Cliquer sur le bouton Confirmer
            $(document).on('click', '.btn-confirm', function() {
                const session = $(this).data('session');
                pendingSessionId = session.id;

                const dateObj = new Date(session.session_date);
                const dateStr = dateObj.toLocaleDateString('fr-FR', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });

                $('#sessionDetailsModal').html(`
                    <div class="text-sm">
                        <p class="mb-2"><strong>Matière:</strong> ${session.subject}</p>
                        <p class="mb-2"><strong>Mentor:</strong> ${session.first_name} ${session.last_name}</p>
                        <p class="mb-2"><strong>Date:</strong> ${dateStr}</p>
                        <p class="mb-2"><strong>Horaire:</strong> ${session.start_time.substring(0, 5)} - ${session.end_time.substring(0, 5)}</p>
                        <p class="mb-2"><strong>Durée:</strong> ${session.duration_minutes} minutes</p>
                        <p><strong>Modalité:</strong> ${session.modality === 'online' ? 'En ligne' : 'Présentiel'}</p>
                    </div>
                `);

                $('#confirmationModal').removeClass('hidden');
            });

            // Confirmer la présence
            $(document).on('click', '#btnConfirmPresence', function() {
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'confirm_presence',
                        session_id: pendingSessionId
                    }),
                    success: function(res) {
                        if (res.success) {
                            showToast('Présence confirmée ! Les statistiques du mentor ont été mises à jour.', 'success');
                            $('#confirmationModal').addClass('hidden');
                            loadSessions();
                        } else {
                            showToast('Erreur : ' + res.error, 'error');
                        }
                    },
                    error: function() {
                        showToast('Une erreur est survenue', 'error');
                    }
                });
            });

            // Toast Utility
            function showToast(message, type = 'info') {
                const colors = {
                    success: 'bg-green-500',
                    error: 'bg-red-500',
                    info: 'bg-blue-500'
                };
                const toast = $(`<div class="fixed bottom-4 right-4 ${colors[type]} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-y-0"><div class="flex items-center space-x-2"><i class="fas fa-info-circle"></i><span class="text-xs sm:text-sm">${message}</span></div></div>`);
                $('body').append(toast);
                setTimeout(() => {
                    toast.addClass('translate-y-full opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }
        });
    </script>
</body>
</html>
