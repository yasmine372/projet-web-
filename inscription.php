<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "projweb1");
if (!$conn) {
    die("Connexion echouee : " . mysqli_connect_error());
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom            = trim($_POST["nom"] ?? "");
    $prenom         = trim($_POST["prenom"] ?? "");
    $email          = trim($_POST["email"] ?? "");
    $mdp            = $_POST["mdp"] ?? "";
    $genre          = $_POST["genre"] ?? "";
    $date_naissance = $_POST["dateNaissance"] ?? "";
    $redirect       = $_POST["redirect"] ?? "";
    $after          = $_POST["after"] ?? "page1.php";

    if ($nom === "" || $prenom === "" || $email === "" || $mdp === "" || $genre === "" || $date_naissance === "") {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $erreur = "Cet email existe déjà. Connectez-vous.";
        } else {
            $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

            $stmt2 = $conn->prepare("INSERT INTO utilisateurs (nom, prenom, email, mdp, genre, date_naissance) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("ssssss", $nom, $prenom, $email, $mdp_hash, $genre, $date_naissance);

            if ($stmt2->execute()) {
                if ($redirect === "login") {
                    $destination = "login.html?redirect=" . urlencode($after);
                } else {
                    $destination = "page1.php    ";
                }

                echo "<script>
                    alert('Inscription reussie !');
                    window.location.href = '" . htmlspecialchars($destination) . "';
                </script>";
                exit();
            } else {
                $erreur = "Erreur inscription !";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'inscription</title>
    <link rel="stylesheet" href="inscription.css">
</head>

<body>

<div class="division">

    <div class="inscri1">
        <h3>Welcome back</h3>
        <p>
            Découvrez avant tout le monde les nouvelles places touristiques en Tunisie.
            <br><br>
            <b>Inscrivez-vous et commencez votre aventure dès maintenant !</b>
        </p>
    </div>

    <div class="inscription">

        <?php if ($erreur !== ""): ?>
            <p style="color:red; font-weight:bold;"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form id="formInscription" action="inscription.php" method="post">

            <input type="hidden" name="redirect" id="hiddenRedirect" value="<?= htmlspecialchars($_GET['redirect'] ?? $_POST['redirect'] ?? '') ?>">
            <input type="hidden" name="after"    id="hiddenAfter"    value="<?= htmlspecialchars($_GET['after']    ?? $_POST['after']    ?? 'page1.php') ?>">

            <label>Nom</label>
            <input type="text" id="nom" name="nom" required>

            <label>Prénom</label>
            <input type="text" id="prenom" name="prenom" required>

            <label>Email</label>
            <input type="email" id="email" name="email" required>

            <label>Mot de passe :</label>
            <input type="password" id="mdp" name="mdp" required>

            <div class="radio-group">
                <label>Genre :</label><br>
                <input type="radio" name="genre" value="homme" required> Homme
                <input type="radio" name="genre" value="femme"> Femme
            </div>

            <label>Date de naissance</label>
            <input type="date" id="dateNaissance" name="dateNaissance" required>

            <input type="submit" value="S'inscrire">

        </form>

    </div>

</div>

<script>
function validerAge(dateNaissance) {
    let aujourd_hui = new Date();
    let naissance   = new Date(dateNaissance);
    let age = aujourd_hui.getFullYear() - naissance.getFullYear();

    let moisActuel    = aujourd_hui.getMonth();
    let moisNaissance = naissance.getMonth();

    if (moisActuel < moisNaissance ||
       (moisActuel === moisNaissance && aujourd_hui.getDate() < naissance.getDate())) {
        age--;
    }
    return age;
}

function gererInscription(e) {
    e.preventDefault();

    let nom           = document.getElementById("nom").value.trim();
    let prenom        = document.getElementById("prenom").value.trim();
    let email         = document.getElementById("email").value.trim();
    let mdp           = document.getElementById("mdp").value;
    let dateNaissance = document.getElementById("dateNaissance").value;
    let genre         = document.querySelector('input[name="genre"]:checked');

    if (nom === "" || prenom === "") {
        alert("Veuillez remplir votre nom et prénom !");
        return;
    }

    let patternLettre = /^[a-zA-ZÀ-ÿ\s'-]+$/;
    if (!patternLettre.test(nom)) {
        alert("Le nom doit contenir uniquement des lettres !");
        return;
    }
    if (!patternLettre.test(prenom)) {
        alert("Le prénom doit contenir uniquement des lettres !");
        return;
    }

    if (mdp.length < 8) {
        alert("Le mot de passe doit contenir au moins 8 caractères !");
        return;
    }

    let emailPattern = /^[^\s@]+@(gmail\.com|icloud\.com|yahoo\.com)$/;
    if (!emailPattern.test(email)) {
        alert("Email invalide ! Utilisez gmail.com, icloud.com ou yahoo.com");
        return;
    }

    if (!genre) {
        alert("Veuillez sélectionner votre genre !");
        return;
    }

    if (!dateNaissance) {
        alert("Veuillez entrer votre date de naissance !");
        return;
    }

    let age = validerAge(dateNaissance);
    if (age < 12) {
        alert("Vous devez avoir au moins 12 ans !");
        return;
    }

    document.getElementById("formInscription").submit();
}

document.getElementById("formInscription").addEventListener("submit", gererInscription);
</script>

</body>
</html>