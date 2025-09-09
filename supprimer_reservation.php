<?php
include 'config.php';

// Set content type for proper response handling
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate ID parameter
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo "Erreur: ID de réservation manquant";
        exit;
    }
    
    $id = intval($_POST['id']);
    
    if ($id <= 0) {
        echo "Erreur: ID de réservation invalide";
        exit;
    }
    
    try {
        // Check if reservation exists
        $checkSql = "SELECT id, nom FROM reservations WHERE id = ?";
        $checkStmt = $conn->prepare($checkSql);
        
        if (!$checkStmt) {
            echo "Erreur: Impossible de préparer la requête de vérification - " . $conn->error;
            exit;
        }
        
        $checkStmt->bind_param("i", $id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows === 0) {
            echo "Erreur: Réservation introuvable (ID: $id)";
            $checkStmt->close();
            exit;
        }
        
        $reservation = $result->fetch_assoc();
        $checkStmt->close();
        
        // Delete the reservation
        $deleteSql = "DELETE FROM reservations WHERE id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        
        if (!$deleteStmt) {
            echo "Erreur: Impossible de préparer la requête de suppression - " . $conn->error;
            exit;
        }
        
        $deleteStmt->bind_param("i", $id);
        
        if ($deleteStmt->execute()) {
            if ($deleteStmt->affected_rows > 0) {
                echo "Succès: Réservation de " . htmlspecialchars($reservation['nom']) . " supprimée avec succès (ID: $id)";
            } else {
                echo "Erreur: Aucune réservation supprimée";
            }
        } else {
            echo "Erreur: Impossible de supprimer la réservation - " . $deleteStmt->error;
        }
        
        $deleteStmt->close();
        
    } catch (Exception $e) {
        echo "Erreur: " . $e->getMessage();
    }
    
} else {
    echo "Erreur: Méthode non autorisée";
}

$conn->close();
?>
