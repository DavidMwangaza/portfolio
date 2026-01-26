<?php
// Configuration
$to = "votre-email@example.com"; // Remplacez par votre adresse email
$subject = "Nouveau message depuis le portfolio";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer et nettoyer les données
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $mobile = htmlspecialchars($_POST['mobile']);
    $message = htmlspecialchars($_POST['message']);
    
    // Valider l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?error=invalid_email");
        exit();
    }
    
    // Créer le message email
    $email_body = "Nouveau message depuis le formulaire de contact:\n\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Mobile: $mobile\n\n";
    $email_body .= "Message:\n$message\n";
    
    // En-têtes de l'email
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Envoyer l'email
    if (mail($to, $subject, $email_body, $headers)) {
        header("Location: contact.php?success=1");
    } else {
        header("Location: contact.php?error=send_failed");
    }
    exit();
} else {
    // Si accès direct sans POST, rediriger vers le formulaire
    header("Location: contact.php");
    exit();
}
?>
