<?php
session_start();
 
// Si pas d'utilisateur connecté, afficher le message et arrêter
if (!isset($_SESSION["user_id"])) {
    echo "<script>
        alert('⚠️ Veuillez vous connecter pour ajouter un favori !');
    </script>";
    exit();
}
 
// Si on arrive ici, l'utilisateur est connecté
$conn = mysqli_connect("localhost", "root", "", "projweb1");
 
if (!$conn) {
    die("Connexion echouee : " . mysqli_connect_error());
}
 
$user_id        = $_SESSION["user_id"];
$nom_restaurant = $_POST["nom_restaurant"];
 
// Requête sécurisée avec prepared statement
$requete = $conn->prepare("INSERT INTO favoris (user_id, nom_restaurant) VALUES (?, ?)");
$requete->bind_param("is", $user_id, $nom_restaurant);
 
if ($requete->execute()) {
    echo "<script>
        alert('❤️ Favori ajouté avec succès !');
    </script>";
} else {
    echo "<script>
        alert('❌ Erreur lors de l\\'ajout du favori');
    </script>";
}
 
$requete->close();
mysqli_close($conn);
?>