<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "projweb1");

if (!$conn) {
    die("Erreur connexion");
}

$user_id = $_SESSION["user_id"];

$stmt_user = $conn->prepare("SELECT * FROM utilisateurs WHERE id = ? LIMIT 1");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();
$stmt_user->close();

$stmt_cmd = $conn->prepare("SELECT * FROM commandes WHERE user_id = ?");
$stmt_cmd->bind_param("i", $user_id);
$stmt_cmd->execute();
$result_cmd = $stmt_cmd->get_result();

// ✅ MODIFIÉ : Ajouter la colonne 'page' dans la requête
$stmt_fav = $conn->prepare("SELECT nom_restaurant, page FROM favoris WHERE user_id = ?");
$stmt_fav->bind_param("i", $user_id);
$stmt_fav->execute();
$result_fav = $stmt_fav->get_result();
$stmt_fav->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte</title>
    <link rel="stylesheet" href="compte.css">
</head>
<body>

<h1>Mon Compte</h1>

<div class="content-wrap">

    <h2>Mes Informations</h2>
    <div class="infos-box">
        <p><strong>Nom :</strong> <?php echo htmlspecialchars($user["nom"]); ?></p>
        <p><strong>Prénom :</strong> <?php echo htmlspecialchars($user["prenom"]); ?></p>
        <p><strong>Email :</strong> <?php echo htmlspecialchars($user["email"]); ?></p>
    </div>

    <h2>Mes Favoris</h2>
    <?php if ($result_fav && $result_fav->num_rows > 0): ?>
        <ul>
            <?php while ($fav = $result_fav->fetch_assoc()): ?>
               
                <li>❤️ <a href="<?php echo htmlspecialchars($fav['page']); ?>#<?php echo htmlspecialchars($fav['nom_restaurant']); ?>">
                    <?php echo htmlspecialchars($fav["nom_restaurant"]); ?>
                </a></li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p><em>Vous n'avez pas encore de favoris.</em></p>
    <?php endif; ?>

    <h2>Mes Commandes</h2>
    <?php if ($result_cmd && $result_cmd->num_rows > 0): ?>
        <table class='commandes-table'>
            <tr>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Produits</th>
                <th>Total</th>
                <th>Date</th>
                <th>Statut</th>
            </tr>

            <?php while ($cmd = $result_cmd->fetch_assoc()): ?>
                <?php
                    $date_commande = new DateTime($cmd["date_commande"]);
                    $aujourd_hui   = new DateTime();
                    $diff          = $aujourd_hui->diff($date_commande)->days;

                    if ($diff >= 2) {
                        $statut  = " Livré";
                        $couleur = "green";
                    } else {
                        $statut  = " En cours";
                        $couleur = "orange";
                    }
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($cmd["telephone"]); ?></td>
                    <td><?php echo htmlspecialchars($cmd["adresse"]); ?></td>
                    <td><?php echo htmlspecialchars($cmd["produits"]); ?></td>
                    <td><?php echo $cmd["total"]; ?> TND</td>
                    <td><?php echo date("d/m/Y H:i", strtotime($cmd["date_commande"])); ?></td>
                    <td style="color:<?php echo $couleur; ?>; font-weight:bold;">
                        <?php echo $statut; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php else: ?>
        <p><em>Vous n'avez pas encore de commandes.</em></p>
    <?php endif; ?>

    <div class="logout-section">
        <a href="page1.php" class="btn-logout">⬅ Retour à l'accueil</a>
        <a href="deconnexion.php" class="btn-logout">Se déconnecter</a>
    </div>

</div>

</body>
</html>

<?php
$stmt_cmd->close();
mysqli_close($conn);
?>