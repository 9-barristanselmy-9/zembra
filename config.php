<?php
$servername = "localhost";
$username   = "root"; // par défaut en local
$password   = "";     // vide en local (XAMPP/WAMP)
$dbname     = "zembra_rent";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Échec connexion : " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
