<?php
include 'config.php';

echo "<h2>Database Connection Test</h2>";

// Test connection
if ($conn->connect_error) {
    echo "<p style='color:red'>Connection failed: " . $conn->connect_error . "</p>";
    exit;
}
echo "<p style='color:green'>✓ Database connection successful</p>";

// Check if database exists
$result = $conn->query("SELECT DATABASE() as db_name");
$row = $result->fetch_assoc();
echo "<p>Current database: <strong>" . $row['db_name'] . "</strong></p>";

// Check if tables exist
echo "<h3>Tables Status:</h3>";
$tables = ['voitures', 'reservations'];

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "<p style='color:green'>✓ Table '$table' exists</p>";
        
        // Count records
        $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
        $count_row = $count_result->fetch_assoc();
        echo "<p>&nbsp;&nbsp;&nbsp;Records in '$table': <strong>" . $count_row['count'] . "</strong></p>";
        
        if ($table == 'reservations' && $count_row['count'] > 0) {
            echo "<h4>Sample reservations:</h4>";
            $sample = $conn->query("SELECT nom, cin, telephone, voiture, immatricule FROM reservations LIMIT 3");
            echo "<table border='1' style='border-collapse:collapse'>";
            echo "<tr><th>Nom</th><th>CIN</th><th>Tél</th><th>Voiture</th><th>Immatricule</th></tr>";
            while ($row = $sample->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
                echo "<td>" . htmlspecialchars($row['cin']) . "</td>";
                echo "<td>" . htmlspecialchars($row['telephone']) . "</td>";
                echo "<td>" . htmlspecialchars($row['voiture']) . "</td>";
                echo "<td>" . htmlspecialchars($row['immatricule']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p style='color:red'>✗ Table '$table' does NOT exist</p>";
    }
}

echo "<hr>";
echo "<p><a href='fiche.php'>Go to Fiche des réservations</a></p>";
echo "<p><a href='reservation.html'>Make a reservation</a></p>";
?>