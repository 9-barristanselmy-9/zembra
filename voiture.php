<?php
include 'config.php';
$res = $conn->query("SELECT * FROM voitures ORDER BY marque, modele");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nos Voitures - Zembra Rent A Car</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><h1>Nos Voitures</h1></header>
  <nav>
    <a href="index.html">Accueil</a>
    <a href="voiture.php">Nos Voitures</a>
    <a href="reservation.html">Réserver</a>
    <a href="tva.html">Calcul TVA</a>
    <a href="contact.html">Contact</a>
    <a href="fiche.php">Fiche</a>
    <a href="retour.php">Retour</a>
  </nav>

  <div class="container">
    <h2>Liste de nos véhicules</h2>
    <div class="car-container">
      <?php if ($res->num_rows): while($v=$res->fetch_assoc()): ?>
        <div class="car-card">
          <img src="<?= htmlspecialchars($v['image']) ?>" alt="<?= htmlspecialchars($v['marque'].' '.$v['modele']) ?>">
          <h3><?= htmlspecialchars($v['marque'].' '.$v['modele']) ?></h3>
          <p><?= htmlspecialchars($v['categorie']) ?></p>
          <p class="<?= strtolower($v['disponibilite']) ?>"><?= $v['disponibilite'] ?></p>
        </div>
      <?php endwhile; else: ?>
        <p>Aucune voiture.</p>
      <?php endif; ?>
    </div>
  </div>

  <footer>&copy; 2025 STE Zembra Rent A Car</footer>
</body>
</html>
