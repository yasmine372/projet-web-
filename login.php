<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "projweb1");
if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

$email    = trim($_POST["email"] ?? "");
$mdp      = $_POST["mdp"] ?? "";
$redirect = $_POST["redirect"] ?? "home.html";

if (str_contains($redirect, "://") || str_starts_with($redirect, "//")) {
    $redirect = "home.html";
}

$stmt = $conn->prepare("SELECT id, prenom, mdp FROM utilisateurs WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultat = $stmt->get_result();

if ($resultat && $resultat->num_rows > 0) {
    $user = $resultat->fetch_array(MYSQLI_ASSOC);

    if (password_verify($mdp, $user["mdp"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["prenom"]  = $user["prenom"];

        echo "<script>
            alert('Bienvenue " . htmlspecialchars($user['prenom']) . " !');
            window.location.href = '" . htmlspecialchars($redirect) . "';
        </script>";
        exit();
    }
}

echo "<script>
    alert('Email ou mot de passe incorrect !');
    window.location.href = 'login.html?redirect=" . urlencode($redirect) . "';
</script>";

mysqli_close($conn);
exit();
?>