<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Djerba</title>
    <link rel="stylesheet" href="restaurants1.css">
</head>
<body>
    <header>
        <h1>Let's discover Tunisia</h1>
        <nav> 
            <ul>
                <li><a href="page1.html">Home </a></li>
                <li><a href="inscription.html">Inscription </a></li>
                <li><a href="histoire.html">History</a></li>
            </ul>
        </nav>
    </header>
    
    <main>
        <h3>meilleurs cafees en tunisie </h3>
        <table class="cafes">
            <tr>
 
                <td class="region" align="center">
                    <img src="Café le Paradis.jpg" alt="Café le Paradis "><br>
                    <a href="https://www.google.com/search?q=Caf%C3%A9+le+Paradis+Djerba+Tunisie" class="btn">Café le Paradis</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Café le Paradis')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="la-terrasse.jpg" alt="  La Vague Coffees "><br>
                    <a href="https://www.google.com/search?q=La+Vague+Coffee+Djerba+Tunisie" class="btn"> La Vague Coffee </a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'La Vague Coffee')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="Au Quai.jpg" alt="Au Quai"><br>
                    <a href="https://www.google.com/search?q=Au+Quai+Djerba+Tunisie" class="btn">Au Quai</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Au Quai')">🤍</button>
                </td>
                
            </tr>
        </table>
 
        <h3>meilleurs restaurants en tunisie </h3>
        <table class="restaurant">
            <tr>
 
                <td class="region" align="center">
                    <img src="brikisa7ak.jpg" alt="Brik Ishak"><br>
                    <a href="https://www.google.com/search?q=Brik+Ishak+Djerba+Tunisie" class="btn">Brik Ishak</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Brik Ishak')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="lavilla.jpg" alt="la villa Djerba"><br>
                    <a href="https://www.google.com/search?q=Villa+Djerba+Tunisie" class="btn">la villa Djerba</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'la villa Djerba')">🤍</button>
                </td>
                
                <td class="region" align="center">
                    <img src="Haroun.jpg" alt="Restaurant Haroun"><br>
                    <a href="https://www.google.com/search?q=Restaurant+Haroun+Djerba+Tunisie" class="btn">Restaurant Haroun</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Restaurant Haroun')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="RESTAURANTMALOUF.jpg" alt="RESTAURANT MALOUF "><br>
                    <a href="https://www.google.com/search?q=Restaurant+Malouf+Djerba+Tunisie" class="btn">RESTAURANT MALOUF</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'RESTAURANT MALOUF')">🤍</button>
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
 
            // créer formulaire invisible et envoyer vers PHP
            var form = document.createElement("form");
            form.method = "post";
            form.action = "ajouter_favori.php";
 
            var input = document.createElement("input");
            input.type  = "hidden";
            input.name  = "nom_restaurant";
            input.value = nomRestaurant;
 
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
 
        } else {
            btn.innerText = "🤍";
        }
    }
    </script>
 
</body>
</html>