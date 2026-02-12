<?php
$page_title = 'Conditions';
include 'partials/header.php';
?>

<div class="container mx-auto px-4 py-12 max-w-4xl">
    <!-- En-tête -->
    <div class="text-center mb-12">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Conditions d'Utilisation</h1>
        <p class="text-gray-600">Dernière mise à jour : 6 février 2024</p>

        <!-- Badge gratuité -->
        <div class="inline-flex items-center px-6 py-2 rounded-full bg-blue-100 border border-blue-300 mt-6">
            <span class="text-blue-700 font-medium">🤝 Plateforme basée sur l'entraide bénévole et la bonne foi</span>
        </div>
    </div>

    <!-- Avertissement -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8 rounded-r-lg">
        <div class="flex">
            <div class="flex-shrink-0 text-blue-500 text-2xl mr-4">⚠️</div>
            <div>
                <p class="font-bold text-blue-800 mb-2">Conditions d'utilisation de StudyBuddy</p>
                <p class="text-blue-700">
                    En utilisant StudyBuddy, vous acceptez ces conditions. StudyBuddy est une plateforme <strong>100%
                        gratuite</strong> basée sur le bénévolat et l'entraide étudiante. Toute transaction financière
                    entre utilisateurs est strictement interdite.
                </p>
            </div>
        </div>
    </div>

    <!-- Sections -->
    <div class="space-y-10">
        <!-- Section 1 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">1</span>
                Acceptation des conditions
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <p class="text-gray-700 mb-4">
                    En créant un compte ou en utilisant StudyBuddy, vous déclarez avoir <strong>au moins 16 ans</strong>
                    (ou l'âge de la majorité numérique dans votre pays) et acceptez d'être lié par ces conditions.
                </p>

                <div class="bg-white p-5 rounded-lg border border-gray-300 mt-4">
                    <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                        <span class="text-emerald-500 mr-2">✅</span> Vous acceptez de :
                    </h4>
                    <ul class="list-disc pl-5 space-y-2 text-gray-700">
                        <li>Fournir des informations exactes et à jour</li>
                        <li>Maintenir la confidentialité de votre compte</li>
                        <li>Respecter tous les utilisateurs et leurs droits</li>
                        <li>Ne pas contourner le système de bénévolat pour des transactions financières</li>
                        <li>Signaler tout comportement inapproprié</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Section 2 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">2</span>
                Nature du service
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-start mb-6">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                            <span class="text-emerald-600">🎓</span>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-bold text-gray-800 mb-2">Plateforme d'entraide bénévole</h3>
                        <p class="text-gray-700">
                            StudyBuddy est une plateforme de mise en relation qui facilite le partage gratuit de
                            connaissances entre étudiants. <strong>Aucune transaction financière</strong> n'est
                            autorisée entre utilisateurs.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mb-3">
                            <span class="text-orange-600">⚠️</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Non-garantie de résultats</h4>
                        <p class="text-sm text-gray-600">
                            StudyBuddy ne garantit pas les résultats académiques. Les mentors partagent leurs
                            connaissances bénévolement sans responsabilité sur les résultats.
                        </p>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-gray-200">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mb-3">
                            <span class="text-orange-600">🎯</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Validation des mentors</h4>
                        <p class="text-sm text-gray-600">
                            Nous vérifions les profils mentors mais ne pouvons garantir l'expertise absolue. Les
                            étudiants sont invités à consulter les avis.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">3</span>
                Responsabilités des utilisateurs
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <!-- Responsabilités des mentors -->
                <div class="mb-8">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center">
                        <span class="text-emerald-500 mr-2">🧑‍🏫</span> Responsabilités des mentors bénévoles
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <span class="text-emerald-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Fournir une aide académique dans le respect des règles de votre
                                établissement</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-emerald-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Respecter les créneaux réservés et prévenir en cas
                                d'empêchement</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-emerald-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Maintenir un comportement professionnel et bienveillant</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-emerald-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Ne pas partager de contenu protégé par le droit d'auteur</span>
                        </div>
                    </div>
                </div>

                <!-- Responsabilités des étudiants -->
                <div>
                    <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center">
                        <span class="text-blue-500 mr-2">👨‍🎓</span> Responsabilités des étudiants
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <span class="text-blue-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Respecter le temps et le bénévolat des mentors</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Annuler à l'avance si vous ne pouvez pas assister à une
                                session</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Fournir un retour constructif et des remerciements</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-500 mt-1 mr-2">•</span>
                            <span class="text-gray-700">Ne pas demander aux mentors de faire vos devoirs à votre
                                place</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">4</span>
                Contenu et propriété intellectuelle
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="bg-white p-5 rounded-lg border border-gray-300">
                    <h4 class="font-bold text-gray-800 mb-3">📚 Droits sur le contenu partagé</h4>
                    <p class="text-gray-700 mb-4">
                        Vous conservez les droits sur le contenu que vous partagez. En le partageant sur StudyBuddy,
                        vous accordez une licence non-exclusive pour l'utilisation dans le cadre de la plateforme.
                    </p>

                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mt-4">
                        <p class="font-bold text-red-800 mb-2">Interdictions strictes :</p>
                        <ul class="list-disc pl-5 text-red-700 space-y-1">
                            <li>Contenu plagiaire ou protégé par droits d'auteur</li>
                            <li>Solutions complètes d'examens ou de devoirs</li>
                            <li>Contenu inapproprié, discriminatoire ou illégal</li>
                            <li>Publicité ou promotion commerciale</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 5 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">5</span>
                Suspension et résiliation
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <p class="text-gray-700 mb-6">
                    StudyBuddy se réserve le droit de suspendre ou résilier votre compte en cas de violation de ces
                    conditions. Les motifs incluent :
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-lg border border-red-200">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                            <span class="text-red-600">💸</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Transactions financières</h4>
                        <p class="text-sm text-gray-600">Tentative de monétisation des sessions bénévoles</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-red-200">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                            <span class="text-red-600">👎</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Comportement abusif</h4>
                        <p class="text-sm text-gray-600">Harcèlement, discrimination ou manque de respect</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg border border-red-200">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                            <span class="text-red-600">⚠️</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Fausses informations</h4>
                        <p class="text-sm text-gray-600">Profil frauduleux ou qualifications inexactes</p>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-gray-100 rounded-lg">
                    <p class="text-gray-700 text-sm">
                        <strong>Processus :</strong> En cas de signalement, notre équipe examinera la situation. Vous
                        serez notifié et pourrez présenter votre défense avant toute décision définitive.
                    </p>
                </div>
            </div>
        </section>

        <!-- Section 6 -->
        <section>
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <span
                    class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">6</span>
                Limitation de responsabilité
            </h2>
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
                    <p class="font-bold text-yellow-800 mb-2">Avertissement important</p>
                    <p class="text-yellow-700">
                        StudyBuddy est un service de mise en relation. Nous ne sommes pas responsables des interactions
                        entre utilisateurs, de la qualité de l'aide fournie ou des résultats obtenus.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start">
                        <span class="text-yellow-500 mt-1 mr-3">•</span>
                        <span class="text-gray-700">Les sessions se déroulent sous la responsabilité des
                            participants</span>
                    </div>
                    <div class="flex items-start">
                        <span class="text-yellow-500 mt-1 mr-3">•</span>
                        <span class="text-gray-700">Nous ne garantissons pas la disponibilité permanente du
                            service</span>
                    </div>
                    <div class="flex items-start">
                        <span class="text-yellow-500 mt-1 mr-3">•</span>
                        <span class="text-gray-700">Nous ne sommes pas responsables des dommages indirects</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Acceptation -->
        <section class="bg-white rounded-xl shadow-sm p-8 border border-gray-200 mt-12">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-blue-600 text-2xl">🤝</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Utilisation de StudyBuddy</h3>
                <p class="text-gray-600 mb-6">En créant un compte, vous acceptez ces conditions d'utilisation</p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="/"
                        class="px-6 py-3 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors font-medium">
                        Retour à l'accueil
                    </a>
                    <a href="auth/register"
                        class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors font-medium">
                        Créer un compte
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include 'partials/footer.php'; ?>