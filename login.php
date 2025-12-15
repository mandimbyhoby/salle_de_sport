<?php
session_start();
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "sportdb");

// Vérification de la connexion à la base de données
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Erreur de connexion : " . $conn->connect_error]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : null;
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : null;

    // Vérification des champs vides
    if (empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires."]);
        exit();
    }

    // Préparation de la requête SQL
    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Erreur SQL : " . $conn->error]);
        exit();
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Vérification si l'utilisateur existe
    if (!$user) {
        echo json_encode(["status" => "error", "message" => "Nom d'utilisateur incorrect."]);
        exit();
    }

    // Vérification du mot de passe
    if (!password_verify($password, $user["password"])) {
        echo json_encode(["status" => "error", "message" => "Mot de passe incorrect."]);
        exit();
    }

    // Stocker la session utilisateur
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    // Réponse JSON pour le frontend avec message de bienvenue
    echo json_encode(["status" => "success", "message" => "Bienvenue, " . $_SESSION["username"] . " !"]);
    exit();
}
?>