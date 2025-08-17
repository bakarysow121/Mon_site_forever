<?php
// Configuration pour l'environnement de production
// Ce fichier contient les paramètres sécurisés pour la production

// Configuration de la base de données de production
define('DB_HOST', '192.168.10.7');
define('DB_PORT', 3306);
define('DB_NAME', 'etat_civil_ci');
define('DB_USER', 'civil_user');
define('DB_PASS', 'fsociety123');

// Configuration de l'application
define('SITE_NAME', 'Plateforme d\'État Civil - Côte d\'Ivoire');
define('SITE_DESCRIPTION', 'Demandez votre extrait d\'acte de naissance en ligne');

// Messages d'erreur et de succès
define('MSG_ERROR_FIELDS', 'Erreur : Tous les champs obligatoires doivent être remplis.');
define('MSG_ERROR_EMAIL', 'Erreur : L\'adresse email n\'est pas valide.');
define('MSG_ERROR_DB_CONNECTION', 'Une erreur technique est survenue. Veuillez réessayer plus tard.');
define('MSG_ERROR_INSERT', 'Une erreur est survenue lors de l\'enregistrement de votre demande.');
define('MSG_SUCCESS', 'Votre demande a été envoyée avec succès. Nous vous contacterons bientôt.');

// Mode production - sécurité maximale
define('DEBUG_MODE', false);
define('LOG_ERRORS', true);

// Affichage des erreurs désactivé en production
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Configuration de sécurité
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);

// Headers de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
