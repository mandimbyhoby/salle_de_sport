<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if (empty($nom) || empty($email) || empty($message)) {
        die("Erreur : Tous les champs sont obligatoires.");
    }

    $mail = new PHPMailer(true);

    try {
        // Configuration du serveur SMTP de Gmail
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'rakotoarijaona04@gmail.com'; // Remplace par ton email Gmail
        $mail->Password = 'pxrg nxnw pwci yzyh  '; // Remplace par le mot de passe d'application généré
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Destinataire
        $mail->setFrom($email, $nom);
        $mail->addAddress('rakotoarijaona04@gmail.com');

        // Contenu de l'email
        $mail->isHTML(false);
        $mail->Subject = "Nouveau message de contact de $nom";
        $mail->Body = "Nom : $nom\nEmail : $email\n\nMessage :\n$message";

        // Envoi du mail
        $mail->send();
        echo "success"; // Réponse pour AJAX
    } catch (Exception $e) {
        echo "Erreur lors de l'envoi du message : {$mail->ErrorInfo}";
    }
}
?>