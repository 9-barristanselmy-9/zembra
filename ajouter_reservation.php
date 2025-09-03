<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom         = $_POST['nom'] ?? '';
  $cin         = $_POST['cin'] ?? '';
  $telephone   = $_POST['telephone'] ?? '';
  $prixJour    = floatval($_POST['prixJour'] ?? 0);
  $voiture     = $_POST['voiture'] ?? '';
  $immatricule = $_POST['immatricule'] ?? '';
  $dateDebut   = $_POST['dateDebut'] ?? '';
  $dateFin     = $_POST['dateFin'] ?? '';

  // Calcul nbJours (min 1) + total côté serveur
  $d1 = strtotime($dateDebut);
  $d2 = strtotime($dateFin);
  $nbJours = max(1, (int)ceil(($d2 - $d1) / 86400));
  $total   = round($prixJour * $nbJours, 2);

  $sql = "INSERT INTO reservations
          (nom, cin, telephone, voiture, immatricule, prixJour, dateDebut, dateFin, nbJours, total)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssssdssid",
    $nom, $cin, $telephone, $voiture, $immatricule, $prixJour, $dateDebut, $dateFin, $nbJours, $total
  );

  if ($stmt->execute()) {
    header("Location: fiche.php"); // redirection vers la liste
    exit;
  } else {
    echo "Erreur : " . $conn->error;
  }
}
