<?php
session_start();
$conn = new mysqli("localhost", "root", "", "sportdb"); // Correction du nom de la base de données

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Erreur de connexion : " . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = isset($_POST["nom"]) ? trim($_POST["nom"]) : null;
    $prenom = isset($_POST["prenom"]) ? trim($_POST["prenom"]) : null;
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : null;
    $contact = isset($_POST["contact"]) ? trim($_POST["contact"]) : null;
    $adresse = isset($_POST["adresse"]) ? trim($_POST["adresse"]) : null;
    $ville = isset($_POST["ville"]) ? trim($_POST["ville"]) : null;
    $code_postal = isset($_POST["code_postal"]) ? trim($_POST["code_postal"]) : null;
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : null;
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : null;

    if (!$nom || !$prenom || !$email || !$contact || !$adresse || !$ville || !$code_postal || !$username || !$password) {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires."]);
        exit();
    }

    // Vérifier si l'email existe déjà
    $checkUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkUser->bind_param("s", $email);
    $checkUser->execute();
    $result = $checkUser->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Cet email est déjà utilisé."]);
        exit();
    }

    // Hachage du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insertion des données
    $stmt = $conn->prepare("INSERT INTO users (nom, prenom, email, contact, adresse, ville, code_postal, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $nom, $prenom, $email, $contact, $adresse, $ville, $code_postal, $username, $hashedPassword);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Inscription réussie !"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erreur lors de l'inscription : " . $conn->error]);
    }
}
?>