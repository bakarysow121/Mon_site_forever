<?php
require_once 'config.php';

/**
 * Valide les données du formulaire
 * @param array $data Les données POST
 * @return array ['valid' => bool, 'message' => string]
 */
function validateFormData($data) {
    // Vérification des champs obligatoires
    $required_fields = ['nom', 'prenom', 'dateNaissance', 'lieuNaissance', 'typeDemande', 'mairie', 'telephone'];
    
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            return ['valid' => false, 'message' => MSG_ERROR_FIELDS];
        }
    }
    
    // Validation de l'email si fourni
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'message' => MSG_ERROR_EMAIL];
    }
    
    return ['valid' => true, 'message' => ''];
}

/**
 * Nettoie les données d'entrée pour prévenir les attaques XSS
 * @param array $data Les données à nettoyer
 * @return array Les données nettoyées
 */
function sanitizeInput($data) {
    $clean = [];
    foreach ($data as $key => $value) {
        $clean[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
    return $clean;
}

/**
 * Établit une connexion à la base de données
 * @return mysqli|false La connexion ou false en cas d'échec
 */
function getDatabaseConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    
    if ($conn->connect_error) {
        error_log("Échec de la connexion à la base de données: " . $conn->connect_error);
        return false;
    }
    
    return $conn;
}

/**
 * Insère une demande dans la base de données
 * @param mysqli $conn La connexion à la base de données
 * @param array $data Les données de la demande
 * @return array ['success' => bool, 'message' => string]
 */
function insertDemande($conn, $data) {
    $sql = "INSERT INTO demandes (nom, prenom, date_naissance, lieu_naissance, type_demande, mairie, telephone, email)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Erreur de préparation SQL: " . $conn->error);
        return ['success' => false, 'message' => MSG_ERROR_INSERT];
    }
    
    $stmt->bind_param("ssssssss", 
        $data['nom'], 
        $data['prenom'], 
        $data['dateNaissance'], 
        $data['lieuNaissance'], 
        $data['typeDemande'], 
        $data['mairie'], 
        $data['telephone'], 
        $data['email']
    );
    
    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true, 'message' => MSG_SUCCESS];
    } else {
        error_log("Erreur d'exécution SQL: " . $stmt->error);
        $stmt->close();
        return ['success' => false, 'message' => MSG_ERROR_INSERT];
    }
}

/**
 * Traite la soumission du formulaire
 * @param array $post_data Les données POST
 * @return array ['success' => bool, 'message' => string]
 */
function processFormSubmission($post_data) {
    // Validation des données
    $validation = validateFormData($post_data);
    if (!$validation['valid']) {
        return ['success' => false, 'message' => $validation['message']];
    }
    
    // Nettoyage des données
    $clean_data = sanitizeInput($post_data);
    
    // Connexion à la base de données
    $conn = getDatabaseConnection();
    if (!$conn) {
        return ['success' => false, 'message' => MSG_ERROR_DB_CONNECTION];
    }
    
    // Insertion de la demande
    $result = insertDemande($conn, $clean_data);
    
    $conn->close();
    
    return $result;
}
?>
