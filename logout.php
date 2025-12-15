<?php
session_start();

// Vider toutes les variables de session
$_SESSION = array();

// Détruire la session et supprimer les cookies de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_unset();  // Supprime toutes les variables de session
session_destroy(); // Détruit la session

header("Content-Type: application/json");
echo json_encode(["status" => "success", "message" => "Vous êtes déconnecté avec succès."]);
exit();