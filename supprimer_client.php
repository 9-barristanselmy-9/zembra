<?php
include 'config.php';

// Set content type for proper response handling
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate ID parameter
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo "Erreur: ID de client manquant";
        exit;
    }
    
    $id = intval($_POST['id']);
    
    if ($id <= 0) {
        echo "Erreur: ID de client invalide";
        exit;
    }
    
    try {
        // Check if client exists
        $checkSql = "SELECT id, nom, prenom, email FROM clients WHERE id = ?";
        $checkStmt = $conn->prepare($checkSql);
        
        if (!$checkStmt) {
            echo "Erreur: Impossible de préparer la requête de vérification - " . $conn->error;
            exit;
        }
        
        $checkStmt->bind_param("i", $id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows === 0) {
            echo "Erreur: Client introuvable (ID: $id)";
            $checkStmt->close();
            exit;
        }
        
        $client = $result->fetch_assoc();
        $checkStmt->close();
        
        // Check if client has any reservations (optional business rule)
        $reservationCheckSql = "SELECT COUNT(*) as count FROM reservations WHERE cin IN (SELECT CONCAT(nom, ' ', prenom) FROM clients WHERE id = ?) OR telephone IN (SELECT telephone FROM clients WHERE id = ?)";
        $reservationStmt = $conn->prepare($reservationCheckSql);
        
        if ($reservationStmt) {
            $reservationStmt->bind_param("ii", $id, $id);
            $reservationStmt->execute();
            $reservationResult = $reservationStmt->get_result();
            $reservationCount = $reservationResult->fetch_assoc()['count'];
            $reservationStmt->close();
            
            // Warning if client has reservations (but still allow deletion)
            if ($reservationCount > 0) {
                // Just log this information, don't prevent deletion
                error_log("Warning: Deleting client ID $id who may have $reservationCount related reservations");
            }
        }
        
        // Delete the client
        $deleteSql = "DELETE FROM clients WHERE id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        
        if (!$deleteStmt) {
            echo "Erreur: Impossible de préparer la requête de suppression - " . $conn->error;
            exit;
        }
        
        $deleteStmt->bind_param("i", $id);
        
        if ($deleteStmt->execute()) {
            if ($deleteStmt->affected_rows > 0) {
                $fullName = $client['prenom'] . ' ' . $client['nom'];
                echo "Succès: Client " . htmlspecialchars($fullName) . " (" . htmlspecialchars($client['email']) . ") supprimé avec succès (ID: $id)";
            } else {
                echo "Erreur: Aucun client supprimé";
            }
        } else {
            echo "Erreur: Impossible de supprimer le client - " . $deleteStmt->error;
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