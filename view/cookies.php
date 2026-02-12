<?php
$page_title = 'Cookies';
include 'partials/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-4xl">
    <!-- En-tête -->
    <div class="text-center mb-12">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Politique relative aux Cookies</h1>
        <p class="text-gray-600">Dernière mise à jour : 6 février 2024</p>

        <!-- Badge gratuité -->
        <div class="inline-flex items-center px-6 py-2 rounded-full bg-orange-100 border border-orange-300 mt-6">
            <span class="text-orange-700 font-medium">🍪 Nous utilisons des cookies uniquement pour améliorer votre
                expérience</span>
        </div>
    </div>

    <!-- Introduction -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-200">
        <p class="text-gray-700">
            StudyBuddy utilise des cookies et technologies similaires pour assurer le bon fonctionnement de notre
            plateforme d'entraide étudiante gratuite, personnaliser votre expérience et analyser l'utilisation du site.
        </p>
    </div>

    <!-- Bannière cookies (simulée pour démonstration) -->
    <div id="cookieConsentBanner" class="fixed bottom-0 left-0 right-0 bg-gray-900 text-white p-4 z-50 shadow-lg"
        x-data="{ show: true }" x-show="show">
        <div class="container mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0 md:mr-6">
                    <p class="text-sm md:text-base">
                        StudyBuddy utilise des cookies nécessaires pour fonctionner et des cookies analytiques pour
                        améliorer notre plateforme gratuite.
                        <a href="/legal/cookies" class="text-emerald-300 hover:underline ml-1">En savoir plus</a>
                    </p>
                </div>
                <div class="flex space-x-3">
                    <button @click="show = false"
                        class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-colors text-sm font-medium">
                        Refuser les non-essentiels
                    </button>
                    <button @click="show = false"
                        class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors text-sm font-medium">
                        Tout accepter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sections -->
    <div class="space-y-10">
        <!-- Section 1 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-orange-100 text-orange-700 rounded-full flex items-center justify-center mr-3">1</span>
                Que sont les cookies ?
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center">
                            <span class="text-orange-500 text-4xl">🍪</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-700 mb-4">
                            Les cookies sont de petits fichiers texte stockés sur votre appareil lorsque vous visitez un
                            site web. Ils sont largement utilisés pour faire fonctionner les sites web ou les faire
                            fonctionner plus efficacement, ainsi que pour fournir des informations aux propriétaires du
                            site.
                        </p>
                        <p class="text-gray-700">
                            Sur StudyBuddy, nous utilisons des cookies <strong>uniquement pour améliorer votre
                                expérience</strong> sur notre plateforme gratuite, et non pour la publicité ou le
                            ciblage commercial.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-orange-100 text-orange-700 rounded-full flex items-center justify-center mr-3">2</span>
                Types de cookies que nous utilisons
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-4 px-6 text-left font-bold text-gray-700 border-b">Type</th>
                                <th class="py-4 px-6 text-left font-bold text-gray-700 border-b">Nom</th>
                                <th class="py-4 px-6 text-left font-bold text-gray-700 border-b">Finalité</th>
                                <th class="py-4 px-6 text-left font-bold text-gray-700 border-b">Durée</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Cookies strictement nécessaires -->
                            <tr class="hover:bg-gray-50 bg-emerald-50">
                                <td class="py-4 px-6 border-b font-medium">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                        🔐 Nécessaire
                                    </span>
                                </td>
                                <td class="py-4 px-6 border-b">
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">session</code>,
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">XSRF-TOKEN</code>
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    Authentification, sécurité, prévention des attaques CSRF
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    Session
                                </td>
                            </tr>

                            <!-- Cookies de préférences -->
                            <tr class="hover:bg-gray-50 bg-blue-50">
                                <td class="py-4 px-6 border-b font-medium">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        ⚙️ Préférences
                                    </span>
                                </td>
                                <td class="py-4 px-6 border-b">
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">theme</code>,
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">language</code>
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    Mémoriser vos préférences (thème sombre/clair, langue)
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    1 an
                                </td>
                            </tr>

                            <!-- Cookies analytiques -->
                            <tr class="hover:bg-gray-50 bg-purple-50">
                                <td class="py-4 px-6 border-b font-medium">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        📊 Analytique
                                    </span>
                                </td>
                                <td class="py-4 px-6 border-b">
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">_ga</code>,
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">_gat</code>
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    Mesurer l'audience, améliorer la plateforme
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    2 ans
                                </td>
                            </tr>

                            <!-- Cookies de fonctionnalité -->
                            <tr class="hover:bg-gray-50 bg-yellow-50">
                                <td class="py-4 px-6 border-b font-medium">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        🚀 Fonctionnalité
                                    </span>
                                </td>
                                <td class="py-4 px-6 border-b">
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">notifications</code>,
                                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">calendar_view</code>
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    Améliorer l'expérience utilisateur (notifications, vue calendrier)
                                </td>
                                <td class="py-4 px-6 border-b text-gray-700">
                                    30 jours
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-5 rounded-lg border border-gray-200">
                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mb-4">
                            <span class="text-emerald-600">✅</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Cookies nécessaires</h4>
                        <p class="text-sm text-gray-600">
                            Indispensables au fonctionnement de StudyBuddy. Ils ne peuvent pas être désactivés.
                        </p>
                    </div>
                    <div class="bg-white p-5 rounded-lg border border-gray-200">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                            <span class="text-purple-600">📊</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Cookies analytiques</h4>
                        <p class="text-sm text-gray-600">
                            Optionnels. Nous aident à comprendre comment vous utilisez notre plateforme gratuite pour
                            l'améliorer.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-orange-100 text-orange-700 rounded-full flex items-center justify-center mr-3">3</span>
                Gestion de vos préférences cookies
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <p class="text-gray-700 mb-6">
                    Vous pouvez contrôler et/ou supprimer les cookies comme vous le souhaitez. Vous pouvez supprimer
                    tous les cookies déjà présents sur votre ordinateur et configurer la plupart des navigateurs pour
                    les empêcher d'être enregistrés.
                </p>

                <div class="bg-white rounded-lg border border-gray-300 overflow-hidden">
                    <!-- En-tête du panneau de contrôle -->
                    <div class="bg-gray-100 px-6 py-4 border-b border-gray-300">
                        <h3 class="font-bold text-gray-800 text-lg">Panneau de contrôle des cookies</h3>
                        <p class="text-gray-600 text-sm">Gérez vos préférences pour notre plateforme</p>
                    </div>

                    <!-- Contrôles -->
                    <div class="p-6">
                        <!-- Cookie nécessaire (toujours activé) -->
                        <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-200">
                            <div>
                                <div class="flex items-center mb-2">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 mr-3">
                                        🔐 Nécessaire
                                    </span>
                                    <h4 class="font-bold text-gray-800">Cookies essentiels</h4>
                                </div>
                                <p class="text-gray-600 text-sm">
                                    Nécessaires au fonctionnement de StudyBuddy (authentification, sécurité)
                                </p>
                            </div>
                            <div>
                                <span
                                    class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-sm font-medium cursor-not-allowed">
                                    Toujours activé
                                </span>
                            </div>
                        </div>

                        <!-- Cookie analytique (choix) -->
                        <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-200">
                            <div>
                                <div class="flex items-center mb-2">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 mr-3">
                                        📊 Analytique
                                    </span>
                                    <h4 class="font-bold text-gray-800">Cookies analytiques</h4>
                                </div>
                                <p class="text-gray-600 text-sm">
                                    Nous aident à améliorer StudyBuddy en comprenant son utilisation
                                </p>
                            </div>
                            <div x-data="{ analytics: true }">
                                <button @click="analytics = !analytics"
                                    :class="analytics ? 'bg-emerald-500' : 'bg-gray-300'"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                    <span :class="analytics ? 'translate-x-6' : 'translate-x-1'"
                                        class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Cookie fonctionnalité (choix) -->
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="flex items-center mb-2">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mr-3">
                                        🚀 Fonctionnalité
                                    </span>
                                    <h4 class="font-bold text-gray-800">Cookies de fonctionnalité</h4>
                                </div>
                                <p class="text-gray-600 text-sm">
                                    Mémorisent vos préférences (thème, langue, notifications)
                                </p>
                            </div>
                            <div x-data="{ functional: true }">
                                <button @click="functional = !functional"
                                    :class="functional ? 'bg-emerald-500' : 'bg-gray-300'"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                    <span :class="functional ? 'translate-x-6' : 'translate-x-1'"
                                        class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-300 flex justify-between">
                        <button
                            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                            Refuser tout (sauf essentiels)
                        </button>
                        <button
                            class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors font-medium">
                            Enregistrer mes préférences
                        </button>
                    </div>
                </div>

                <!-- Instructions navigateurs -->
                <div class="mt-8">
                    <h4 class="font-bold text-gray-800 mb-4">Comment gérer les cookies via votre navigateur :</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center mb-3">
                                <span class="text-blue-500 mr-2">🌐</span>
                                <h5 class="font-bold text-gray-800">Chrome</h5>
                            </div>
                            <p class="text-sm text-gray-600">Paramètres → Confidentialité et sécurité → Cookies</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center mb-3">
                                <span class="text-blue-500 mr-2">🦊</span>
                                <h5 class="font-bold text-gray-800">Firefox</h5>
                            </div>
                            <p class="text-sm text-gray-600">Options → Vie privée et sécurité → Cookies</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center mb-3">
                                <span class="text-blue-500 mr-2">🛡️</span>
                                <h5 class="font-bold text-gray-800">Safari</h5>
                            </div>
                            <p class="text-sm text-gray-600">Préférences → Confidentialité → Gestion des cookies</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-center mb-3">
                                <span class="text-blue-500 mr-2">⚡</span>
                                <h5 class="font-bold text-gray-800">Edge</h5>
                            </div>
                            <p class="text-sm text-gray-600">Paramètres → Cookies et autorisations</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-orange-100 text-orange-700 rounded-full flex items-center justify-center mr-3">4</span>
                Cookies tiers
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="bg-white p-5 rounded-lg border border-gray-300">
                    <h4 class="font-bold text-gray-800 mb-3">Services externes utilisés par StudyBuddy</h4>
                    <p class="text-gray-700 mb-6">
                        Pour fournir notre plateforme gratuite, nous utilisons certains services externes qui peuvent
                        déposer leurs propres cookies :
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center">
                                    <span class="text-blue-600">📊</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h5 class="font-bold text-gray-800">Google Analytics</h5>
                                <p class="text-sm text-gray-600">
                                    Nous utilisons Google Analytics pour comprendre comment notre plateforme est
                                    utilisée et l'améliorer. Ces cookies collectent des données anonymisées.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center">
                                    <span class="text-green-600">🎥</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h5 class="font-bold text-gray-800">Jitsi Meet</h5>
                                <p class="text-sm text-gray-600">
                                    Pour les sessions de visioconférence gratuites, Jitsi peut déposer des cookies
                                    techniques nécessaires au bon fonctionnement des appels.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-8 h-8 bg-purple-100 rounded flex items-center justify-center">
                                    <span class="text-purple-600">🔔</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h5 class="font-bold text-gray-800">Pusher</h5>
                                <p class="text-sm text-gray-600">
                                    Pour les notifications en temps réel et la messagerie, Pusher utilise des cookies
                                    techniques pour maintenir les connexions WebSocket.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact -->
        <section class="bg-white rounded-xl shadow-sm p-8 border border-gray-200 mt-12">
            <div class="text-center">
                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-orange-600 text-2xl">❓</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Questions sur les cookies ?</h3>
                <p class="text-gray-600 mb-6">Notre équipe est disponible pour répondre à vos questions</p>
                <a href="mailto:cookies@studybuddy.fr"
                    class="inline-flex items-center px-6 py-3 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors font-medium">
                    Nous contacter
                </a>
            </div>
        </section>
    </div>
</div>

<?php include 'partials/footer.php'; ?>