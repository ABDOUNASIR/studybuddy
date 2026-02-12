<?php  include_once '../partials/headerMentor.php'; ?>
<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    <?php include_once 'partials/sidebar.php'; ?>
    <main class="flex-1 md:ml-56 lg:ml-64 p-4 sm:p-6 lg:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6 dark:text-white">Validation des Mentors</h1>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6" id="mentorsGrid">
            <!-- Injecté par JS -->
        </div>
    </main>
</div>
<!-- Document modal -->
<div id="docModal" class="hidden fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center p-2 sm:p-4">
    <div class="bg-white dark:bg-gray-800 w-full h-full max-w-5xl max-h-[90vh] sm:max-h-[85vh] rounded overflow-hidden relative">
        <button onclick="closeDoc()" class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-red-600 text-white p-1.5 sm:p-2 rounded text-sm sm:text-base z-10">Fermer</button>
        <iframe id="docFrame" src="" class="w-full h-full border-0"></iframe>
    </div>
</div>
<script>
    function loadPending() {
        $.get('../../model/admin/api_validation.php?action=list', function(res) {
            const container = $('#mentorsGrid');
            container.empty();
            
            if(res.mentors.length === 0) container.html('<p class="col-span-full text-center text-gray-500 p-4 sm:p-6 text-sm sm:text-base">Aucune demande en attente.</p>');
            
            res.mentors.forEach(m => {
                container.append(`
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-0 mb-3 sm:mb-4">
                            <div class="min-w-0">
                                <h3 class="font-bold text-base sm:text-lg dark:text-white truncate">${m.first_name} ${m.last_name}</h3>
                                <p class="text-xs sm:text-sm text-gray-500 truncate">${m.university}</p>
                            </div>
                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded self-start sm:self-auto">En attente</span>
                        </div>
                        <div class="space-y-1 sm:space-y-2 mb-4 sm:mb-6">
                            <button onclick="viewDocument('../../${m.cv_path}')" class="block text-blue-500 hover:underline text-left text-sm sm:text-base w-full text-left"><i class="fas fa-file-pdf mr-2"></i>Voir le CV</button>
                            <button onclick="viewDocument('../../${m.student_card_path}')" class="block text-blue-500 hover:underline text-left text-sm sm:text-base w-full text-left"><i class="fas fa-id-card mr-2"></i>Carte Étudiante</button>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-2">
                            <button onclick="decision(${m.id}, 'validate')" class="flex-1 bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600 text-sm sm:text-base">Valider</button>
                            <button onclick="decision(${m.id}, 'reject')" class="flex-1 bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600 text-sm sm:text-base">Rejeter</button>
                        </div>
                    </div>
                `);
            });
        }, 'json');
    }

    function decision(id, action) {
        if(confirm('Confirmer cette action ?')) {
            $.post('../../model/admin/api_validation.php', {action, id}, function(res) {
                if(res && res.success) {
                    showToast('Action effectuée', 'success');
                    loadPending();
                } else {
                    showToast(res.error || 'Erreur', 'error');
                }
            }, 'json');
        }
    }

    loadPending();

    function viewDocument(path) {
        $('#docFrame').attr('src', path);
        $('#docModal').removeClass('hidden');
        $('body').css('overflow', 'hidden');
    }

    function closeDoc() {
        $('#docFrame').attr('src', '');
        $('#docModal').addClass('hidden');
        $('body').css('overflow', 'auto');
    }

    // simple admin toast
    function showToast(message, type = 'info') {
        const colors = { success: 'bg-green-500', error: 'bg-red-500', info: 'bg-gray-800' };
        const toast = $(`<div class="fixed bottom-4 sm:bottom-6 right-2 sm:right-6 p-2 sm:p-3 text-white rounded shadow ${colors[type] || colors.info} text-xs sm:text-sm">${message}</div>`);
        $('body').append(toast);
        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 2500);
    }

    // Close modal with Escape key
    $(document).keyup(function(e) {
        if (e.key === "Escape" && !$('#docModal').hasClass('hidden')) {
            closeDoc();
        }
    });
</script>