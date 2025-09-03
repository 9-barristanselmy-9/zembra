<?php
include 'config.php';
$res = $conn->query("SELECT nom, telephone, dateFin, total
                     FROM reservations
                     ORDER BY dateFin DESC");

$groupes = []; // "septembre 2025" => [rows...]
while($r = $res->fetch_assoc()){
  $d = DateTime::createFromFormat('Y-m-d',$r['dateFin']);
  $cle = strftime('%B %Y', $d->getTimestamp()); // ex: "septembre 2025"
  $groupes[$cle][] = $r;
}
setlocale(LC_TIME, 'fr_FR.UTF-8','fr_FR','fr'); // format FR
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Retour Voiture</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table{width:100%;border-collapse:collapse;margin-top:15px}
    th,td{border:1px solid #ccc;padding:8px;text-align:center}
    th{background:#f0f0f0}
    .month-separator{font-weight:bold;background:#ddd;text-align:left;padding:6px;margin-top:10px}
  </style>
</head>
<body>
<header><h1>Retour de Voiture</h1></header>
<nav>
  <a href="index.html">Accueil</a>
  <a href="voiture.php">Nos Voitures</a>
  <a href="reservation.html">Réserver</a>
  <a href="tva.html">Calcul TVA</a>
  <a href="contact.html">Contact</a>
  <a href="fiche.php">Fiche</a>
  <a href="retour.php">Retour</a>
</nav>

<div class="container" id="retourTable">
  <h2>Tableau des retours</h2>
  <?php if(empty($groupes)): ?>
    <p>Aucun retour enregistré.</p>
  <?php else: ?>
    <?php foreach($groupes as $mois=>$rows): ?>
      <div class="month-separator"><?= mb_strtoupper($mois) ?></div>
      <table>
        <tr>
          <th>Nom & Prénom</th>
          <th>Téléphone</th>
          <th>Date retour</th>
          <th>Prix total (DT)</th>
        </tr>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['nom']) ?></td>
            <td><?= htmlspecialchars($r['telephone']) ?></td>
            <td><?= htmlspecialchars($r['dateFin']) ?></td>
            <td><?= number_format($r['total'],2,'.','') ?></td>
          </tr>
        <?php endforeach; ?>
      </table><br>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<footer>&copy; 2025 STE Zembra Rent A Car</footer>
</body>
</html>
