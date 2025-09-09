<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche des Réservations - Zembra Rent A Car</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .header-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        .stat-card {
            background: #007bff;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            text-align: center;
            min-width: 150px;
            margin: 5px;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 24px;
        }
        .stat-card p {
            margin: 5px 0 0 0;
            font-size: 14px;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .table-header {
            background: #007bff;
            color: white;
            padding: 15px 20px;
            font-size: 18px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
            margin: 2px;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .actions {
            margin-bottom: 20px;
        }
        .search-box {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 300px;
            margin-right: 10px;
        }
        @media (max-width: 768px) {
            .stats {
                flex-direction: column;
            }
            .stat-card {
                margin: 5px 0;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px 4px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Zembra Rent A Car</h1>
        <nav>
            <a href="index.html">Accueil</a>
            <a href="voiture.html">Nos Voitures</a>
            <a href="reservation.html">Réserver</a>
            <a href="fiche.php">Réservations</a>
            <a href="contact.html">Contact</a>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="header-section">
                <h2>Fiche des Réservations</h2>
                
                <?php
                // Get statistics
                $totalQuery = "SELECT COUNT(*) as total, SUM(total) as revenue FROM reservations";
                $totalResult = $conn->query($totalQuery);
                $stats = $totalResult->fetch_assoc();
                
                $todayQuery = "SELECT COUNT(*) as today FROM reservations WHERE DATE(dateDebut) = CURDATE()";
                $todayResult = $conn->query($todayQuery);
                $todayStats = $todayResult->fetch_assoc();
                
                $activeQuery = "SELECT COUNT(*) as active FROM reservations WHERE CURDATE() BETWEEN dateDebut AND dateFin";
                $activeResult = $conn->query($activeQuery);
                $activeStats = $activeResult->fetch_assoc();
                ?>
                
                <div class="stats">
                    <div class="stat-card">
                        <h3><?php echo $stats['total'] ?? 0; ?></h3>
                        <p>Total Réservations</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $todayStats['today'] ?? 0; ?></h3>
                        <p>Aujourd'hui</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $activeStats['active'] ?? 0; ?></h3>
                        <p>En cours</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo number_format($stats['revenue'] ?? 0, 2); ?> DT</h3>
                        <p>Chiffre d'affaires</p>
                    </div>
                </div>
            </div>
            
            <div class="actions">
                <input type="text" id="searchBox" class="search-box" placeholder="Rechercher par nom, CIN, téléphone...">
                <a href="reservation.html" class="btn btn-primary">Nouvelle Réservation</a>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    Liste des Réservations
                </div>
                
                <?php
                // Get all reservations
                $sql = "SELECT * FROM reservations ORDER BY id DESC";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                ?>
                <table id="reservationsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>CIN</th>
                            <th>Téléphone</th>
                            <th>Voiture</th>
                            <th>Immatricule</th>
                            <th>Prix/Jour</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th>Nb Jours</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['nom']); ?></td>
                            <td><?php echo htmlspecialchars($row['cin']); ?></td>
                            <td><?php echo htmlspecialchars($row['telephone']); ?></td>
                            <td><?php echo htmlspecialchars($row['voiture']); ?></td>
                            <td><?php echo htmlspecialchars($row['immatricule']); ?></td>
                            <td><?php echo number_format($row['prixJour'], 2); ?> DT</td>
                            <td><?php echo date('d/m/Y', strtotime($row['dateDebut'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['dateFin'])); ?></td>
                            <td><?php echo $row['nbJours']; ?></td>
                            <td><strong><?php echo number_format($row['total'], 2); ?> DT</strong></td>
                            <td>
                                <button class="btn btn-danger" onclick="deleteReservation(<?php echo $row['id']; ?>)">
                                    Supprimer
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php } else { ?>
                <div class="no-data">
                    <h3>Aucune réservation trouvée</h3>
                    <p>Commencez par <a href="reservation.html">créer une nouvelle réservation</a>.</p>
                </div>
                <?php } ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Zembra Rent A Car. Tous droits réservés.</p>
    </footer>

    <script>
        // Search functionality
        document.getElementById('searchBox').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('reservationsTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) { // Skip header row
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                // Search in name, CIN, and phone columns
                for (let j = 1; j <= 3; j++) {
                    if (cells[j] && cells[j].textContent.toLowerCase().includes(searchTerm)) {
                        found = true;
                        break;
                    }
                }
                
                row.style.display = found ? '' : 'none';
            }
        });
        
        // Delete reservation function
        function deleteReservation(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?')) {
                fetch('supprimer_reservation.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                .then(response => response.text())
                .then(data => {
                    if (data.includes('Succès')) {
                        alert('Réservation supprimée avec succès!');
                        location.reload();
                    } else {
                        alert('Erreur: ' + data);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur de connexion');
                });
            }
        }
        
        // Auto-refresh every 30 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>

<?php
$conn->close();
?>
