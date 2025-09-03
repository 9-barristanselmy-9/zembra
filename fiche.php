<?php
include 'config.php';
$res = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Fiche des réservations</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table{width:100%;border-collapse:collapse;margin-top:20px}
    th,td{border:1px solid #ccc;padding:8px;text-align:center}
    th{background:#f0f0f0}
    .btn{padding:5px 10px;border:none;border-radius:4px;cursor:pointer}
    .btn-del{background:#f44336;color:#fff}
  </style>
</head>
<body>
  <header><h1>Fiche des réservations</h1></header>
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
    <table>
      <thead>
        <tr>
          <th>Nom</th><th>CIN</th><th>Tél</th><th>Voiture</th><th>Immatricule</th>
          <th>Début</th><th>Fin</th><th>Jours</th><th>Total (DT)</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($r = $res->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['nom']) ?></td>
          <td><?= htmlspecialchars($r['cin']) ?></td>
          <td><?= htmlspecialchars($r['telephone']) ?></td>
          <td><?= htmlspecialchars($r['voiture']) ?></td>
          <td><?= htmlspecialchars($r['immatricule']) ?></td>
          <td><?= $r['dateDebut'] ?></td>
          <td><?= $r['dateFin'] ?></td>
          <td><?= $r['nbJours'] ?></td>
          <td><?= number_format($r['total'],2,'.','') ?></td>
          <td>
            <form method="POST" action="supprimer_reservation.php" onsubmit="return confirm('Supprimer ?')">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <button class="btn btn-del" type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
