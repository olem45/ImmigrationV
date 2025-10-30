<?php
// Vérifie que le formulaire a bien été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupère les données du formulaire en toute sécurité
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);

    // Adresse email de destination
    $destinataire = "prestonolem@proton.me";
    
    // Sujet de l'email
    $sujet_final = "Nouveau message du site web : " . $sujet;

    // Construction du contenu de l'email
    $contenu_email = "Nom: $nom\n";
    $contenu_email .= "Email: $email\n\n";
    $contenu_email .= "Message:\n$message\n";

    // En-têtes pour l'email
    $entetes = "From: " . $email . "\r\n" .
               "Reply-To: " . $email . "\r\n" .
               "Content-Type: text/plain; charset=UTF-8\r\n" .
               "X-Mailer: PHP/" . phpversion();

    // Envoi de l'email
    if (mail($destinataire, $sujet_final, $contenu_email, $entetes)) {
        echo "Votre message a été envoyé avec succès !";
    } else {
        echo "Une erreur est survenue, veuillez réessayer plus tard.";
    }

} else {
    // Si la page est accédée directement sans formulaire
    echo "Accès non autorisé.";
}
?>