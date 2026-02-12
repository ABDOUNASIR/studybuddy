<?php
require_once '../config/config.php';

// Détruire la session
session_destroy();

// Supprimer les cookies de session
setcookie('PHPSESSID', '', time() - 3600, '/');

// Rediriger vers la page de connexion
redirectWithMessage('../view/auth/login', 'success', 'Vous avez été déconnecté avec succès.');
?>