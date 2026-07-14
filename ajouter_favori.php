<?php
session_start();


if (!isset($_SESSION["user_id"])) {
    $referer = $_SERVER['HTTP_REFERER'] ?? 'page1.php';
    $page = basename(parse_url($referer, PHP_URL_PATH));

    echo "<script>
        alert('Veuillez vous connecter');
        window.location.href = 'login.html?redirect=" . urlencode($page) . "';
    </script>";
    exit();
}


$conn = mysqli_connect("localhost", "root", "", "projweb1");

if (!$conn) {
    die("Erreur connexion : " . mysqli_connect_error());
}

$user_id = $_SESSION["user_id"];
$nom_restaurant = $_POST["nom_restaurant"] ?? "";


if (empty($nom_restaurant)) {
    echo "<script>
        alert('Restaurant invalide');
        window.history.back();
    </script>";
    exit();
}

$page_provenance = $_POST["page_provenance"] ?? 'restaurants1.php';


$pages_valides = ['restaurants1.php', 'restaurants2.php', 'restaurants4.php', 'djerba.php', 'bizerte.php'];
if (!in_array($page_provenance, $pages_valides)) {
    $page_provenance = 'restaurants1.php';
}


$stmt_check = $conn->prepare("SELECT id FROM favoris WHERE user_id = ? AND nom_restaurant = ?");
$stmt_check->bind_param("is", $user_id, $nom_restaurant);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$stmt_check->close();

if ($result_check->num_rows > 0) {
    
    $stmt = $conn->prepare("DELETE FROM favoris WHERE user_id = ? AND nom_restaurant = ?");
    $stmt->bind_param("is", $user_id, $nom_restaurant);
    
    if ($stmt->execute()) {
        echo "<script>
            alert('❌ Supprimé des favoris');
            window.history.back();
        </script>";
    } else {
        echo "<script>
            alert('Erreur lors de la suppression');
            window.history.back();
        </script>";
    }
} else {
    
    $stmt = $conn->prepare("INSERT INTO favoris (user_id, nom_restaurant, page) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $nom_restaurant, $page_provenance);
    
    if ($stmt->execute()) {
        echo "<script>
            alert('❤️ Ajouté aux favoris !');
            window.history.back();
        </script>";
    } else {
        echo "<script>
            alert('Erreur lors de l\\'ajout aux favoris');
            window.history.back();
        </script>";
    }
}

$stmt->close();
mysqli_close($conn);
?>