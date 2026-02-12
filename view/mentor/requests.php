<?php include '../partials/headerMentor.php'; ?>

<div class="flex flex-col lg:flex-row flex-1 overflow-hidden">
    <?php include 'partials/sidebar.php'; ?>

    <main class="flex-1 lg:ml-0 w-full transition-all duration-300 overflow-y-auto h-screen">
        <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">
            <!-- Header -->
            <div class="mb-6 sm:mb-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-4 sm:mb-6">
                    <div class="w-full sm:w-auto">
                        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2 flex items-center">
                            <i class="fas fa-inbox text-primary-500 mr-2 sm:mr-3 text-lg sm:text-xl"></i>
                            Demandes de Sessions
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-base md:text-lg">
                            Gérez les demandes de sessions reçues des étudiants
                        </p>
                    </div>
                    <div class="flex w-full sm:w-auto justify-end">
                        <button onclick="loadData()" class="bg-primary-500 text-white px-3 sm:px-4 py-2 rounded-lg hover:bg-primary-600 transition-colors font-semibold flex items-center space-x-1 sm:space-x-2 text-sm sm:text-base w-full sm:w-auto justify-center">
                            <i class="fas fa-sync-alt"></i>
                            <span>Actualiser</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-xs sm:text-sm">En attente</p>
                            <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-pending">-</p>
                        </div>
                        <i class="fas fa-clock text-lg sm:text-xl md:text-2xl text-yellow-200"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Acceptées cette semaine</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-weekly">-</p>
                        </div>
                        <i class="fas fa-check-circle text-lg sm:text-xl md:text-2xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Taux d'acceptation</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-rate">-</p>
                        </div>
                        <i class="fas fa-chart-line text-lg sm:text-xl md:text-2xl text-blue-500"></i>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Délai moyen</p>
                            <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-delay">2h</p>
                        </div>
                        <i class="fas fa-stopwatch text-lg sm:text-xl md:text-2xl text-purple-500"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8">
                <!-- Left Column - Pending Requests -->
                <div class="lg:col-span-2 space-y-4 sm:space-y-6 md:space-y-8">
                    <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-4 sm:mb-6">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white flex items-center">
                                <i class="fas fa-clock text-yellow-500 mr-2"></i>
                                Demandes en Attente
                            </h2>
                            <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full font-semibold" id="badge-pending">0 nouvelles</span>
                        </div>

                        <div class="space-y-3 sm:space-y-4" id="pendingRequestsContainer">
                            <div class="text-center py-6 sm:py-8">
                                <i class="fas fa-spinner fa-spin text-2xl sm:text-3xl text-yellow-500"></i>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Right Column - History & Tools -->
                <div class="space-y-4 sm:space-y-6 md:space-y-8">
                    <!-- Request History -->
                    <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-4 sm:mb-6">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">
                                <i class="fas fa-history text-gray-500 mr-2"></i>
                                Historique
                            </h2>
                        </div>
                        <div class="space-y-2 sm:space-y-3" id="historyContainer">
                            <div class="text-center text-gray-500 py-3 sm:py-4 text-sm">Chargement...</div>
                        </div>
                    </section>

                    <!-- Response Templates -->
                    <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">
                            <i class="fas fa-reply text-primary-500 mr-2"></i>
                            Réponses Rapides
                        </h2>
                        <div class="space-y-2 sm:space-y-3">
                            <button class="w-full flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg sm:rounded-xl p-2 sm:p-3 transition-colors text-left border border-gray-200 dark:border-gray-600 template-btn" data-text="Bonjour, j'accepte avec plaisir. À bientôt !">
                                <i class="fas fa-check-circle text-green-500 text-sm sm:text-base"></i>
                                <div class="flex-1 min-w-0">
                                    <span class="font-semibold text-xs sm:text-sm truncate">Acceptation standard</span>
                                </div>
                            </button>
                            <button class="w-full flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg sm:rounded-xl p-2 sm:p-3 transition-colors text-left border border-gray-200 dark:border-gray-600 template-btn" data-text="Bonjour, je ne suis pas disponible à ce créneau. Pouvez-vous en proposer un autre ?">
                                <i class="fas fa-clock text-yellow-500 text-sm sm:text-base"></i>
                                <div class="flex-1 min-w-0">
                                    <span class="font-semibold text-xs sm:text-sm truncate">Proposer un autre créneau</span>
                                </div>
                            </button>
                            <button class="w-full flex items-center space-x-2 sm:space-x-3 text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg sm:rounded-xl p-2 sm:p-3 transition-colors text-left border border-gray-200 dark:border-gray-600 template-btn" data-text="Bonjour, désolé mais je ne peux pas accepter cette demande pour le moment.">
                                <i class="fas fa-times-circle text-red-500 text-sm sm:text-base"></i>
                                <div class="flex-1 min-w-0">
                                    <span class="font-semibold text-xs sm:text-sm truncate">Refus poli</span>
                                </div>
                            </button>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL ACCEPT -->
<div id="acceptModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto p-4 sm:p-6">
        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Accepter la demande</h3>
        <textarea id="acceptMessage" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base" rows="3"></textarea>
        <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3 mt-3 sm:mt-4">
            <button onclick="closeModals()" class="px-3 sm:px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg text-gray-800 dark:text-white text-sm sm:text-base order-2 sm:order-1">Annuler</button>
            <button id="confirmAccept" class="px-3 sm:px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 text-sm sm:text-base order-1 sm:order-2">Confirmer</button>
        </div>
    </div>
</div>

<!-- MODAL DECLINE -->
<div id="declineModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto p-4 sm:p-6">
        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">Refuser la demande</h3>
        <textarea id="declineMessage" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm sm:text-base" rows="3"></textarea>
        <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3 mt-3 sm:mt-4">
            <button onclick="closeModals()" class="px-3 sm:px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg text-gray-800 dark:text-white text-sm sm:text-base order-2 sm:order-1">Annuler</button>
            <button id="confirmDecline" class="px-3 sm:px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm sm:text-base order-1 sm:order-2">Refuser</button>
        </div>
    </div>
</div>

<!-- MODAL PROFILE -->
<div id="profileModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-2 sm:mx-auto max-h-[90vh] overflow-y-auto p-4 sm:p-6" id="profileContent">
        <div class="text-center py-4"><i class="fas fa-spinner fa-spin text-2xl sm:text-3xl"></i></div>
    </div>
</div>

<script>
    // JavaScript unchanged - only CSS classes modified for responsiveness
    const apiUrl = '../../model/mentor/api_requests.php';
    let currentId = null;

    $(document).ready(function() {
        loadData();

        // Remplissage automatique des textareas via templates
        $('.template-btn').click(function() {
            const text = $(this).data('text');
            if (!$('#acceptModal').hasClass('hidden')) $('#acceptMessage').val(text);
            if (!$('#declineModal').hasClass('hidden')) $('#declineMessage').val(text);
        });
    });

    function loadData() {
        $.get(apiUrl, function(res) {
            if (res.success) {
                renderStats(res.stats);
                renderRequests(res.requests);
                renderHistory(res.history);
            }
        });
    }

    function renderStats(stats) {
        $('#stat-pending').text(stats.pending);
        $('#stat-weekly').text(stats.weekly_accepted);
        $('#stat-rate').text(stats.acceptance_rate + '%');
        $('#stat-delay').text(stats.avg_delay);
        $('#badge-pending').text(stats.pending + ' nouvelles');
    }

    function renderRequests(list) {
        const container = $('#pendingRequestsContainer');
        container.empty();

        if (list.length === 0) {
            container.html('<div class="text-center text-gray-500 py-6 sm:py-8 text-sm">Aucune demande en attente.</div>');
            return;
        }

        list.forEach(req => {
            const date = new Date(req.session_date).toLocaleDateString('fr-FR', {
                day: 'numeric',
                month: 'short'
            });
            const avatar = req.avatar ? ('../../' + req.avatar) : '../../uploads/avatar.jfif';
            const timeAgo = Math.floor((new Date() - new Date(req.created_at)) / 60000); // minutes
            const timeAgoText = timeAgo < 60 ? timeAgo + ' min' : Math.floor(timeAgo / 60) + 'h';

            const html = `
                <div class="request-card bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg sm:rounded-xl p-3 sm:p-4 transition-all hover:shadow-md">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-0 mb-2 sm:mb-3">
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <img src="${avatar}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-yellow-300 object-cover">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base truncate">${req.first_name} ${req.last_name}</h4>
                                <div class="flex flex-wrap items-center gap-1 sm:gap-2 mt-1">
                                    <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-1.5 sm:px-2 py-0.5 sm:py-1 rounded truncate max-w-[120px] sm:max-w-none">${req.subject}</span>
                                    <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-xs px-1.5 sm:px-2 py-0.5 sm:py-1 rounded truncate max-w-[100px] sm:max-w-none">${req.level_label}</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-left sm:text-right mt-1 sm:mt-0">
                            <span class="text-xs text-gray-500 dark:text-gray-400 block">Il y a ${timeAgoText}</span>
                            <span class="text-xs text-yellow-600 dark:text-yellow-400 font-semibold">En attente</span>
                        </div>
                    </div>
                    
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mb-2 sm:mb-3 bg-white dark:bg-gray-700/50 p-2 sm:p-3 rounded-lg italic">
                        "${req.message || 'Pas de message'}"
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 mb-2 sm:mb-3 text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <i class="fas fa-calendar text-gray-400 text-xs sm:text-sm"></i>
                            <span class="truncate">${date}, ${req.start_time.substring(0,5)}</span>
                        </div>
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <i class="fas fa-video text-gray-400 text-xs sm:text-sm"></i>
                            <span>${req.modality === 'online' ? 'En ligne' : 'Présentiel'}</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-1 sm:gap-2">
                        <button onclick="openModal('accept', ${req.id})" class="flex-1 bg-green-500 text-white py-1.5 sm:py-2 px-2 sm:px-4 rounded-lg hover:bg-green-600 transition font-semibold text-xs sm:text-sm flex items-center justify-center space-x-1">
                            <i class="fas fa-check text-xs sm:text-sm"></i>
                            <span>Accepter</span>
                        </button>
                        <button onclick="openModal('decline', ${req.id})" class="flex-1 bg-red-500 text-white py-1.5 sm:py-2 px-2 sm:px-4 rounded-lg hover:bg-red-600 transition font-semibold text-xs sm:text-sm flex items-center justify-center space-x-1">
                            <i class="fas fa-times text-xs sm:text-sm"></i>
                            <span>Refuser</span>
                        </button>
                        <button onclick="viewProfile(${req.student_id})" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-1.5 sm:py-2 px-2 sm:px-4 rounded-lg hover:bg-gray-300 transition text-xs sm:text-sm sm:w-auto">
                            <i class="fas fa-user"></i>
                            <span class="sm:hidden ml-1">Profil</span>
                        </button>
                    </div>
                </div>
            `;
            container.append(html);
        });
    }

    function renderHistory(list) {
        const container = $('#historyContainer');
        container.empty();

        if (list.length === 0) {
            container.html('<div class="text-center text-gray-500 text-xs sm:text-sm">Aucun historique.</div>');
            return;
        }

        list.forEach(item => {
            let badge = '';
            if (item.status === 'confirmed') badge = '<span class="bg-green-100 text-green-800 text-xs px-2 py-0.5 sm:py-1 rounded-full">Acceptée</span>';
            else if (item.status === 'rejected') badge = '<span class="bg-red-100 text-red-800 text-xs px-2 py-0.5 sm:py-1 rounded-full">Refusée</span>';
            const avatar = item.avatar ? ('../../' + item.avatar) : '../../assets/default-avatar.png';

            const html = `
                <div class="flex items-center justify-between p-2 sm:p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <img src="${avatar}" class="w-6 h-6 sm:w-8 sm:h-8 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-800 dark:text-white text-xs sm:text-sm truncate">${item.first_name} ${item.last_name}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 truncate">${item.subject}</p>
                        </div>
                    </div>
                    ${badge}
                </div>
            `;
            container.append(html);
        });
    }

    // --- GESTION DES MODALS ---

    function openModal(type, id) {
        currentId = id;
        if (type === 'accept') {
            $('#acceptMessage').val("Bonjour, j'accepte votre demande. À bientôt !");
            $('#acceptModal').removeClass('hidden');
        } else {
            $('#declineMessage').val("Bonjour, je suis désolé mais je ne suis pas disponible.");
            $('#declineModal').removeClass('hidden');
        }
    }

    function closeModals() {
        $('#acceptModal, #declineModal, #profileModal').addClass('hidden');
    }

    $('#confirmAccept').click(() => processRequest('accept'));
    $('#confirmDecline').click(() => processRequest('decline'));

    function processRequest(action) {
        $.ajax({
            url: apiUrl,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: action,
                id: currentId
            }),
            success: function(res) {
                closeModals();
                if (res.success) {
                    loadData(); // Recharger la liste
                    alert(action === 'accept' ? 'Demande acceptée !' : 'Demande refusée.');
                } else {
                    alert('Erreur: ' + res.error);
                }
            }
        });
    }

    function viewProfile(studentId) {
        $('#profileModal').removeClass('hidden');
        $('#profileContent').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin text-2xl sm:text-3xl"></i></div>');

        $.get(apiUrl + '?action=profile&student_id=' + studentId, function(res) {
            if (res.success) {
                const p = res.profile;
                const avatar = p.avatar ? ('../../' + p.avatar) : '../../uploads/avatar.jfif';
                $('#profileContent').html(`
                    <div class="text-center mb-4">
                        <img src="${avatar}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto border-4 border-blue-100 object-cover">
                        <h3 class="text-lg sm:text-xl font-bold mt-2 text-gray-800 dark:text-white">${p.first_name} ${p.last_name}</h3>
                        <p class="text-blue-600 dark:text-blue-400 text-sm sm:text-base">${p.university || 'Université inconnue'}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 p-2 sm:p-3 rounded-lg mb-4">
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 italic">"${p.bio || 'Aucune biographie.'}"</p>
                    </div>
                    <div class="flex justify-end">
                        <button onclick="closeModals()" class="px-3 sm:px-4 py-2 bg-gray-200 rounded-lg font-semibold text-xs sm:text-sm">Fermer</button>
                    </div>
                `);
            }
        });
    }
</script>
</body>

</html>