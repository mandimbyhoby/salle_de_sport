<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sportdb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
} else {
    echo "Connexion réussie à la base de données !";
}
?>