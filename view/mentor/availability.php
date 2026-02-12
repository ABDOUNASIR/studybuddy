    <!-- Header -->
    <?php include '../partials/headerMentor.php'; ?>

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <?php include 'partials/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 md:ml-0 transition-all duration-300 overflow-y-auto h-screen">
            <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-6">

                <!-- Header Section -->
                <div class="mb-6 sm:mb-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <div>
                            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-2">
                                <i class="fas fa-clock text-primary-500 mr-2 sm:mr-3 text-sm sm:text-base"></i>
                                Mes Disponibilités
                            </h1>
                            <p class="text-gray-600 dark:text-gray-400 text-sm sm:text-lg">
                                Gérez vos créneaux de mentorat récurrents et ponctuels
                            </p>
                        </div>
                        <button class="bg-primary-500 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-lg flex items-center justify-center space-x-1 sm:space-x-2 w-full sm:w-auto text-sm sm:text-base" id="addAvailabilityBtn">
                            <i class="fas fa-plus text-xs sm:text-sm"></i>
                            <span>Nouvelle Disponibilité</span>
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-xs sm:text-sm">Créneaux actifs</p>
                                <p class="text-xl sm:text-2xl font-bold mt-1" id="stat-slots">-</p>
                            </div>
                            <i class="fas fa-calendar-check text-lg sm:text-2xl text-blue-200"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Heures/semaine</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1" id="stat-hours">-</p>
                            </div>
                            <i class="fas fa-chart-line text-lg sm:text-2xl text-green-500"></i>
                        </div>
                    </div>
                    <!-- Cartes statiques pour l'esthétique -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Taux d'utilisation</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1">--%</p>
                            </div>
                            <i class="fas fa-percentage text-lg sm:text-2xl text-yellow-500"></i>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 shadow-lg border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">Prochaine dispo</p>
                                <p class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mt-1">--</p>
                            </div>
                            <i class="fas fa-calendar-day text-lg sm:text-2xl text-purple-500"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                    <!-- Left Column - Availability Lists -->
                    <div class="lg:col-span-2 space-y-6 sm:space-y-8">

                        <!-- Recurring Availabilities -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">
                                    <i class="fas fa-redo text-blue-500 mr-2 text-sm sm:text-base"></i>
                                    Disponibilités Récurrentes
                                </h2>
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full font-semibold self-start sm:self-auto" id="count-recurring">
                                    0 créneaux
                                </span>
                            </div>
                            <div class="space-y-3 sm:space-y-4" id="recurringAvailabilities">
                                <!-- Injecté par JS -->
                                <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base"><i class="fas fa-spinner fa-spin mr-2"></i>Chargement...</div>
                            </div>
                        </section>

                        <!-- One-time Availabilities -->
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4 sm:mb-6">
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white">
                                    <i class="fas fa-calendar-day text-orange-500 mr-2 text-sm sm:text-base"></i>
                                    Disponibilités Ponctuelles
                                </h2>
                                <span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-200 text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full font-semibold self-start sm:self-auto" id="count-onetime">
                                    0 créneaux
                                </span>
                            </div>
                            <div class="space-y-3 sm:space-y-4" id="oneTimeAvailabilities">
                                <!-- Injecté par JS -->
                                <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base"><i class="fas fa-spinner fa-spin mr-2"></i>Chargement...</div>
                            </div>
                        </section>
                    </div>

                    <!-- Right Column - Tips -->
                    <div class="space-y-6 sm:space-y-8">
                        <section class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100 dark:border-gray-700">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-3 sm:mb-4">
                                <i class="fas fa-graduation-cap text-yellow-500 mr-2 text-sm sm:text-base"></i>
                                Bonnes pratiques
                            </h2>
                            <div class="space-y-2 sm:space-y-3 text-xs sm:text-sm">
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 sm:mt-1 text-xs sm:text-sm"></i>
                                    <p class="text-gray-600 dark:text-gray-400">Maintenez des créneaux réguliers chaque semaine</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 sm:mt-1 text-xs sm:text-sm"></i>
                                    <p class="text-gray-600 dark:text-gray-400">Prévoyez 15 min de pause entre les sessions</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 sm:mt-1 text-xs sm:text-sm"></i>
                                    <p class="text-gray-600 dark:text-gray-400">Mixez présentiel et en ligne pour toucher plus d'étudiants</p>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>


    <!-- ADD/EDIT MODAL -->
    <div id="availabilityModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-sm sm:max-w-md w-full max-h-[90vh] overflow-y-auto transform transition-all">
            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white" id="modalTitle">Nouvelle Disponibilité</h3>
                <button onclick="$('#availabilityModal').addClass('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1">
                    <i class="fas fa-times text-lg sm:text-xl"></i>
                </button>
            </div>
            <div class="p-4 sm:p-6">
                <form id="availabilityForm" class="space-y-3 sm:space-y-4">
                    <input type="hidden" id="availId">

                    <!-- Type Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Type</label>
                        <div class="grid grid-cols-2 gap-2 sm:gap-3">
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="recurring" class="sr-only peer" checked>
                                <div class="p-2.5 sm:p-3 border-2 border-gray-200 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all">
                                    <div class="flex items-center space-x-1 sm:space-x-2">
                                        <i class="fas fa-redo text-primary-500 text-sm sm:text-base"></i>
                                        <span class="font-medium text-gray-800 dark:text-white text-xs sm:text-sm">Récurrente</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1 hidden sm:block">Chaque semaine</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="type" value="one_time" class="sr-only peer">
                                <div class="p-2.5 sm:p-3 border-2 border-gray-200 dark:border-gray-600 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-900/20 transition-all">
                                    <div class="flex items-center space-x-1 sm:space-x-2">
                                        <i class="fas fa-calendar-day text-primary-500 text-sm sm:text-base"></i>
                                        <span class="font-medium text-gray-800 dark:text-white text-xs sm:text-sm">Ponctuelle</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1 hidden sm:block">Date unique</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Dynamic Fields -->
                    <div id="recurringField">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Jour de la semaine</label>
                        <select name="dayOfWeek" class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none text-sm sm:text-base">
                            <option value="monday">Lundi</option>
                            <option value="tuesday">Mardi</option>
                            <option value="wednesday">Mercredi</option>
                            <option value="thursday">Jeudi</option>
                            <option value="friday">Vendredi</option>
                            <option value="saturday">Samedi</option>
                            <option value="sunday">Dimanche</option>
                        </select>
                    </div>

                    <div id="oneTimeField" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Date spécifique</label>
                        <input type="date" name="specificDate" class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none text-sm sm:text-base">
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Début</label>
                            <input type="time" name="startTime" required class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none text-sm sm:text-base">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Fin</label>
                            <input type="time" name="endTime" required class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none text-sm sm:text-base">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Modalité</label>
                        <select name="modality" class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none text-sm sm:text-base">
                            <option value="online">En ligne</option>
                            <option value="in_person">Présentiel</option>
                            <option value="both">Les deux</option>
                        </select>
                    </div>

                    <div id="locationField" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">Lieu (si présentiel)</label>
                        <input type="text" name="location" placeholder="Ex: Bibliothèque U" class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none text-sm sm:text-base">
                    </div>

                    <button type="submit" class="w-full bg-primary-500 text-white py-2.5 sm:py-3 rounded-lg hover:bg-primary-600 transition-colors font-semibold shadow-md text-sm sm:text-base">
                        Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-3 sm:p-4 z-50 hidden backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-2xl max-w-xs sm:max-w-sm w-full p-4 sm:p-6 text-center">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4 text-red-600 dark:text-red-400 text-xl sm:text-2xl">
                <i class="fas fa-trash"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-1 sm:mb-2">Supprimer la disponibilité ?</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4 sm:mb-6 text-sm sm:text-base">Cette action est irréversible.</p>
            <input type="hidden" id="deleteId">
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                <button onclick="$('#deleteModal').addClass('hidden')" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 py-2.5 sm:py-3 rounded-lg font-semibold hover:bg-gray-300 transition-colors text-sm sm:text-base">Annuler</button>
                <button id="confirmDelete" class="flex-1 bg-red-500 text-white py-2.5 sm:py-3 rounded-lg font-semibold hover:bg-red-600 transition-colors text-sm sm:text-base">Supprimer</button>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <?php include '../partials/footer.php' ?>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        $(document).ready(function() {
            const apiUrl = '../../model/mentor/api_availability.php';
            let allAvailabilities = []; // Stockage local

            // 1. Initialisation
            loadData();

            function loadData() {
                $.get(apiUrl, function(res) {
                    if (res.success) {
                        allAvailabilities = res.availabilities;
                        $('#stat-slots').text(res.stats.total_slots);
                        $('#stat-hours').text(res.stats.hours_week + 'h');
                        renderLists(res.availabilities);
                    } else {
                        console.error(res.error);
                    }
                });
            }

            // 2. Affichage des listes
            function renderLists(list) {
                const recurringDiv = $('#recurringAvailabilities').empty();
                const oneTimeDiv = $('#oneTimeAvailabilities').empty();

                let recCount = 0;
                let otCount = 0;

                const daysFr = {
                    monday: 'Lundi',
                    tuesday: 'Mardi',
                    wednesday: 'Mercredi',
                    thursday: 'Jeudi',
                    friday: 'Vendredi',
                    saturday: 'Samedi',
                    sunday: 'Dimanche'
                };

                list.forEach(a => {
                    const isRecurring = (a.availability_type === 'recurring');

                    // Configuration visuelle
                    const title = isRecurring ? daysFr[a.day_of_week] : new Date(a.specific_date).toLocaleDateString('fr-FR', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                    const subtitle = isRecurring ? 'Chaque semaine' : 'Date unique';

                    let colorClass = isRecurring ? 'blue' : 'orange';
                    let iconClass = isRecurring ? 'fa-redo' : 'fa-calendar-day';

                    if (!isRecurring) {
                        colorClass = 'orange';
                        iconClass = 'fa-calendar-day';
                    }

                    // Modality Text
                    let modalityText = 'En ligne';
                    let modalityColor = 'green';
                    if (a.modality === 'in_person') {
                        modalityText = 'Présentiel';
                        modalityColor = 'blue';
                    }
                    if (a.modality === 'both') {
                        modalityText = 'Les deux';
                        modalityColor = 'purple';
                    }

                    const html = `
                        <div class="availability-item bg-${colorClass}-50 dark:bg-${colorClass}-900/20 border border-${colorClass}-200 dark:border-${colorClass}-800 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex justify-between items-start mb-2 sm:mb-3">
                                <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
                                    <i class="fas ${iconClass} text-${colorClass}-500 text-lg sm:text-xl"></i>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-semibold text-gray-800 dark:text-white truncate text-sm sm:text-base">${title}</h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">${subtitle}</p>
                                    </div>
                                </div>
                                <div class="flex space-x-1 sm:space-x-2 flex-shrink-0 ml-2">
                                    <button class="text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 p-1.5 sm:p-2 rounded-lg transition-colors btn-edit" data-id="${a.id}" title="Modifier">
                                        <i class="fas fa-edit text-xs sm:text-sm"></i>
                                    </button>
                                    <button class="text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 p-1.5 sm:p-2 rounded-lg transition-colors btn-delete" data-id="${a.id}" title="Supprimer">
                                        <i class="fas fa-times text-xs sm:text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-1.5 sm:gap-2 text-xs sm:text-sm">
                                <span class="bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 sm:px-3 py-1 rounded-lg font-mono border border-gray-200 dark:border-gray-600">
                                    ${a.start_time.substring(0,5)} - ${a.end_time.substring(0,5)}
                                </span>
                                <span class="bg-${modalityColor}-100 dark:bg-${modalityColor}-900 text-${modalityColor}-800 dark:text-${modalityColor}-200 px-2 py-1 rounded-lg text-xs font-semibold flex items-center">
                                    ${modalityText}
                                </span>
                                ${a.location ? `<span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 px-2 py-1 rounded-lg text-xs flex items-center truncate max-w-[150px] sm:max-w-none" title="${a.location}"><i class="fas fa-map-marker-alt mr-1"></i> ${a.location}</span>` : ''}
                            </div>
                        </div>
                    `;

                    if (isRecurring) {
                        recurringDiv.append(html);
                        recCount++;
                    } else {
                        oneTimeDiv.append(html);
                        otCount++;
                    }
                });

                $('#count-recurring').text(recCount + ' créneaux');
                $('#count-onetime').text(otCount + ' créneaux');

                if (recCount === 0) recurringDiv.html('<div class="text-center text-gray-400 py-4 italic text-sm sm:text-base">Aucune disponibilité récurrente.</div>');
                if (otCount === 0) oneTimeDiv.html('<div class="text-center text-gray-400 py-4 italic text-sm sm:text-base">Aucune disponibilité ponctuelle.</div>');
            }

            // 3. Gestion du Formulaire (UI)
            $('input[name="type"]').change(function() {
                if ($(this).val() === 'recurring') {
                    $('#recurringField').removeClass('hidden');
                    $('#oneTimeField').addClass('hidden');
                } else {
                    $('#recurringField').addClass('hidden');
                    $('#oneTimeField').removeClass('hidden');
                }
            });

            $('select[name="modality"]').change(function() {
                if ($(this).val() === 'in_person' || $(this).val() === 'both') {
                    $('#locationField').removeClass('hidden');
                } else {
                    $('#locationField').addClass('hidden');
                }
            });

            // 4. Actions Add / Edit / Delete
            $('#addAvailabilityBtn').click(() => {
                $('#availabilityForm')[0].reset();
                $('#availId').val('');
                $('#modalTitle').text('Nouvelle Disponibilité');
                // Reset UI state
                $('input[name="type"][value="recurring"]').prop('checked', true).trigger('change');
                $('select[name="modality"]').val('online').trigger('change');
                $('#availabilityModal').removeClass('hidden');
                // Focus sur le premier champ
                setTimeout(() => $('input[name="startTime"]').focus(), 100);
            });

            $(document).on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                const item = allAvailabilities.find(a => a.id == id);
                if (!item) return;

                $('#availId').val(item.id);
                $('#modalTitle').text('Modifier Disponibilité');

                // Remplissage formulaire
                $(`input[name="type"][value="${item.availability_type}"]`).prop('checked', true).trigger('change');

                if (item.availability_type === 'recurring') {
                    $('select[name="dayOfWeek"]').val(item.day_of_week);
                } else {
                    $('input[name="specificDate"]').val(item.specific_date);
                }

                $('input[name="startTime"]').val(item.start_time);
                $('input[name="endTime"]').val(item.end_time);
                $('select[name="modality"]').val(item.modality).trigger('change');
                $('input[name="location"]').val(item.location);

                $('#availabilityModal').removeClass('hidden');
            });

            $('#availabilityForm').submit(function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const data = Object.fromEntries(formData.entries());
                const id = $('#availId').val();

                data.action = id ? 'edit' : 'add';
                if (id) data.id = id;

                // Ajout manuel des champs radio si FormData les manque (parfois capricieux avec jQuery submit)
                data.type = $('input[name="type"]:checked').val();

                // Validation basique
                if (data.startTime >= data.endTime) {
                    showToast('L\'heure de fin doit être après l\'heure de début', 'error');
                    return;
                }

                const btn = $(this).find('button[type="submit"]');
                const originalText = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Enregistrement...');

                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(data),
                    success: function(res) {
                        if (res.success) {
                            $('#availabilityModal').addClass('hidden');
                            loadData(); // Recharger
                            showToast('Enregistré avec succès !', 'success');
                        } else {
                            showToast('Erreur: ' + res.error, 'error');
                        }
                    },
                    error: function() {
                        showToast('Erreur de connexion au serveur', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            });

            $(document).on('click', '.btn-delete', function() {
                $('#deleteId').val($(this).data('id'));
                $('#deleteModal').removeClass('hidden');
            });

            $('#confirmDelete').click(function() {
                const id = $('#deleteId').val();
                const btn = $(this);
                const originalText = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'delete',
                        id: id
                    }),
                    success: function(res) {
                        $('#deleteModal').addClass('hidden');
                        if (res.success) {
                            loadData();
                            showToast('Supprimé avec succès', 'success');
                        } else {
                            showToast('Erreur: ' + res.error, 'error');
                        }
                    },
                    error: function() {
                        showToast('Erreur de connexion au serveur', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalText);
                    }
                });
            });

            // Utils : Toast Notification
            function showToast(msg, type = 'success') {
                const color = type === 'success' ? 'bg-green-500' : 'bg-red-500';
                const icon = type === 'success' ? 'fa-check' : 'fa-exclamation-triangle';
                const toast = $(`
                    <div class="fixed bottom-4 sm:bottom-5 right-3 sm:right-5 ${color} text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl shadow-2xl flex items-center space-x-2 transform translate-y-20 transition-all duration-300 z-50 max-w-[90vw] sm:max-w-md">
                        <i class="fas ${icon} text-sm sm:text-base"></i>
                        <span class="font-medium text-xs sm:text-sm">${msg}</span>
                    </div>
                `);
                $('body').append(toast);
                setTimeout(() => toast.removeClass('translate-y-20'), 100);
                setTimeout(() => {
                    toast.addClass('translate-y-20 opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // Close modals with Escape key
            $(document).keyup(function(e) {
                if (e.key === "Escape") {
                    $('#availabilityModal').addClass('hidden');
                    $('#deleteModal').addClass('hidden');
                }
            });

            // Handle responsive layout
            function handleResponsive() {
                const isMobile = window.innerWidth < 640;
                $('input[type="date"], input[type="time"]').each(function() {
                    if (isMobile) {
                        $(this).attr('autocomplete', 'off');
                    } else {
                        $(this).removeAttr('autocomplete');
                    }
                });
            }

            window.addEventListener('resize', handleResponsive);
            handleResponsive();
        });
    </script>
    </body>

    </html>