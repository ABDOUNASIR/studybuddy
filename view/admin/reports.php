<?php include_once '../partials/headerMentor.php'; ?>
<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
    <?php include_once 'partials/sidebar.php'; ?>
    <main class="flex-1 md:ml-56 lg:ml-64 p-4 sm:p-6 lg:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6 dark:text-white">Gestion des Signalements</h1>
        <div class="space-y-3 sm:space-y-4" id="reportsList"></div>
    </main>
</div>
<script>
    function loadReports() {
        $.get('../../model/admin/api_reports.php?action=list', function(res) {
            const container = $('#reportsList').empty();
            if(res.reports.length === 0) container.html('<p class="text-center text-gray-500 p-4 sm:p-6 text-sm sm:text-base">Aucun signalement.</p>');
            
            res.reports.forEach(r => {
                const color = r.status === 'pending' ? 'bg-red-50 dark:bg-red-900/10 border-red-200 dark:border-red-700' : 'bg-green-50 dark:bg-green-900/10 border-green-200 dark:border-green-700 opacity-75';
                container.append(`
                    <div class="${color} border rounded-xl p-4 sm:p-6 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-2">
                            <h3 class="font-bold text-base sm:text-lg text-gray-800 dark:text-white truncate">${r.title}</h3>
                            <span class="text-xs uppercase font-bold text-gray-500 dark:text-gray-300 px-2 py-1 rounded-full ${r.status === 'pending' ? 'bg-red-100 dark:bg-red-800/30 text-red-800 dark:text-red-300' : 'bg-green-100 dark:bg-green-800/30 text-green-800 dark:text-green-300'} self-start">${r.status === 'pending' ? 'En attente' : r.status}</span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 mb-3 sm:mb-4 text-sm sm:text-base line-clamp-3">${r.description}</p>
                        <div class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mb-3 sm:mb-4">
                            Signalé par <strong class="text-gray-700 dark:text-gray-300">${r.reporter}</strong> contre <strong class="text-gray-700 dark:text-gray-300">${r.reported}</strong> le ${new Date(r.created_at).toLocaleDateString()}
                        </div>
                        ${r.status === 'pending' ? `
                            <div class="flex flex-col sm:flex-row gap-2 sm:gap-2">
                                <button onclick="resolve(${r.id}, 'resolved')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm sm:text-base transition-colors">Résoudre</button>
                                <button onclick="resolve(${r.id}, 'dismissed')" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm sm:text-base transition-colors">Ignorer</button>
                            </div>
                        ` : ''}
                    </div>
                `);
            });
        }, 'json');
    }

    function resolve(id, status) {
        $.post('../../model/admin/api_reports.php', {action: 'resolve', id, status}, loadReports, 'json');
    }

    loadReports();
</script>