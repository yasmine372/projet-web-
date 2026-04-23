<?php
session_start();

// ✅ vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    echo "<script>
        alert('Vous devez vous connecter !');
        window.location.href = 'login.html';
    </script>";
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "projweb1");

if (!$conn) {
    die("Connexion echouee : " . mysqli_connect_error());
}

// récupérer l'id de l'utilisateur connecté
$user_id   = $_SESSION["user_id"];
$telephone = $_POST["telephone"];
$adresse   = $_POST["adresse"];
$produits  = $_POST["produits"];
$total     = $_POST["total"];

// ✅ insérer la commande liée à l'utilisateur
$requete = "INSERT INTO commandes (user_id, telephone, adresse, produits, total)
            VALUES ('$user_id', '$telephone', '$adresse', '$produits', '$total')";

if (mysqli_query($conn, $requete)) {
    echo "<script>
        alert('Commande validee ! Merci " . $_SESSION['prenom'] . "');
        window.location.href = 'page1.html';
    </script>";
} else {
    echo "<script>
        alert('Erreur commande !');
        window.location.href = 'panier.html';
    </script>";
}

mysqli_close($conn);
?>