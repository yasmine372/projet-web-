<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants & Cafés Tunisia</title>
    <link rel="stylesheet" href="restaurants1.css">
</head>

<body>

<header>
    <h1>Let's discover Tunisia</h1>
    <nav> 
        <ul>
            <li><a href="page1.php">Home</a></li>
            <li>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="compte.php">Mon Compte</a>
                <?php else: ?>
                    <a href="inscription.php">Inscription</a>
                <?php endif; ?>
            </li>
            <li><a href="histoire.html">History</a></li>
        </ul>
    </nav>
</header>

<main>

<h3>Meilleurs cafés en Tunisie</h3>

<table class="cafes">
    <tr>

        <td id="Restaurant_Bou" class="region" align="center">
            <img src="bousidibou.jpg" alt="restaurant Bou"><br>
            <a href="https://www.google.com/search?q=Bousidibou+Tunisie" class="btn">Restaurant Bou</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Restaurant Bou')">🤍</button>
        </td>

        <td id="Cafe_des_delices" class="region" align="center">
            <img src="cafedesdelices.jpg" alt="Cafe des delices"><br>
            <a href="https://www.google.com/search?q=Cafe+des+delices+Tunisie" class="btn">Cafe des delices</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Cafe des delices')">🤍</button>
        </td>

        <td id="Ceramic_Cafe" class="region" align="center">
            <img src="ceramic.jpg" alt="Ceramic Café"><br>
            <a href="https://www.google.com/search?q=Ceramic+Cafe+Studio+Tunisie" class="btn">Ceramic Café</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Ceramic Cafe')">🤍</button>
        </td>

        <td id="Numa_brunch" class="region" align="center">
            <img src="numa.jpg" alt="Numa brunch"><br>
            <a href="https://www.google.com/search?q=NUMA+Tunisie" class="btn">Numa brunch</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Numa brunch')">🤍</button>
        </td>

    </tr>
</table>

<h3>Meilleurs restaurants en Tunisie</h3>

<table class="restaurant">
    <tr>

        <td id="Secrito" class="region" align="center">
            <img src="secrito.jpg" alt="Secrito"><br>
            <a href="https://www.google.com/search?q=SECRITO+Tunisie" class="btn">Secrito</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Secrito')">🤍</button>
        </td>

        <td id="Dkik_et_Zit" class="region" align="center">
            <img src="dkik and zit.jpg" alt="Dkik&Zit"><br>
            <a href="https://www.google.com/search?q=DKIK+AND+ZIT+Tunisie" class="btn">Dkik & Zit</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Dkik et Zit')">🤍</button>
        </td>

        <td id="Dar_Zarrouk" class="region" align="center">
            <img src="darzarrouk.jpg" alt="Dar Zarrouk"><br>
            <a href="https://www.google.com/search?q=Dar+Zarrouk+Tunisie" class="btn">Dar Zarrouk</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Dar Zarrouk')">🤍</button>
        </td>

        <td id="Dar_el_Jeld" class="region" align="center">
            <img src="darjeld.jpg" alt="Dar el Jeld"><br>
            <a href="https://www.google.com/search?q=DAR+EL+JELD+Tunisie" class="btn">Dar el Jeld</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Dar el Jeld')">🤍</button>
        </td>

        <td id="Les_dunes" class="region" align="center">
            <img src="lesdunes.jpg" alt="Les dunes"><br>
            <a href="https://www.google.com/search?q=LES+DUNES+Tunisie" class="btn">Les dunes</a><br><br>
            <button class="fav-btn" onclick="toggleFav(this, 'Les dunes')">🤍</button>
        </td>

    </tr>
</table>

</main>

<footer>
    <div class="footer1">
        <ul class="socialmedia">
            <li><img src="facebook.png" class="icon"> Let's discover Tunisia</li>
            <li><img src="twitter.png" class="icon"> Let's discover Tunisia</li>
            <li><img src="instagram.png" class="icon"> Let's discover Tunisia</li>
        </ul>
    </div>
</footer>

<script>




function toggleFav(btn, nomRestaurant) {
    btn.classList.toggle("active");

    if (btn.classList.contains("active")) {
        btn.innerText = "❤️";

        var form = document.createElement("form");
        form.method = "post";
        form.action = "ajouter_favori.php";

        var input1 = document.createElement("input");
        input1.type  = "hidden";
        input1.name  = "nom_restaurant";
        input1.value = nomRestaurant;
        form.appendChild(input1);

        
        var input2 = document.createElement("input");
        input2.type  = "hidden";
        input2.name  = "page_provenance";
        input2.value = "restaurants1.php"; 
        form.appendChild(input2);

        document.body.appendChild(form);
        form.submit();
    } else {
        btn.innerText = "🤍";
    }
}
</script>

</body>
</html>