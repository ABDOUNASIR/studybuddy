# StudyBuddy

## Description

**StudyBuddy** est une plateforme web collaborative de tutorat en ligne conçue pour connecter les étudiants avec des mentors expérimentés. Cette application permet aux utilisateurs de bénéficier d'une aide académique personnalisée, de participer à des sessions d'apprentissage en direct et de communiquer via un système de messagerie intégré.

## Fonctionnalités Principales

### 🎓 Pour les Étudiants
- **Recherche de Mentors** : Consulter les profils des mentors disponibles par matière
- **Gestion des Sessions** : Réserver et suivre les sessions de tutorat
- **Système de Messagerie** : Communiquer directement avec les mentors
- **Notifications** : Recevoir les mises à jour en temps réel
- **Tableau de Bord** : Vue d'ensemble de la progression et des sessions
- **Ressources** : Accès aux matériels pédagogiques et vidéos

### 👨‍🏫 Pour les Mentors
- **Gestion de Disponibilité** : Définir les créneaux horaires disponibles
- **Statistiques** : Suivre les performances et les interactions
- **Sessions en Direct** : Animer des sessions vidéo avec les étudiants
- **Gestion des Demandes** : Accepter ou refuser les demandes de tutorat
- **Chat en Temps Réel** : Communication instantanée avec les étudiants

### 👨‍💼 Pour les Administrateurs
- **Gestion des Utilisateurs** : Créer, modifier, supprimer les comptes
- **Gestion des Matières** : Ajouter et organiser les sujets/matières
- **Rapports** : Générer des rapports sur l'utilisation de la plateforme
- **Validation** : Valider les demandes de mentors
- **Configuration Système** : Gérer les paramètres de la plateforme
- **Super Administration** : Accès complet aux fonctionnalités système

## Structure du Projet

```
studybuddy/
├── config/              # Configuration et base de données
├── model/               # Logique métier et contrôleurs
│   ├── admin/          # Modèles pour l'administration
│   ├── mentor/         # Modèles spécifiques aux mentors
│   ├── student/        # Modèles spécifiques aux étudiants
│   ├── chat/           # Système de chat WebSocket
│   ├── message/        # Gestion des messages
│   ├── session/        # Gestion des sessions
│   └── profile/        # Gestion des profils
├── view/                # Vues et templates PHP
│   ├── admin/          # Pages d'administration
│   ├── mentor/         # Pages spécifiques aux mentors
│   ├── student/        # Pages spécifiques aux étudiants
│   ├── auth/           # Pages d'authentification
│   └── partials/       # Composants réutilisables
├── ajax/                # Endpoints AJAX
├── js/                  # Scripts JavaScript
├── css/                 # Feuilles de styles
├── uploads/             # Fichiers uploadés (avatars, documents)
├── details/             # Pages statiques (conditions, politique, etc.)
└── vendor/              # Dépendances Composer
```

## Technologies Utilisées

- **Backend** : PHP 7.4+
- **Frontend** : HTML5, CSS3, JavaScript
- **Base de Données** : MySQL/MariaDB
- **WebSocket** : Ratchet (pour le chat en temps réel)
- **Gestion des Dépendances** : Composer
- **Email** : PHPMailer
- **Gestion des HTTP Requests** : Guzzle

## Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou MariaDB 10.3+
- Composer
- Un serveur web (Apache, Nginx)

### Étapes d'Installation

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd studybuddy
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configurer la base de données**
   - Importer le fichier `db.sql` dans votre serveur MySQL
   - Mettre à jour les paramètres de connexion dans `config/config.php`

4. **Accéder à l'installation**
   - Ouvrir `install/index.php` dans le navigateur
   - Suivre les étapes du configuration

5. **Configurer le serveur web**
   - Assurer les permissions appropriées pour les répertoires `uploads/` et `logs/`
   - Activer la réécriture d'URLs si nécessaire

## Configuration

### Fichiers de Configuration

- **config/config.php** : Paramètres de la base de données et constantes globales
- **config/Database.php** : Classe de gestion de la connexion à la BD
- **config/log_activity.php** : Système de journalisation des activités
- **.htaccess** : Règles de réécriture d'URLs

## Utilisation

### Pour les Utilisateurs Finaux
1. S'inscrire via `/register.php`
2. Vérifier votre email
3. Compléter votre profil
4. Choisir votre rôle (Étudiant ou Mentor)

### Pour les Administrateurs
1. Accéder au panneau d'administration via le lien d'administration
2. Gérer les utilisateurs, matières et paramètres système

## Authentification

L'application utilise un système d'authentification par session avec :
- Vérification d'email au moment de l'inscription
- Hachage sécurisé des mots de passe
- Gestion des sessions avec invalidation automatique
- Contrôle d'accès basé sur les rôles (RBAC)

## Système de Notifications

- **Notifications en Temps Réel** : Mise à jour immédiate des événements importants
- **Email** : Notifications envoyées via PHPMailer
- **Newsletter** : Système d'abonnement aux mises à jour

## Support et Documentation

- **Aide** : Voir le fichier [details/aide.php](details/aide.php)
- **Conditions d'utilisation** : Voir [details/conditions.php](details/conditions.php)
- **Politique de confidentialité** : Voir [details/confidentialite.php](details/confidentialite.php)
- **Politique cookies** : Voir [details/cookies.php](details/cookies.php)

## Contributions

Les contributions sont bienvenues. Veuillez :
1. Fork le projet
2. Créer une branche pour votre feature (`git checkout -b feature/AmazingFeature`)
3. Committer vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Pousser vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## Licence

[Ajouter les informations de licence appropriées]

## Contact et Support

Pour toute question ou problème :
- Consultez la section [Aide](details/aide.php)
- Utilisez le [formulaire de contact](view/contact.php)

## Roadmap

- [ ] Amélioration de l'interface utilisateur
- [ ] Intégration de la visioconférence native
- [ ] Système de paiement intégré
- [ ] Application mobile
- [ ] Amélioration des algorithmes de recommandation de mentors
- [ ] Export de rapports avancés

## Auteur(s)

[Ajouter les informations d'auteur]

---

**Version** : 1.0.0  
**Dernière mise à jour** : Avril 2026
