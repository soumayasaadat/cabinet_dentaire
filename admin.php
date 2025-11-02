<?php

session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base = "cbinet_dentaire";
$conn = mysqli_connect($serveur, $utilisateur, $motdepasse, $base);

if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM rendezvous");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau des rendez-vous</title>
<style>
body { font-family: Arial; background: #f4f9ff; text-align: center; }
table { margin: 20px auto; border-collapse: collapse; width: 80%; background: white; }
th, td { border: 1px solid #ccc; padding: 10px; }
th { background: #007BFF; color: white; }
a { color: red; text-decoration: none; }
</style>
</head>
<body>

<h2>Liste des rendez-vous</h2>
<table>
<tr>
<th>ID</th>
<th>Nom</th>
<th>Email</th>
<th>Téléphone</th>
<th>Date</th>
<th>Message</th>
<th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nom'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['telephone'] ?></td>
<td><?= $row['date_rdv'] ?></td>
<td><?= $row['message'] ?></td>
<td><a href="supprimer.php?id=<?= $row['id'] ?>">Supprimer</a></td>
</tr>
<?php } ?>

</table>
<a href="logout.php">Se déconnecter</a>

</body>
</html>
