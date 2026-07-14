<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bizerte</title>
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

                <td id="Best_Voice" class="region" align="center">
                    <img src="Best Voice.jpg" alt="Best Voice"><br>
                    <a href="https://menuweb.menu/restaurants/bizerte/best-voice" class="btn">Best Voice</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Best Voice')">🤍</button>
                </td>

                <td id="Auberge_Le_Pirate" class="region" align="center">
                    <img src="Restaurant Auberge Le Pirate.jpg" alt="Auberge Le Pirate"><br>
                    <a href="https://www.tripadvisor.fr/Restaurant_Review-g480249-d12113762-Reviews-Restaurant_Auberge_Le_Pirate-Bizerte_Bizerte_Governorate.html" class="btn">Auberge Le Pirate</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Auberge Le Pirate')">🤍</button>
                </td>

                <td id="Le_Boudouin" class="region" align="center">
                    <img src="le bedouin.jpg" alt="Le Boudouin"><br>
                    <a href="https://www.google.com/search/Le+Bedouin+Bizerte" class="btn">Le Boudouin</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Le Boudouin')">🤍</button>
                </td>
                
            </tr>
        </table>

        <h3>meilleurs restaurants en tunisie</h3>
        <table class="restaurant">
            <tr>

                <td id="Nova_Italia" class="region" align="center">
                    <img src="Nova Italia.jpg" alt="Nova Italia"><br>
                    <a href="https://restaurantguru.com/Nova-Italia-Bizerte" class="btn">Nova Italia</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Nova Italia')">🤍</button>
                </td>

                <td id="Marine_Club_Restaurant" class="region" align="center">
                    <img src="Marine Club Restaurant.jpg" alt="Marine Club Restaurant"><br>
                    <a href="https://restaurantguru.com/Marine-Club-Restaurant-Bizerte" class="btn">Marine Club Restaurant</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Marine Club Restaurant')">🤍</button>
                </td>
                
                <td id="Lablebi_JABERI" class="region" align="center">
                    <img src="Lablebi JABERI(Retila).jpg" alt="Lablebi JABERI"><br>
                    <a href="https://restaurantguru.com/Lablebi-Jaberi-Retila-Bizerte" class="btn">Lablebi JABERI</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Lablebi JABERI')">🤍</button>
                </td>

                <td id="Piccolino" class="region" align="center">
                    <img src="Piccolino.jpg" alt="Piccolino"><br>
                    <a href="https://restaurantguru.com/Piccolino-Tunisia" class="btn">Piccolino</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Piccolino')">🤍</button>
                </td>

                <td id="Restaurant_Du_Vieux_Port" class="region" align="center">
                    <img src="Restaurant Du Vieux Port.jpg" alt="Restaurant Du Vieux Port"><br>
                    <a href="https://restaurantguru.com/Restaurant-Du-Vieux-Port-Bizerte" class="btn">Restaurant Du Vieux Port</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Restaurant Du Vieux Port')">🤍</button>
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
    // ✅ Gérer les ancres depuis les favoris
    window.addEventListener("load", function () {
        const hash = window.location.hash;
        if (hash) {
            // Décoder l'URL et remplacer les espaces par des underscores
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

    // ✅ Envoyer la page actuelle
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
            input2.value = "restaurants4.php";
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