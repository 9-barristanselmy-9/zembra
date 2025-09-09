<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Base de Données Clients - Zembra Rent A Car</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 20px;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .header-section h2 {
            margin: 0 0 20px 0;
            font-size: 32px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card h3 {
            margin: 0;
            font-size: 28px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        .stat-card p {
            margin: 8px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .search-controls {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-box, .filter-select {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .search-box:focus, .filter-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
        }
        .search-box {
            width: 300px;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 8px 12px;
            font-size: 12px;
        }
        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(255, 107, 107, 0.4);
        }
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .table-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        tr:hover {
            background: linear-gradient(90deg, #f8f9fa, #e9ecef);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
        .client-name {
            font-weight: bold;
            color: #667eea;
        }
        .client-email {
            color: #666;
            font-style: italic;
        }
        .client-status {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-actif {
            background: #d4edda;
            color: #155724;
        }
        .status-inactif {
            background: #f8d7da;
            color: #721c24;
        }
        .no-data {
            text-align: center;
            padding: 60px;
            color: #666;
        }
        .no-data h3 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .age-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .controls {
                flex-direction: column;
                align-items: stretch;
            }
            .search-controls {
                justify-content: center;
            }
            .search-box {
                width: 100%;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px 6px;
            }
            .stat-card {
                margin: 5px 0;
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
            <a href="test_form.html">Test Client</a>
            <a href="clients.php">Clients</a>
            <a href="contact.html">Contact</a>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="header-section">
                <h2>👥 Base de Données Clients</h2>
                
                <?php
                // Get statistics
                $totalQuery = "SELECT COUNT(*) as total FROM clients";
                $totalResult = $conn->query($totalQuery);
                $stats = $totalResult->fetch_assoc();
                
                $activeQuery = "SELECT COUNT(*) as active FROM clients WHERE statut = 'actif'";
                $activeResult = $conn->query($activeQuery);
                $activeStats = $activeResult->fetch_assoc();
                
                $todayQuery = "SELECT COUNT(*) as today FROM clients WHERE DATE(date_creation) = CURDATE()";
                $todayResult = $conn->query($todayQuery);
                $todayStats = $todayResult->fetch_assoc();
                
                $avgAgeQuery = "SELECT AVG(YEAR(CURDATE()) - YEAR(date_naissance)) as avg_age FROM clients WHERE date_naissance IS NOT NULL";
                $avgAgeResult = $conn->query($avgAgeQuery);
                $avgAgeStats = $avgAgeResult->fetch_assoc();
                ?>
                
                <div class="stats">
                    <div class="stat-card">
                        <h3><?php echo $stats['total'] ?? 0; ?></h3>
                        <p>📊 Total Clients</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $activeStats['active'] ?? 0; ?></h3>
                        <p>✅ Clients Actifs</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $todayStats['today'] ?? 0; ?></h3>
                        <p>🆕 Nouveaux Aujourd'hui</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $avgAgeStats['avg_age'] ? round($avgAgeStats['avg_age']) : 'N/A'; ?></h3>
                        <p>🎂 Âge Moyen</p>
                    </div>
                </div>
            </div>
            
            <div class="controls">
                <div class="search-controls">
                    <input type="text" id="searchBox" class="search-box" placeholder="🔍 Rechercher par nom, email, téléphone...">
                    <select id="statusFilter" class="filter-select">
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actifs seulement</option>
                        <option value="inactif">Inactifs seulement</option>
                    </select>
                    <select id="cityFilter" class="filter-select">
                        <option value="">Toutes les villes</option>
                        <?php
                        $cityQuery = "SELECT DISTINCT ville FROM clients WHERE ville IS NOT NULL AND ville != '' ORDER BY ville";
                        $cityResult = $conn->query($cityQuery);
                        while ($city = $cityResult->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($city['ville']) . '">' . htmlspecialchars($city['ville']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <a href="test_form.html" class="btn btn-primary">➕ Nouveau Client</a>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    📋 Liste des Clients Enregistrés
                </div>
                
                <?php
                // Get all clients
                $sql = "SELECT * FROM clients ORDER BY date_creation DESC";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                ?>
                <table id="clientsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom Complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Ville</th>
                            <th>Âge</th>
                            <th>Profession</th>
                            <th>Statut</th>
                            <th>Date Création</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { 
                            // Calculate age if birth date exists
                            $age = 'N/A';
                            if ($row['date_naissance']) {
                                $birthDate = new DateTime($row['date_naissance']);
                                $today = new DateTime();
                                $age = $today->diff($birthDate)->y;
                            }
                        ?>
                        <tr data-status="<?php echo $row['statut']; ?>" data-city="<?php echo htmlspecialchars($row['ville']); ?>">
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td class="client-name">
                                <?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?>
                                <?php if ($row['date_naissance']): ?>
                                    <br><span class="age-badge"><?php echo $age; ?> ans</span>
                                <?php endif; ?>
                            </td>
                            <td class="client-email"><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['telephone']); ?></td>
                            <td><?php echo htmlspecialchars($row['ville'] ?: 'Non spécifiée'); ?></td>
                            <td><?php echo $age; ?></td>
                            <td><?php echo htmlspecialchars($row['profession'] ?: 'Non spécifiée'); ?></td>
                            <td>
                                <span class="client-status status-<?php echo $row['statut']; ?>">
                                    <?php echo $row['statut'] === 'actif' ? '✅ Actif' : '❌ Inactif'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['date_creation'])); ?></td>
                            <td>
                                <button class="btn btn-danger" onclick="deleteClient(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?>')">
                                    🗑️ Supprimer
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php } else { ?>
                <div class="no-data">
                    <h3>🔍 Aucun client trouvé</h3>
                    <p>La base de données clients est vide.</p>
                    <p>Commencez par <a href="test_form.html">enregistrer un nouveau client</a>.</p>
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
            filterTable();
        });
        
        document.getElementById('statusFilter').addEventListener('change', function() {
            filterTable();
        });
        
        document.getElementById('cityFilter').addEventListener('change', function() {
            filterTable();
        });
        
        function filterTable() {
            const searchTerm = document.getElementById('searchBox').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const cityFilter = document.getElementById('cityFilter').value;
            const table = document.getElementById('clientsTable');
            
            if (!table) return;
            
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) { // Skip header row
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                // Check status filter
                if (statusFilter && row.dataset.status !== statusFilter) {
                    row.style.display = 'none';
                    continue;
                }
                
                // Check city filter
                if (cityFilter && row.dataset.city !== cityFilter) {
                    row.style.display = 'none';
                    continue;
                }
                
                // Search in name, email, and phone columns
                if (searchTerm) {
                    for (let j = 1; j <= 3; j++) {
                        if (cells[j] && cells[j].textContent.toLowerCase().includes(searchTerm)) {
                            found = true;
                            break;
                        }
                    }
                    row.style.display = found ? '' : 'none';
                } else {
                    row.style.display = '';
                }
            }
        }
        
        // Delete client function
        function deleteClient(id, name) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer le client "${name}" ?\n\nCette action est irréversible.`)) {
                fetch('supprimer_client.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                .then(response => response.text())
                .then(data => {
                    if (data.includes('Succès')) {
                        alert('✅ Client supprimé avec succès!');
                        location.reload();
                    } else {
                        alert('❌ Erreur: ' + data);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('🔌 Erreur de connexion');
                });
            }
        }
        
        // Auto-refresh every 60 seconds
        setInterval(function() {
            location.reload();
        }, 60000);
        
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards on load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>