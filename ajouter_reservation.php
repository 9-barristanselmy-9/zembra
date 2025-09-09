<?php
include 'config.php';

// Set content type for proper response handling
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $requiredFields = ['nom', 'cin', 'telephone', 'prixJour', 'voiture', 'immatricule', 'dateDebut', 'dateFin'];
    $errors = [];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            $errors[] = $field;
        }
    }

    // if (!empty($errors)) {
    //     echo "Erreur: Les champs suivants sont obligatoires: " . implode(', ', $errors);
    //     exit;
    // }

    // Sanitize and validate input data
    $nom = trim($_POST['nom']);
    $cin = trim($_POST['cin']);
    $telephone = trim($_POST['telephone']);
    $prixJour = floatval($_POST['prixJour']);
    $voiture = trim($_POST['voiture']);
    $immatricule = trim($_POST['immatricule']);
    $dateDebut = trim($_POST['dateDebut']);
    $dateFin = trim($_POST['dateFin']);

    // Validate price
    if ($prixJour <= 0) {
        echo "Erreur: Le prix par jour doit être supérieur à 0";
        exit;
    }

    // Validate dates
    $dateDebutObj = DateTime::createFromFormat('Y-m-d', $dateDebut);
    $dateFinObj = DateTime::createFromFormat('Y-m-d', $dateFin);
    
    if (!$dateDebutObj || !$dateFinObj) {
        echo "Erreur: Format de date invalide";
        exit;
    }
    
    if ($dateFinObj < $dateDebutObj) {
        echo "Erreur: La date de fin doit être postérieure à la date de début";
        exit;
    }

    // Calculate number of days and total
    $interval = $dateDebutObj->diff($dateFinObj);
    $nbJours = max(1, $interval->days + 1); // +1 to include both start and end days
    $total = round($prixJour * $nbJours, 2);

    try {
        // Prepare SQL statement
        $sql = "INSERT INTO reservations (nom, cin, telephone, voiture, immatricule, prixJour, dateDebut, dateFin, nbJours, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            echo "Erreur: Impossible de préparer la requête - " . $conn->error;
            exit;
        }
        
        // Bind parameters
        $stmt->bind_param("sssssdssid", $nom, $cin, $telephone, $voiture, $immatricule, $prixJour, $dateDebut, $dateFin, $nbJours, $total);
        
        // Execute the statement
        if ($stmt->execute()) {
            $reservationId = $conn->insert_id;
            echo "Succès: Réservation enregistrée avec l'ID " . $reservationId . ". Total: " . $total . " DT pour " . $nbJours . " jour(s).";
        } else {
            echo "Erreur: Impossible d'enregistrer la réservation - " . $stmt->error;
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        echo "Erreur: " . $e->getMessage();
    }
    
} else {
    echo "Erreur: Méthode non autorisée";
}

$conn->close();
?>
