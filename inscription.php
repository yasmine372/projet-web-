<?php
$conn = mysqli_connect("localhost", "root", "", "projweb1");

if (!$conn) {
    die("Connexion echouee : " . mysqli_connect_error());
}

$nom            = $_POST["nom"];
$prenom         = $_POST["prenom"];
$email          = $_POST["email"];
$mdp            = $_POST["mdp"];
$genre          = $_POST["genre"];
$date_naissance = $_POST["dateNaissance"];

$requete = "INSERT INTO utilisateurs (nom, prenom, email, mdp, genre, date_naissance)
            VALUES ('$nom', '$prenom', '$email', '$mdp', '$genre', '$date_naissance')";

if (mysqli_query($conn, $requete)) {
    echo "<script>
        alert('Inscription reussie !');
        window.location.href = 'login.html';
    </script>";
} else {
    echo "<script>
        alert('Erreur inscription !');
        window.location.href = 'inscription.html';
    </script>";
}

mysqli_close($conn);

?>