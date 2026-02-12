<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devenir Mentor - StudyBuddy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
    .step-active {
        background: #3B82F6;
        color: white;
        border-color: #3B82F6;
    }

    .file-upload.dragover {
        border-color: #3B82F6;
        background-color: #EFF6FF;
    }

    @media (max-width: 640px) {
        .expertise-grid {
            grid-template-columns: repeat(1, 1fr);
        }
    }
    </style>
</head>

<body class="font-sans bg-gray-50 min-h-screen">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-3 sm:px-4 py-3 sm:py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="bg-blue-500 text-white p-1.5 sm:p-2 rounded-lg">
                    <i class="fas fa-graduation-cap text-sm sm:text-base"></i>
                </div>
                <span class="text-lg sm:text-xl font-bold text-gray-800">StudyBuddy</span>
            </div>
            <a href="../student_dashboard"
                class="text-gray-600 hover:text-blue-600 font-medium transition-colors text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-1 sm:mr-2"></i><span class="hidden sm:inline">Tableau de bord</span><span
                    class="sm:hidden">Retour</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-3 sm:px-4 py-4 sm:py-8 max-w-4xl">

        <!-- Header -->
        <div class="text-center mb-6 sm:mb-10">
            <div
                class="bg-blue-100 w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                <i class="fas fa-hands-helping text-blue-600 text-xl sm:text-2xl"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Devenir Mentor</h1>
            <p class="text-gray-600 text-sm sm:text-base">Partagez votre savoir et rejoignez notre communauté de mentors
            </p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-6 sm:mb-8 relative">
            <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-200 -z-10 -translate-y-1/2 rounded hidden sm:block">
            </div>
            <div class="flex justify-between items-center px-2 sm:px-0">
                <!-- Step 1 -->
                <div class="flex flex-col items-center step-item" data-step="1">
                    <div
                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold border-4 border-white shadow step-circle text-xs sm:text-sm">
                        1</div>
                    <span class="text-xs font-bold text-blue-600 mt-1 sm:mt-2 bg-gray-50 px-1 sm:px-2">Profil</span>
                </div>
                <!-- Step 2 -->
                <div class="flex flex-col items-center step-item" data-step="2">
                    <div
                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold border-4 border-white shadow step-circle text-xs sm:text-sm">
                        2</div>
                    <span
                        class="text-xs font-medium text-gray-500 mt-1 sm:mt-2 bg-gray-50 px-1 sm:px-2">Documents</span>
                </div>
                <!-- Step 3 -->
                <div class="flex flex-col items-center step-item" data-step="3">
                    <div
                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold border-4 border-white shadow step-circle text-xs sm:text-sm">
                        3</div>
                    <span
                        class="text-xs font-medium text-gray-500 mt-1 sm:mt-2 bg-gray-50 px-1 sm:px-2">Validation</span>
                </div>
            </div>
        </div>

        <div id="pendingState"
            class="hidden bg-white rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 md:p-8 border border-blue-100 text-center max-w-2xl mx-auto mt-6 sm:mt-10">
            <div
                class="w-16 h-16 sm:w-20 sm:h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6">
                <i class="fas fa-hourglass-half text-yellow-600 text-2xl sm:text-3xl"></i>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2 sm:mb-4">Candidature en cours d'examen</h2>
            <p class="text-gray-600 mb-4 sm:mb-6 leading-relaxed text-sm sm:text-base">
                Vous avez déjà soumis une demande pour devenir mentor.<br class="hidden sm:block">
                Notre équipe examine actuellement votre profil et vos documents.
            </p>

            <div class="bg-blue-50 rounded-lg p-3 sm:p-4 text-left max-w-md mx-auto mb-4 sm:mb-8">
                <h4 class="font-bold text-blue-800 mb-1 sm:mb-2 text-sm sm:text-base"><i
                        class="fas fa-info-circle mr-1 sm:mr-2"></i>Que se passe-t-il ensuite ?</h4>
                <ul class="list-disc list-inside text-xs sm:text-sm text-blue-700 space-y-1">
                    <li>Vérification de votre carte étudiante</li>
                    <li>Validation de vos compétences</li>
                    <li>Activation de votre badge Mentor</li>
                </ul>
            </div>

            <a href="../student_dashboard"
                class="inline-block bg-blue-600 text-white px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg text-sm sm:text-base">
                Retour au Tableau de Bord
            </a>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 md:p-8 border border-gray-100"
            id="mainContainer">
            <form id="mentorForm" enctype="multipart/form-data">

                <!-- STEP 1: PROFIL -->
                <div id="step1" class="step-content space-y-4 sm:space-y-6">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 border-b pb-2">Informations Académiques</h3>

                    <!-- Info Étudiant (Read Only) -->
                    <div class="bg-gray-50 rounded-lg p-3 sm:p-4 border border-gray-200">
                        <h4 class="font-medium text-gray-700 mb-1 sm:mb-2 text-xs sm:text-sm uppercase tracking-wide">
                            Vos informations actuelles</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-4 text-xs sm:text-sm"
                            id="studentInfoDisplay">
                            <!-- Chargé via AJAX -->
                            <div class="flex items-center"><i class="fas fa-spinner fa-spin mr-1 sm:mr-2"></i>
                                Chargement...</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Année d'étude actuelle
                                *</label>
                            <select name="mentor_year_of_study" required
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base">
                                <option value="">Sélectionner</option>
                                <option value="3">Licence 3</option>
                                <option value="4">Master 1</option>
                                <option value="5">Master 2</option>
                                <option value="6">Doctorat</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Ajouter des matières
                                *</label>
                            <div class="flex space-x-1 sm:space-x-2">
                                <select id="subjectSelect"
                                    class="flex-1 px-3 sm:px-4 py-2 sm:py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base">
                                    <option value="">Chargement...</option>
                                </select>
                                <button type="button" id="addSubjectBtn"
                                    class="bg-blue-500 text-white px-3 sm:px-4 rounded-lg hover:bg-blue-600 text-sm sm:text-base">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Subjects Container -->
                    <div id="selectedSubjectsContainer"
                        class="flex flex-wrap gap-1 sm:gap-2 min-h-[40px] p-2 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                        <span class="text-gray-400 text-xs sm:text-sm self-center w-full text-center"
                            id="emptySubjectsMsg">Aucune matière sélectionnée</span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Niveau d'expertise global
                            *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 expertise-grid">
                            <label class="cursor-pointer">
                                <input type="radio" name="expertise_level" value="beginner" class="peer sr-only"
                                    required>
                                <div
                                    class="p-3 sm:p-4 rounded-lg border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 text-center transition-all hover:border-blue-300">
                                    <i class="fas fa-seedling text-green-500 text-lg sm:text-xl mb-1"></i>
                                    <div class="text-xs sm:text-sm font-bold">Débutant</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="expertise_level" value="intermediate" class="peer sr-only">
                                <div
                                    class="p-3 sm:p-4 rounded-lg border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 text-center transition-all hover:border-blue-300">
                                    <i class="fas fa-layer-group text-yellow-500 text-lg sm:text-xl mb-1"></i>
                                    <div class="text-xs sm:text-sm font-bold">Intermédiaire</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="expertise_level" value="expert" class="peer sr-only">
                                <div
                                    class="p-3 sm:p-4 rounded-lg border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 text-center transition-all hover:border-blue-300">
                                    <i class="fas fa-crown text-purple-500 text-lg sm:text-xl mb-1"></i>
                                    <div class="text-xs sm:text-sm font-bold">Expert</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Motivation *</label>
                        <textarea name="motivation" rows="3" required
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base"
                            placeholder="Pourquoi voulez-vous devenir mentor ?"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 sm:mb-2">Approche Pédagogique
                            *</label>
                        <textarea name="teaching_approach" rows="3" required
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none text-sm sm:text-base"
                            placeholder="Comment expliquez-vous des concepts difficiles ?"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="button"
                            class="next-step bg-blue-600 text-white px-4 sm:px-6 md:px-8 py-2 sm:py-3 rounded-lg font-bold hover:bg-blue-700 transition flex items-center text-sm sm:text-base">
                            Suivant <i class="fas fa-arrow-right ml-1 sm:ml-2 text-xs sm:text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: DOCUMENTS -->
                <div id="step2" class="step-content space-y-4 sm:space-y-6 hidden">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 border-b pb-2">Documents Justificatifs</h3>

                    <!-- Carte étudiante -->
                    <div
                        class="file-upload border-2 border-dashed border-gray-300 rounded-lg sm:rounded-xl p-4 sm:p-6 text-center hover:border-blue-500 transition-colors bg-gray-50 cursor-pointer">
                        <input type="file" name="student_card" id="studentCardInput" class="hidden"
                            accept="image/*,.pdf" required>
                        <div>
                            <i class="fas fa-id-card text-3xl sm:text-4xl text-gray-400 mb-2 sm:mb-3"></i>
                            <p class="font-bold text-gray-700 text-sm sm:text-base">Carte Étudiante (Obligatoire)</p>
                            <p class="text-xs sm:text-sm text-gray-500 mb-2">Cliquez pour téléverser ou glissez le
                                fichier ici</p>
                        </div>
                        <div id="studentCardName" class="text-xs sm:text-sm text-blue-600 font-medium h-4 sm:h-5 mt-1">
                        </div>
                    </div>

                    <!-- Relevé de notes -->
                    <div
                        class="file-upload border-2 border-dashed border-gray-300 rounded-lg sm:rounded-xl p-4 sm:p-6 text-center hover:border-blue-500 transition-colors bg-gray-50 cursor-pointer">
                        <input type="file" name="transcripts" id="transcriptsInput" class="hidden"
                            accept="image/*,.pdf">
                        <div>
                            <i class="fas fa-file-alt text-3xl sm:text-4xl text-gray-400 mb-2 sm:mb-3"></i>
                            <p class="font-bold text-gray-700 text-sm sm:text-base">Dernier Relevé de Notes (Optionnel)
                            </p>
                        </div>
                        <div id="transcriptsName" class="text-xs sm:text-sm text-blue-600 font-medium h-4 sm:h-5 mt-1">
                        </div>
                    </div>

                    <!-- CV -->
                    <div
                        class="file-upload border-2 border-dashed border-gray-300 rounded-lg sm:rounded-xl p-4 sm:p-6 text-center hover:border-blue-500 transition-colors bg-gray-50 cursor-pointer">
                        <input type="file" name="cv" id="cvInput" class="hidden" accept=".pdf,.doc,.docx">
                        <div>
                            <i class="fas fa-file-pdf text-3xl sm:text-4xl text-gray-400 mb-2 sm:mb-3"></i>
                            <p class="font-bold text-gray-700 text-sm sm:text-base">CV (Optionnel)</p>
                        </div>
                        <div id="cvName" class="text-xs sm:text-sm text-blue-600 font-medium h-4 sm:h-5 mt-1"></div>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between gap-3 sm:gap-0">
                        <button type="button"
                            class="prev-step text-gray-600 hover:text-gray-900 font-medium px-4 sm:px-6 py-2 sm:py-3 text-sm sm:text-base order-2 sm:order-1">
                            <i class="fas fa-arrow-left mr-1 sm:mr-2"></i> Retour
                        </button>
                        <button type="button"
                            class="next-step bg-blue-600 text-white px-4 sm:px-6 md:px-8 py-2 sm:py-3 rounded-lg font-bold hover:bg-blue-700 transition flex items-center justify-center text-sm sm:text-base order-1 sm:order-2">
                            Suivant <i class="fas fa-arrow-right ml-1 sm:ml-2 text-xs sm:text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: RECAP & VALIDATION -->
                <div id="step3" class="step-content space-y-4 sm:space-y-6 hidden">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 border-b pb-2">Validation</h3>

                    <div class="bg-blue-50 p-4 sm:p-6 rounded-lg sm:rounded-xl border border-blue-100">
                        <h4 class="font-bold text-blue-800 mb-2 sm:mb-4 text-sm sm:text-base"><i
                                class="fas fa-check-circle mr-1 sm:mr-2"></i>Récapitulatif</h4>
                        <ul class="space-y-1 sm:space-y-2 text-xs sm:text-sm text-gray-700" id="summaryList">
                            <!-- JS remplira ceci -->
                        </ul>
                    </div>

                    <div class="flex items-start space-x-2 sm:space-x-3 p-3 sm:p-4 bg-gray-50 rounded-lg">
                        <input type="checkbox" id="terms" required
                            class="mt-1 w-4 h-4 text-blue-600 rounded flex-shrink-0">
                        <label for="terms" class="text-xs sm:text-sm text-gray-600 cursor-pointer">
                            Je certifie l'exactitude des informations fournies et je m'engage à respecter la
                            <a href="#" class="text-blue-600 hover:underline">charte du mentor bénévole</a>.
                        </label>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-center gap-3 sm:gap-0">
                        <button type="button"
                            class="prev-step text-gray-600 hover:text-gray-900 font-medium px-4 sm:px-6 py-2 sm:py-3 text-sm sm:text-base order-2 sm:order-1 w-full sm:w-auto">
                            <i class="fas fa-arrow-left mr-1 sm:mr-2"></i> Retour
                        </button>
                        <button type="submit"
                            class="bg-green-600 text-white px-4 sm:px-6 md:px-8 py-3 sm:py-4 rounded-lg font-bold hover:bg-green-700 transition shadow-lg flex items-center justify-center text-sm sm:text-base order-1 sm:order-2 w-full sm:w-auto"
                            id="submitBtn">
                            <i class="fas fa-paper-plane mr-1 sm:mr-2"></i> Soumettre ma candidature
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- Modal Success -->
    <div id="successModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-3 sm:p-4">
        <div class="bg-white rounded-xl sm:rounded-2xl p-4 sm:p-6 md:p-8 max-w-md text-center w-full mx-3 sm:mx-4">
            <div
                class="w-12 h-12 sm:w-16 sm:h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                <i class="fas fa-check text-2xl sm:text-3xl text-green-500"></i>
            </div>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-1 sm:mb-2">Candidature Envoyée !</h3>
            <p class="text-gray-600 mb-4 sm:mb-6 text-sm sm:text-base">Merci ! Votre dossier a été reçu. Notre équipe va
                l'examiner sous 48h.</p>
            <a href="../student_dashboard"
                class="block w-full bg-blue-600 text-white py-2.5 sm:py-3 rounded-lg font-bold hover:bg-blue-700 text-sm sm:text-base">Retour
                au Dashboard</a>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        let currentStep = 1;
        let selectedSubjects = []; // Tableau d'IDs
        let selectedSubjectsNames = []; // Tableau de noms pour affichage

        // 1. Initialisation : Charger infos étudiant et liste matières
        $.get('../../model/api_become_mentor.php', function(data) {
            console.log('Données reçues:', data);
            if (data.success) {
                // --- LOGIQUE DE VÉRIFICATION ---
                if (data.application_status === 'approved') {
                    // Si déjà mentor, redirection directe
                    alert("Félicitations ! Vous êtes déjà Mentor. Redirection vers votre espace.");
                    window.location.href = '../mentor/dashboard';
                    return;
                } else if (data.application_status === 'pending') {
                    // Si en attente, on cache le formulaire et on affiche le message
                    $('#mainContainer').remove(); // Supprime le formulaire du DOM
                    $('#pendingState').removeClass('hidden'); // Affiche le message d'attente
                    return; // On arrête le script ici, pas besoin de charger le reste
                }

                // Si statut 'none', on continue le chargement normal du formulaire...

                // Remplir infos étudiant
                const s = data.student;
                if (!s) {
                    throw new Error("Les données étudiant sont manquantes");
                }
                $('#studentInfoDisplay').html(`
                        <div><span class="text-gray-500">Nom :</span> <span class="font-semibold text-gray-800 truncate">${s.first_name} ${s.last_name}</span></div>
                        <div><span class="text-gray-500">Univ :</span> <span class="font-semibold text-gray-800 truncate">${s.university || 'N/A'}</span></div>
                        <div><span class="text-gray-500">Email :</span> <span class="font-semibold text-gray-800 truncate">${s.email}</span></div>
                    `);

                // Remplir select matières
                const select = $('#subjectSelect');
                select.empty().append('<option value="">Choisir une matière</option>');
                if (data.subjects && Array.isArray(data.subjects)) {
                    data.subjects.forEach(sub => {
                        select.append(`<option value="${sub.id}">${sub.name}</option>`);
                    });
                }
            } else {
                throw new Error(data.error || "Erreur inconnue");
            }
        }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
            console.error('Erreur AJAX:', textStatus, errorThrown);
            console.error('Réponse:', jqXHR.responseText);
            $('#studentInfoDisplay').html(
                '<div class="text-red-500 text-sm">Erreur de chargement des données: ' +
                errorThrown + '</div>');
        }).catch(function(error) {
            console.error('Erreur:', error);
            $('#studentInfoDisplay').html(
                '<div class="text-red-500 text-sm">Erreur: ' + error.message + '</div>');
        });

        // 2. Gestion des matières (Ajout/Suppression)
        $('#addSubjectBtn').click(function() {
            const id = $('#subjectSelect').val();
            const name = $('#subjectSelect option:selected').text();

            if (id && !selectedSubjects.includes(id)) {
                selectedSubjects.push(id);
                selectedSubjectsNames.push(name);
                renderSubjects();
                $('#subjectSelect').val('');
            }
        });

        function renderSubjects() {
            const container = $('#selectedSubjectsContainer');
            if (selectedSubjects.length === 0) {
                $('#emptySubjectsMsg').show();
                container.html(
                    '<span class="text-gray-400 text-xs sm:text-sm self-center w-full text-center" id="emptySubjectsMsg">Aucune matière sélectionnée</span>'
                );
            } else {
                $('#emptySubjectsMsg').hide();
                container.empty();
                selectedSubjects.forEach((id, index) => {
                    const name = selectedSubjectsNames[index];
                    container.append(`
                            <div class="bg-blue-100 text-blue-800 px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm flex items-center">
                                <span class="truncate max-w-[100px] sm:max-w-none">${name}</span>
                                <button type="button" class="ml-1 sm:ml-2 text-blue-500 hover:text-red-500 flex-shrink-0" onclick="removeSubject(${index})">
                                    <i class="fas fa-times text-xs sm:text-sm"></i>
                                </button>
                            </div>
                        `);
                });
            }
        }

        window.removeSubject = function(index) {
            selectedSubjects.splice(index, 1);
            selectedSubjectsNames.splice(index, 1);
            renderSubjects();
        }

        // 3. Navigation Steps
        $('.next-step').click(function() {
            // Validation simple avant de passer
            if (currentStep === 1) {
                if (selectedSubjects.length === 0) {
                    showNotification('Ajoutez au moins une matière.', 'error');
                    return;
                }
                if (!$('textarea[name="motivation"]').val()) {
                    showNotification('Motivation requise.', 'error');
                    return;
                }
            }

            // Transition
            $(`#step${currentStep}`).addClass('hidden');
            $(`.step-circle`).eq(currentStep - 1).removeClass('bg-blue-500 text-white').addClass(
                'bg-green-500 text-white border-green-500').html(
                '<i class="fas fa-check text-xs sm:text-sm"></i>');

            currentStep++;
            $(`#step${currentStep}`).removeClass('hidden');
            $(`.step-circle`).eq(currentStep - 1).removeClass('bg-gray-300 text-gray-600').addClass(
                'bg-blue-500 text-white');

            // Préparer le résumé si on arrive à l'étape 3
            if (currentStep === 3) updateSummary();
        });

        $('.prev-step').click(function() {
            $(`#step${currentStep}`).addClass('hidden');
            $(`.step-circle`).eq(currentStep - 1).removeClass('bg-blue-500 text-white').addClass(
                'bg-gray-300 text-gray-600');

            currentStep--;
            $(`#step${currentStep}`).removeClass('hidden');
            // Restaurer l'état "actif" (bleu) de l'étape précédente qui était "validée" (vert)
            $(`.step-circle`).eq(currentStep - 1).removeClass('bg-green-500 border-green-500').addClass(
                'bg-blue-500 text-white').text(currentStep);
        });

        // 4. Click handler pour file picker + File Input Display Name
        $('.file-upload').on('click', function(e) {
            // Vérifier que ce n'est pas un clic sur un input
            if ($(e.target).is('input')) return;

            const fileInput = $(this).find('input[type="file"]').first();
            if (fileInput.length) {
                fileInput.click();
            }
        });

        $('input[type="file"]').on('change', function(e) {
            e.stopPropagation();
            const name = this.files[0] ? this.files[0].name : '';
            const fileNameDiv = $(this).closest('.file-upload').find('div[id$="Name"]').first();
            fileNameDiv.text(name);
            if (name) {
                $(this).closest('.file-upload').addClass('border-blue-500 bg-blue-50');
                fileNameDiv.removeClass('text-gray-400').addClass('text-blue-600');
            } else {
                $(this).closest('.file-upload').removeClass('border-blue-500 bg-blue-50');
                fileNameDiv.removeClass('text-blue-600').addClass('text-gray-400');
            }
        });

        // 5. Résumé
        function updateSummary() {
            const expertiseLevel = $('input[name="expertise_level"]:checked').val();
            let expertiseText = '';
            switch (expertiseLevel) {
                case 'beginner':
                    expertiseText = 'Débutant';
                    break;
                case 'intermediate':
                    expertiseText = 'Intermédiaire';
                    break;
                case 'expert':
                    expertiseText = 'Expert';
                    break;
            }

            $('#summaryList').html(`
                    <li><strong>Matières :</strong> ${selectedSubjectsNames.join(', ') || 'Aucune'}</li>
                    <li><strong>Niveau :</strong> ${expertiseText}</li>
                    <li><strong>Motivation :</strong> ${$('textarea[name="motivation"]').val().substring(0, 30)}...</li>
                    <li><strong>Carte étudiante :</strong> ${$('#studentCardInput')[0].files[0] ? 'Oui' : 'Non'}</li>
                `);
        }

        // 6. Soumission Formulaire
        $('#mentorForm').on('submit', function(e) {
            e.preventDefault();

            if (!$('#studentCardInput')[0].files[0]) {
                showNotification("La carte étudiante est obligatoire.", 'error');
                return;
            }

            if (!$('#terms').prop('checked')) {
                showNotification("Veuillez accepter les conditions.", 'error');
                return;
            }

            const formData = new FormData(this);
            // Ajouter les matières manuellement car ce n'est pas un input standard
            formData.append('subjects', selectedSubjects.join(','));

            const btn = $('#submitBtn');
            btn.prop('disabled', true).html(
                '<i class="fas fa-spinner fa-spin mr-1 sm:mr-2"></i> Envoi...');

            $.ajax({
                url: '../../model/api_become_mentor.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    console.log('Réponse succès:', response);
                    if (response.success) {
                        $('#successModal').removeClass('hidden');
                    } else {
                        showNotification('Erreur: ' + response.error, 'error');
                        btn.prop('disabled', false).html(
                            '<i class="fas fa-paper-plane mr-1 sm:mr-2"></i> Soumettre ma candidature'
                        );
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Erreur AJAX - Status:', jqXHR.status);
                    console.error('Erreur AJAX - Text Status:', textStatus);
                    console.error('Erreur AJAX - Error Thrown:', errorThrown);
                    console.error('Réponse brute:', jqXHR.responseText);

                    let errorMsg = 'Erreur technique lors de l\'envoi';
                    try {
                        const response = JSON.parse(jqXHR.responseText);
                        if (response.error) {
                            errorMsg = response.error;
                        }
                    } catch (e) {
                        errorMsg = 'Erreur serveur (' + jqXHR.status + '): ' + jqXHR
                            .responseText.substring(0, 100);
                    }

                    showNotification(errorMsg, 'error');
                    btn.prop('disabled', false).html(
                        '<i class="fas fa-paper-plane mr-1 sm:mr-2"></i> Soumettre ma candidature'
                    );
                }
            });
        });

        // Fonction de notification
        function showNotification(message, type = 'info') {
            const bgColor = type === 'error' ? 'bg-red-500' : 'bg-blue-500';
            const notification = $(`
                    <div class="fixed top-3 sm:top-4 right-3 sm:right-4 ${bgColor} text-white px-3 sm:px-4 py-2 sm:py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform text-xs sm:text-sm">
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
                            <span>${message}</span>
                        </div>
                    </div>
                `);

            $('body').append(notification);

            setTimeout(() => {
                notification.removeClass('translate-x-full');
            }, 100);

            setTimeout(() => {
                notification.addClass('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Drag and drop pour les fichiers
        $('.file-upload').on('dragover dragenter', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('border-blue-500 bg-blue-50');
        }).on('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('border-blue-500 bg-blue-50');
        }).on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('border-blue-500 bg-blue-50');

            const input = $(this).find('input[type="file"]');
            const files = e.originalEvent.dataTransfer.files;

            if (input.length && files.length) {
                // Utiliser DataTransfer API
                const dt = new DataTransfer();
                for (let file of files) {
                    dt.items.add(file);
                }
                input[0].files = dt.files;
                input.trigger('change');
            }
        });
    });
    </script>
</body>

</html>