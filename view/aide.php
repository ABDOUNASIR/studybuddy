<?php
$page_title = 'Aide';
include 'partials/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-6xl">
    <!-- En-tête -->
    <div class="text-center mb-12">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Centre d'Aide StudyBuddy</h1>
        <p class="text-gray-600">Trouvez rapidement les réponses à vos questions</p>

        <!-- Badge gratuité -->
        <div class="inline-flex items-center px-6 py-2 rounded-full bg-purple-100 border border-purple-300 mt-6">
            <span class="text-purple-700 font-medium">💡 Besoin d'aide ? Notre communauté bénévole est là pour
                vous</span>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div class="max-w-2xl mx-auto mb-12">
        <div class="relative">
            <input type="text" placeholder="Rechercher dans l'aide (ex: 'réservation', 'profil', 'mentor')"
                class="w-full px-6 py-4 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
            <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                🔍
            </div>
        </div>
    </div>

    <!-- Sections principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <!-- Étudiants -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                <span class="text-blue-600 text-xl">👨‍🎓</span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Je suis étudiant</h3>
            <p class="text-gray-600 mb-6">Trouvez de l'aide gratuite pour vos études</p>
            <ul class="space-y-3">
                <li><a href="#student-1" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Comment trouver un mentor ?
                    </a></li>
                <li><a href="#student-2" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Réserver une session gratuite
                    </a></li>
                <li><a href="#student-3" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Annuler ou modifier une réservation
                    </a></li>
                <li><a href="#student-4" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Donner un avis et remercier
                    </a></li>
            </ul>
        </div>

        <!-- Mentors -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                <span class="text-green-600 text-xl">🧑‍🏫</span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Je suis mentor</h3>
            <p class="text-gray-600 mb-6">Partagez vos connaissances bénévolement</p>
            <ul class="space-y-3">
                <li><a href="#mentor-1" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Devenir mentor sur StudyBuddy
                    </a></li>
                <li><a href="#mentor-2" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Gérer mes disponibilités
                    </a></li>
                <li><a href="#mentor-3" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Accepter/refuser des réservations
                    </a></li>
                <li><a href="#mentor-4" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Système de reconnaissance
                    </a></li>
            </ul>
        </div>

        <!-- Problèmes courants -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                <span class="text-orange-600 text-xl">❓</span>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Problèmes courants</h3>
            <p class="text-gray-600 mb-6">Solutions rapides aux problèmes fréquents</p>
            <ul class="space-y-3">
                <li><a href="#common-1" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Problèmes de connexion
                    </a></li>
                <li><a href="#common-2" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Session de visioconférence
                    </a></li>
                <li><a href="#common-3" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Signaler un problème
                    </a></li>
                <li><a href="#common-4" class="text-emerald-600 hover:underline flex items-center">
                        <span class="mr-2">→</span> Contactez le support
                    </a></li>
            </ul>
        </div>
    </div>

    <!-- FAQ Détaillée -->
    <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-200 mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Questions Fréquentes (FAQ)</h2>

        <div class="space-y-8">
            <!-- Section Étudiants -->
            <div>
                <h3 id="student-section"
                    class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200 flex items-center">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-lg mr-3">👨‍🎓</span>
                    Pour les étudiants
                </h3>

                <!-- Question 1 -->
                <div id="student-1" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">1</span>
                        Comment trouver un mentor bénévole sur StudyBuddy ?
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex flex-col md:flex-row items-start gap-6">
                            <div class="md:w-1/3">
                                <div class="bg-white p-4 rounded-lg border border-gray-200">
                                    <p class="font-bold text-gray-800 mb-2">Étapes :</p>
                                    <ol class="list-decimal pl-5 space-y-2 text-sm">
                                        <li>Connectez-vous à votre compte</li>
                                        <li>Allez dans "Rechercher un mentor"</li>
                                        <li>Utilisez les filtres (matière, disponibilité...)</li>
                                        <li>Consultez les profils et notes</li>
                                        <li>Réservez un créneau gratuit</li>
                                    </ol>
                                </div>
                            </div>
                            <div class="md:w-2/3">
                                <p class="text-gray-700 mb-4">
                                    StudyBuddy met à votre disposition des <strong>étudiants expérimentés
                                        bénévoles</strong> prêts à vous aider gratuitement. Utilisez notre système de
                                    filtres avancés pour trouver le mentor parfait pour vos besoins.
                                </p>

                                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mt-4">
                                    <p class="font-bold text-emerald-800 mb-1">💡 Conseil :</p>
                                    <p class="text-emerald-700 text-sm">
                                        Vérifiez les badges des mentors (ex: "Mentor 5 étoiles", "Spécialiste Maths") et
                                        lisez les avis des autres étudiants.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div id="student-2" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">2</span>
                        Comment réserver une session gratuite ?
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex items-start mb-4">
                            <div class="flex-shrink-0 mr-4">
                                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                    <span class="text-emerald-600">🎯</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-gray-700">
                                    La réservation sur StudyBuddy est <strong>100% gratuite</strong>. Voici le processus
                                    :
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <span class="text-blue-600">1</span>
                                </div>
                                <h5 class="font-bold text-gray-800 text-sm mb-2">Sélection</h5>
                                <p class="text-xs text-gray-600">Choisissez un mentor disponible</p>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <span class="text-blue-600">2</span>
                                </div>
                                <h5 class="font-bold text-gray-800 text-sm mb-2">Créneau</h5>
                                <p class="text-xs text-gray-600">Sélectionnez date/heure</p>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <span class="text-blue-600">3</span>
                                </div>
                                <h5 class="font-bold text-gray-800 text-sm mb-2">Détails</h5>
                                <p class="text-xs text-gray-600">Précisez matière et objectif</p>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div
                                    class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <span class="text-blue-600">4</span>
                                </div>
                                <h5 class="font-bold text-gray-800 text-sm mb-2">Confirmation</h5>
                                <p class="text-xs text-gray-600">Attendez la confirmation du mentor</p>
                            </div>
                        </div>

                        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mt-6">
                            <p class="text-yellow-800 font-medium">
                                ⚠️ <strong>Important :</strong> Les mentors sont bénévoles. Merci de respecter leur
                                temps et d'annuler à l'avance si vous ne pouvez pas venir.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Question 3 -->
                <div id="student-3" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">3</span>
                        Puis-je annuler ou modifier une réservation ?
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <p class="text-gray-700 mb-4">
                            Oui, vous pouvez annuler ou modifier une réservation, mais il y a certaines limites par
                            respect pour le temps des mentors bénévoles.
                        </p>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="py-3 px-4 text-left font-bold text-gray-700 border-b">Délai avant la
                                            session</th>
                                        <th class="py-3 px-4 text-left font-bold text-gray-700 border-b">Annulation</th>
                                        <th class="py-3 px-4 text-left font-bold text-gray-700 border-b">Modification
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 border-b">Plus de 24h</td>
                                        <td class="py-3 px-4 border-b text-emerald-600 font-medium">✅ Illimitée</td>
                                        <td class="py-3 px-4 border-b text-emerald-600 font-medium">✅ Illimitée</td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 border-b">2 à 24h</td>
                                        <td class="py-3 px-4 border-b text-orange-600 font-medium">⚠️ Limité à 2/mois
                                        </td>
                                        <td class="py-3 px-4 border-b text-orange-600 font-medium">⚠️ Avec accord mentor
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 border-b">Moins de 2h</td>
                                        <td class="py-3 px-4 border-b text-red-600 font-medium">❌ Non recommandé</td>
                                        <td class="py-3 px-4 border-b text-red-600 font-medium">❌ Impossible</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <p class="text-gray-700 text-sm">
                                Pour annuler ou modifier, allez dans "Mes réservations" → Sélectionnez la session →
                                "Annuler" ou "Modifier".
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Mentors -->
            <div>
                <h3 id="mentor-section"
                    class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200 flex items-center">
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-lg mr-3">🧑‍🏫</span>
                    Pour les mentors
                </h3>

                <!-- Question 1 -->
                <div id="mentor-1" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">1</span>
                        Comment devenir mentor bénévole sur StudyBuddy ?
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex flex-col md:flex-row items-start gap-6">
                            <div class="md:w-2/3">
                                <p class="text-gray-700 mb-4">
                                    Pour devenir mentor sur StudyBuddy, vous devez suivre un processus de validation
                                    pour garantir la qualité de notre plateforme d'entraide gratuite.
                                </p>

                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <div
                                                class="w-6 h-6 bg-emerald-100 rounded-full flex items-center justify-center">
                                                <span class="text-emerald-600 text-sm">1</span>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-800">Inscription comme mentor</p>
                                            <p class="text-sm text-gray-600">Remplissez le formulaire d'inscription
                                                détaillé</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <div
                                                class="w-6 h-6 bg-emerald-100 rounded-full flex items-center justify-center">
                                                <span class="text-emerald-600 text-sm">2</span>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-800">Soumission des documents</p>
                                            <p class="text-sm text-gray-600">CV, preuves de diplômes, carte étudiante
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <div
                                                class="w-6 h-6 bg-emerald-100 rounded-full flex items-center justify-center">
                                                <span class="text-emerald-600 text-sm">3</span>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-800">Validation par l'équipe</p>
                                            <p class="text-sm text-gray-600">Examen sous 2-3 jours ouvrables</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mt-1">
                                            <div
                                                class="w-6 h-6 bg-emerald-100 rounded-full flex items-center justify-center">
                                                <span class="text-emerald-600 text-sm">4</span>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-800">Accès au tableau de bord mentor</p>
                                            <p class="text-sm text-gray-600">Commencez à aider des étudiants
                                                bénévolement</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="md:w-1/3">
                                <div class="bg-white p-5 rounded-lg border border-gray-300">
                                    <h5 class="font-bold text-gray-800 mb-3">📋 Critères de validation</h5>
                                    <ul class="space-y-2 text-sm">
                                        <li class="flex items-start">
                                            <span class="text-emerald-500 mr-2">✓</span>
                                            <span>Étudiant en cycle supérieur ou diplômé</span>
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-emerald-500 mr-2">✓</span>
                                            <span>Compétences vérifiables dans vos matières</span>
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-emerald-500 mr-2">✓</span>
                                            <span>Motivation claire pour le bénévolat</span>
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-emerald-500 mr-2">✓</span>
                                            <span>Disponibilité régulière (minimum 2h/semaine)</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div id="mentor-2" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">2</span>
                        Comment gérer mes disponibilités bénévoles ?
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex items-start mb-6">
                            <div class="flex-shrink-0 mr-4">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <span class="text-green-600">📅</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-gray-700">
                                    En tant que mentor bénévole, vous contrôlez complètement vos disponibilités. Vous
                                    pouvez définir des créneaux récurrents ou ponctuels.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white p-5 rounded-lg border border-gray-200">
                                <h5 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <span class="text-blue-500 mr-2">🔄</span>
                                    Disponibilités récurrentes
                                </h5>
                                <p class="text-sm text-gray-600 mb-4">
                                    Ex: "Tous les lundis de 14h à 16h"
                                </p>
                                <ul class="space-y-2 text-sm">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        <span>Idéal pour une routine régulière</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        <span>Économise du temps de configuration</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        <span>Modifiable à tout moment</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-white p-5 rounded-lg border border-gray-200">
                                <h5 class="font-bold text-gray-800 mb-3 flex items-center">
                                    <span class="text-purple-500 mr-2">🎯</span>
                                    Créneaux ponctuels
                                </h5>
                                <p class="text-sm text-gray-600 mb-4">
                                    Ex: "Le 15 février de 10h à 12h"
                                </p>
                                <ul class="space-y-2 text-sm">
                                    <li class="flex items-start">
                                        <span class="text-purple-500 mr-2">•</span>
                                        <span>Pour disponibilités exceptionnelles</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-purple-500 mr-2">•</span>
                                        <span>Flexibilité maximale</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-purple-500 mr-2">•</span>
                                        <span>Planification à court terme</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-6">
                            <p class="text-gray-700 text-sm">
                                Pour gérer vos disponibilités : Tableau de bord mentor → "Mes disponibilités" → "Ajouter
                                un créneau".
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Problèmes courants -->
            <div>
                <h3 id="common-section"
                    class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200 flex items-center">
                    <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-lg mr-3">❓</span>
                    Problèmes courants
                </h3>

                <!-- Question 1 -->
                <div id="common-1" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">1</span>
                        Je n'arrive pas à me connecter à mon compte
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h5 class="font-bold text-gray-800 mb-3">Problèmes courants et solutions :</h5>

                                <div class="space-y-4">
                                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                                        <h6 class="font-medium text-gray-800 mb-2">Mot de passe oublié</h6>
                                        <p class="text-sm text-gray-600 mb-2">Utilisez le lien "Mot de passe oublié" sur
                                            la page de connexion.</p>
                                        <a href="/forgot-password"
                                            class="text-emerald-600 text-sm hover:underline">Réinitialiser mon mot de
                                            passe →</a>
                                    </div>

                                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                                        <h6 class="font-medium text-gray-800 mb-2">Email non reconnu</h6>
                                        <p class="text-sm text-gray-600">Vérifiez l'orthographe de votre email ou créez
                                            un nouveau compte.</p>
                                    </div>

                                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                                        <h6 class="font-medium text-gray-800 mb-2">Compte désactivé</h6>
                                        <p class="text-sm text-gray-600">Contactez le support si votre compte a été
                                            suspendu.</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="bg-emerald-50 p-5 rounded-lg border border-emerald-200 h-full">
                                    <h5 class="font-bold text-emerald-800 mb-3">📱 Connexion rapide</h5>
                                    <p class="text-emerald-700 mb-4 text-sm">
                                        Essayez ces étapes rapides :
                                    </p>
                                    <ol class="list-decimal pl-5 space-y-2 text-sm text-emerald-700">
                                        <li>Videz le cache de votre navigateur</li>
                                        <li>Désactivez les extensions (adblockers)</li>
                                        <li>Essayez un autre navigateur</li>
                                        <li>Vérifiez votre connexion internet</li>
                                        <li>Réessayez dans quelques minutes</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div id="common-2" class="mb-8">
                    <h4 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span
                            class="w-6 h-6 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm mr-3">2</span>
                        Problèmes avec la visioconférence
                    </h4>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex items-start mb-6">
                            <div class="flex-shrink-0 mr-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600">🎥</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-gray-700">
                                    StudyBuddy utilise Jitsi Meet pour les sessions de visioconférence gratuites. Voici
                                    les solutions aux problèmes les plus courants :
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                                    <span class="text-red-600">🔇</span>
                                </div>
                                <h6 class="font-bold text-gray-800 mb-2">Pas de son</h6>
                                <ul class="text-xs text-gray-600 space-y-1">
                                    <li>Vérifiez le volume</li>
                                    <li>Sélectionnez le bon microphone</li>
                                    <li>Autorisez l'accès au microphone</li>
                                </ul>
                            </div>

                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                                    <span class="text-red-600">📹</span>
                                </div>
                                <h6 class="font-bold text-gray-800 mb-2">Pas de vidéo</h6>
                                <ul class="text-xs text-gray-600 space-y-1">
                                    <li>Autorisez l'accès à la caméra</li>
                                    <li>Sélectionnez la bonne caméra</li>
                                    <li>Vérifiez qu'une autre app ne l'utilise pas</li>
                                </ul>
                            </div>

                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                                    <span class="text-red-600">🚫</span>
                                </div>
                                <h6 class="font-bold text-gray-800 mb-2">Ne peut pas rejoindre</h6>
                                <ul class="text-xs text-gray-600 space-y-1">
                                    <li>Vérifiez le lien de la session</li>
                                    <li>Essayez un autre navigateur</li>
                                    <li>Désactivez le VPN</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-6 bg-blue-50 p-4 rounded-lg">
                            <p class="text-blue-700 text-sm">
                                <strong>Alternative :</strong> Si Jitsi ne fonctionne pas, vous pouvez utiliser un autre
                                outil (Zoom, Teams, etc.) et partager le lien dans le chat de la session.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact support -->
    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-2xl p-8 text-white">
        <div class="flex flex-col lg:flex-row items-center justify-between">
            <div class="mb-8 lg:mb-0 lg:mr-8">
                <h2 class="text-2xl font-bold mb-4">Vous n'avez pas trouvé de réponse ?</h2>
                <p class="mb-6 max-w-2xl">
                    Notre équipe d'entraide est là pour vous. Contactez-nous et nous vous répondrons dans les plus brefs
                    délais.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="mailto:support@studybuddy.fr"
                        class="px-6 py-3 bg-white text-emerald-600 rounded-lg hover:bg-gray-100 transition-colors font-medium text-center">
                        📧 support@studybuddy.fr
                    </a>
                    <a href="/contact"
                        class="px-6 py-3 bg-emerald-700 text-white rounded-lg hover:bg-emerald-800 transition-colors font-medium text-center">
                        📞 Formulaire de contact
                    </a>
                </div>
            </div>
            <div class="flex-shrink-0">
                <div class="w-48 h-48 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-6xl">💬</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Ressources supplémentaires -->
    <div class="mt-12">
        <h3 class="text-xl font-bold text-gray-900 mb-6">Ressources supplémentaires</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="/legal/privacy"
                class="bg-white p-6 rounded-xl border border-gray-200 hover:border-emerald-300 hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                    <span class="text-emerald-600">🔒</span>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Confidentialité</h4>
                <p class="text-gray-600 text-sm">Comment nous protégeons vos données</p>
            </a>

            <a href="confidentialite"
                class="bg-white p-6 rounded-xl border border-gray-200 hover:border-emerald-300 hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <span class="text-blue-600">📋</span>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Conditions d'utilisation</h4>
                <p class="text-gray-600 text-sm">Règles de notre plateforme gratuite</p>
            </a>

            <a href="cookies"
                class="bg-white p-6 rounded-xl border border-gray-200 hover:border-emerald-300 hover:shadow-md transition-all">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <span class="text-orange-600">🍪</span>
                </div>
                <h4 class="font-bold text-gray-900 mb-2">Politique cookies</h4>
                <p class="text-gray-600 text-sm">Comment nous utilisons les cookies</p>
            </a>
        </div>
    </div>
</div>

<script>
// Script pour la gestion du défilement fluide vers les ancres
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll pour les liens d'ancrage
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Simulation de la recherche
    const searchInput = document.querySelector('input[type="text"]');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.toLowerCase();
                alert(
                    `Recherche simulée pour : "${query}"\n\nDans une implémentation réelle, cela filtrerait les questions FAQ.`
                );
            }
        });
    }
});
</script>

<?php include 'partials/footer.php'; ?>