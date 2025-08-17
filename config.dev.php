<?php
// Configuration pour l'environnement de développement
// Ce fichier peut être utilisé pour des tests locaux

// Configuration de la base de données de développement
define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'etat_civil_dev');
define('DB_USER', 'dev_user');
define('DB_PASS', 'dev_password');

// Configuration de l'application
define('SITE_NAME', 'Plateforme d\'État Civil - Côte d\'Ivoire (DEV)');
define('SITE_DESCRIPTION', 'Demandez votre extrait d\'acte de naissance en ligne - Version Développement');

// Messages d'erreur et de succès
define('MSG_ERROR_FIELDS', 'Erreur : Tous les champs obligatoires doivent être remplis.');
define('MSG_ERROR_EMAIL', 'Erreur : L\'adresse email n\'est pas valide.');
define('MSG_ERROR_DB_CONNECTION', 'Une erreur technique est survenue. Veuillez réessayer plus tard.');
define('MSG_ERROR_INSERT', 'Une erreur est survenue lors de l\'enregistrement de votre demande.');
define('MSG_SUCCESS', 'Votre demande a été envoyée avec succès. Nous vous contacterons bientôt.');

// Mode debug activé pour le développement
define('DEBUG_MODE', true);
define('LOG_ERRORS', true);

// Affichage des erreurs en mode développement
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
