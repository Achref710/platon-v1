<?php
// pages/process-reserve.php - Traitement réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $date = $_POST['date'];
    $personnes = $_POST['personnes'];
    
    // Ici, normalement on enregistrerait en base de données
    // Pour l'instant on affiche juste un message
    
    echo "<div class='container mt-5'>
            <div class='alert alert-success'>
                <h4>Réservation confirmée !</h4>
                <p>Merci $nom, votre réservation pour $personnes personnes le $date est confirmée.</p>
                <p>Un email de confirmation a été envoyé à $email</p>
            </div>
            <a href='?page=home' class='btn btn-primary'>Retour à l'accueil</a>
          </div>";
    exit();
}
?>