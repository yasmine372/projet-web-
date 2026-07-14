<?php
session_start();


if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "projweb1");

if (!$conn) {
    die("Erreur connexion à la base de données");
}

$user_id = $_SESSION["user_id"];
$telephone = isset($_POST["telephone"]) ? trim($_POST["telephone"]) : "";
$adresse = isset($_POST["adresse"]) ? trim($_POST["adresse"]) : "";
$produits = isset($_POST["produits"]) ? trim($_POST["produits"]) : "";
$total = isset($_POST["total"]) ? (int)$_POST["total"] : 0;


if (empty($telephone) || empty($adresse) || empty($produits) || $total <= 0) {
    echo "<script>alert('Erreur : données invalides'); window.history.back();</script>";
    exit();
}


$stmt = $conn->prepare("INSERT INTO commandes (user_id, telephone, adresse, produits, total, date_commande) 
                        VALUES (?, ?, ?, ?, ?, NOW())");

if (!$stmt) {
    die("Erreur préparation requête: " . $conn->error);
}

$stmt->bind_param("isssi", $user_id, $telephone, $adresse, $produits, $total);

if ($stmt->execute()) {
    
    echo "<script>alert('✅ Commande validée avec succès!'); window.location.href = 'compte.php';</script>";
} else {
   
    echo "<script>alert('❌ Erreur lors de l\\'enregistrement: " . $stmt->error . "'); window.history.back();</script>";
}

$stmt->close();
mysqli_close($conn);
?>