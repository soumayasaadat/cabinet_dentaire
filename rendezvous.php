<?php
include 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $date_rdv = $_POST['date'];
    $message = $_POST['message'];

    $sql = "INSERT INTO rendezvous (nom, email, telephone, date_rdv, message)
            VALUES ('$nom', '$email', '$telephone', '$date_rdv',  '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<h2>Votre rendez-vous a été enregistré avec succès !</h2>";
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
