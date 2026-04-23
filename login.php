<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "projweb1");

if (!$conn) {
    die("Connexion echouee : " . mysqli_connect_error());
}

$email = $_POST["email"];
$mdp   = $_POST["mdp"];

$requete  = "SELECT * FROM utilisateurs WHERE email='$email' AND mdp='$mdp'";
$resultat = mysqli_query($conn, $requete);

if (mysqli_num_rows($resultat) > 0) {

    $user = mysqli_fetch_array($resultat);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["prenom"]  = $user["prenom"];

    // ✅ Rediriger vers panier.php (pas .html !)
    echo "<script>
        alert('Bienvenue " . $user['prenom'] . " !');
        window.location.href = 'panier.php';
    </script>";

} else {
    echo "<script>
        alert('Email ou mot de passe incorrect !');
        window.location.href = 'login.html';
    </script>";
}

mysqli_close($conn);
?>