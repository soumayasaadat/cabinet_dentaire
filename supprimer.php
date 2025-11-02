<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'connexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM rendezvous WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Erreur de suppression : " . mysqli_error($conn);
    }
}
?>
