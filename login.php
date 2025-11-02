<?php
session_start();
include 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 🩵 Ici on change les noms de colonnes selon ta base :
    $sql = "SELECT * FROM admin WHERE nom_utilisateur='$username' AND mot_de_passe='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit;
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion administrateur</title>
<style>
body { font-family: Arial; background: #f4f9ff; text-align: center; margin-top: 100px; }
form { background: white; display: inline-block; padding: 20px; border-radius: 10px; }
input { display: block; margin: 10px auto; padding: 10px; width: 80%; }
button { background: #007BFF; color: white; border: none; padding: 10px 20px; cursor: pointer; }
button:hover { background: #0056b3; }
</style>
</head>
<body>
<h2>Connexion administrateur</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Nom d'utilisateur" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
    <p style="color:red;"><?php if(isset($erreur)) echo $erreur; ?></p>
</form>
</body>
</html>
