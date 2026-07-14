<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Let's discover Tunisia</title>
    <link rel="stylesheet" href="page1.css">
</head>
<body>

<header>
    <h1>Let's discover Tunisia</h1>
    <nav>
        <ul>
            <li><a href="page1.php">Home</a></li>

            <?php if (isset($_SESSION["user_id"])): ?>
                
                <li><a href="compte.php">Mon Compte</a></li>
            <?php else: ?>
                <!-- Pas connecté : on affiche Inscription -->
                <li><a href="inscription.php">Inscription</a></li>
            <?php endif; ?>

            <li><a href="histoire.html">Histoire</a></li>
            <li><a href="Panier redirect.php">
                <img src="panier.jpg" alt="Panier" class="rond">
            </a></li>
        </ul>
    </nav>
</header>

<main>

    <div class="slider">
        <img id="sliderImage" src="tunisia1.png" alt="Tunisia">
    </div>

    <div class="dropdown">
        <button class="dropbtn">Choisir un gouvernorat ▾</button>
        <div class="dropdown-content">
            <a href="#" onclick="choisirGouvernorat(event, 'Tunis')">Tunis</a>
            <a href="#" onclick="choisirGouvernorat(event, 'Djerba')">Djerba</a>
            <a href="#" onclick="choisirGouvernorat(event, 'Bizerte')">Bizerte</a>
        </div>
    </div>

    <table class="best-places">
        <tr>
            <td class="region">
                <img src="top1.jpg" alt="Chott el Jerid">
                <a href="top1.html" class="btn">Chott el Jerid</a>
            </td>
            <td class="region">
                <img src="top2.jpg" alt="Korbous">
                <a href="top2.html" class="btn">Korbous</a>
            </td>
            <td class="region">
                <img src="top3.jpg" alt="Zembra Zembretta">
                <a href="top3.html" class="btn">Zembra Zembretta</a>
            </td>
        </tr>
    </table>

</main>

<footer>
    <div class="footer1">
        <ul class="socialmedia">
            <li><img src="facebook.png" alt="Facebook" class="icon"> Let's discover Tunisia</li>
            <li><img src="twitter.png" alt="Twitter" class="icon"> Let's discover Tunisia</li>
            <li><img src="instagram.png" alt="Instagram" class="icon"> Let's discover Tunisia</li>
        </ul>
    </div>
</footer>

<script>
    const images = ["tunisia1.png", "tunisia2.jpg", "tunisia3.png", "tunisia4.png"];
    let i = 0;
    const sliderImg = document.getElementById("sliderImage");

    function slider() {
        sliderImg.style.opacity = 0;
        setTimeout(() => {
            i = (i + 1) % images.length;
            sliderImg.src = images[i];
            sliderImg.style.opacity = 1;
        }, 400);
    }
    sliderImg.src = images[0];
    sliderImg.style.opacity = 1;
    setInterval(slider, 3000);

    function choisirGouvernorat(event, ville) {
        event.preventDefault();
        if (ville === "Tunis")   window.location.href = "tunis.html";
        if (ville === "Djerba")  window.location.href = "djerba.html";
        if (ville === "Bizerte") window.location.href = "bizerte.html";
    }
</script>

</body>
</html>