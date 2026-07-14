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
        <h3>meilleurs cafées en tunisie</h3>
        <table class="cafes">
            <tr>

                <td id="Cafe_le_Paradis" class="region" align="center">
                    <img src="Café le Paradis.jpg" alt="Café le Paradis"><br>
                    <a href="https://www.google.com/search?q=Caf%C3%A9+le+Paradis+Djerba+Tunisie" class="btn">Café le Paradis</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Café le Paradis')">🤍</button>
                </td>

                <td id="La_Vague_Coffee" class="region" align="center">
                    <img src="la-terrasse.jpg" alt="La Vague Coffee"><br>
                    <a href="https://www.google.com/search?q=La+Vague+Coffee+Djerba+Tunisie" class="btn">La Vague Coffee</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'La Vague Coffee')">🤍</button>
                </td>

                <td id="Au_Quai" class="region" align="center">
                    <img src="Au Quai.jpg" alt="Au Quai"><br>
                    <a href="https://www.google.com/search?q=Au+Quai+Djerba+Tunisie" class="btn">Au Quai</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Au Quai')">🤍</button>
                </td>
                
            </tr>
        </table>

        <h3>meilleurs restaurants en tunisie</h3>
        <table class="restaurant">
            <tr>

                <td id="Brik_Ishak" class="region" align="center">
                    <img src="brikisa7ak.jpg" alt="Brik Ishak"><br>
                    <a href="https://www.google.com/search?q=Brik+Ishak+Djerba+Tunisie" class="btn">Brik Ishak</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Brik Ishak')">🤍</button>
                </td>

                <td id="la_villa_Djerba" class="region" align="center">
                    <img src="lavilla.jpg" alt="la villa Djerba"><br>
                    <a href="https://www.google.com/search?q=Villa+Djerba+Tunisie" class="btn">la villa Djerba</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'la villa Djerba')">🤍</button>
                </td>
                
                <td id="Restaurant_Haroun" class="region" align="center">
                    <img src="Haroun.jpg" alt="Restaurant Haroun"><br>
                    <a href="https://www.google.com/search?q=Restaurant+Haroun+Djerba+Tunisie" class="btn">Restaurant Haroun</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Restaurant Haroun')">🤍</button>
                </td>

                <td id="RESTAURANT_MALOUF" class="region" align="center">
                    <img src="RESTAURANTMALOUF.jpg" alt="RESTAURANT MALOUF"><br>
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
    
    window.addEventListener("load", function () {
        const hash = window.location.hash;
        if (hash) {
            
            const nomRestaurant = decodeURIComponent(hash.substring(1));
            const idElement = nomRestaurant.replace(/\s+/g, '_');
            const el = document.getElementById(idElement);
            
            if (el) {
                el.scrollIntoView({ behavior: "smooth", block: "center" });
                el.style.outline = "3px solid #e74c3c";
                el.style.borderRadius = "8px";
                el.style.padding = "10px";
            }
        }
    });

    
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
            input2.value = "restaurants2.php";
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