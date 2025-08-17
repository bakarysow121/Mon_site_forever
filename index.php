<?php
// Inclusion des fichiers nécessaires
require_once 'config.php';
require_once 'functions.php';

// Initialisation des variables
$message = '';
$form_submitted_successfully = false;

// Traitement de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $result = processFormSubmission($_POST);
    
    $message = $result['message'];
    $form_submitted_successfully = $result['success'];
}

// Inclusion du template HTML
include 'template.html';
?>
