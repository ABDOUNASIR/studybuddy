************************************************************************
* *
* 🚀 STUDYBUDDY : L'ÉCOSYSTÈME D'ENTRAIDE ÉTUDIANTE SOLIDAIRE      *
* *
************************************************************************

"Le savoir est la seule ressource qui se multiplie quand on la partage."

========================================================================
I. VISION & CONCEPT
========================================================================
StudyBuddy n'est pas qu'une plateforme de tutorat, c'est un engagement 
social. Face à la précarité étudiante, StudyBuddy propose une solution
100% GRATUITE où le capital social remplace le capital financier.

Objectif : Zéro barrière monétaire pour l'accès à la connaissance.

========================================================================
II. SPÉCIFICATIONS ARCHITECTURALES (PHP Natif / MVC-Lite)
========================================================================
Le projet adopte une structure modulaire pour garantir la scalabilité 
malgré l'absence de framework :

📂 /core               # Le "Cœur" du système
   ├── Auth.php        # Logique de session et contrôle d'accès (RBAC)
   ├── Database.php    # Singleton PDO pour la persistance des données
   ├── Security.php    # Filtres XSS, CSRF et Sanitize global
   └── Router.php      # Gestionnaire d'URLs propres

📂 /public             # Point d'entrée unique
   ├── index.php       # Front Controller
   └── /assets         # Architecture Tailwind CSS & Media

📂 /modules            # Logique Métier (Business Logic)
   ├── /mentor         # Algorithmes de matching & validation
   ├── /student        # Gestion des réservations & calendrier
   └── /admin          # Dashboard décisionnel & modération

📂 /views              # Couche Présentation (Template Engine)
   ├── /layout         # Header/Footer (Tailwind injecté)
   └── /pages          # Pages de contenu (Aide, CGU, Cookies)

========================================================================
III. STACK TECHNIQUE & ÉCOSYSTÈME
========================================================================
* ENGINE      : PHP 8.2 (Typage fort, Constructor Promotion)
* FRONTEND    : Tailwind CSS 3.4+ (Design System Atomique)
* UI          : FontAwesome 6 + Google Fonts (Inter)
* DATABASE    : MySQL 8.0 (Moteur InnoDB, Relations Indexées)
* REAL-TIME   : Pusher / WebSockets (Notifications en direct)
* VIDEO       : Jitsi Meet Web SDK (Visioconférence Peer-to-Peer)

========================================================================
IV. LOGIQUE DE RECONNAISSANCE (GAMIFICATION)
========================================================================
Pour maintenir l'engagement sans argent, StudyBuddy utilise un système
de "Proof of Impact" :
- Badge "Altruiste"  : 10h de bénévolat validées.
- Badge "Expert"     : Note moyenne > 4.8/5 sur 20 sessions.
- Badge "Pilier"     : Membre actif depuis plus de 6 mois.

========================================================================
V. PROTOCOLE DE SÉCURITÉ & PERFORMANCE
========================================================================
1. SÉCURITÉ SQL : Utilisation stricte de PDO avec Prepared Statements.
2. PROTECTION XSS : Échappement systématique via htmlspecialchars().
3. MOTS DE PASSE : Hachage via l'algorithme Argon2id (Standard 2026).
4. CACHING      : Optimisation du rendu Tailwind via minification.
5. RESPONSIVE   : Approche "Mobile First" via les utilitaires Tailwind.

========================================================================
VI. WORKFLOW DE VALIDATION (MENTOR)
========================================================================
1. Inscription (Statut: PENDING)
2. Upload des documents (Certificats/ID)
3. Revue Admin (Approbation / Rejet avec motif)
4. Activation du profil (Statut: VERIFIED) -> Visibilité publique.

========================================================================
VII. DÉPLOIEMENT RAPIDE
========================================================================
1. Configurer `core/config.php` avec vos accès MySQL.
2. Importer `structure.sql` (Inclus dans /database).
3. Compiler les assets : `npx tailwindcss -i input.css -o output.css`.
4. Serveur recommandé : Apache avec mod_rewrite activé.

========================================================================
VIII. ÉQUIPE & MAINTENANCE
========================================================================
Développement : [Ton Nom / Équipe]
Version : 1.0.0-STABLE (Février 2026)
Licence : MIT (Open Source Solidaire)

************************************************************************
* STUDYBUDDY - CRÉÉ PAR DES ÉTUDIANTS, POUR DES ÉTUDIANTS.             *
************************************************************************