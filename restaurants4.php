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
                    <img src="Best Voice.jpg" alt="Best Voice "><br>
                    <a href="https://menuweb.menu/restaurants/bizerte/best-voice" class="btn">Best Voice</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Best Voice')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="Restaurant Auberge Le Pirate.jpg" alt=" Auberge Le Pirate "><br>
                    <a href="https://www.tripadvisor.fr/Restaurant_Review-g480249-d12113762-Reviews-Restaurant_Auberge_Le_Pirate-Bizerte_Bizerte_Governorate.html" class="btn">Auberge Le Pirate </a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Auberge Le Pirate')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="le bedouin.jpg" alt="Le Boudouin"><br>
                    <a href="https://www.google.com/search/Le+Bedouin+Bizerte" class="btn">Le Boudouin</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Le Boudouin')">🤍</button>
                </td>
                
            </tr>
        </table>
 
        <h3>meilleurs restaurants en tunisie </h3>
        <table class="restaurant">
            <tr>
 
                <td class="region" align="center">
                    <img src="Nova Italia.jpg" alt="Nova Italia "><br>
                    <a href="https://restaurantguru.com/Nova-Italia-Bizerte" class="btn">Nova Italia </a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Nova Italia')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="Marine Club Restaurant.jpg" alt="Marine Club Restaurant"><br>
                    <a href="https://restaurantguru.com/Marine-Club-Restaurant-Bizerte" class="btn">Marine Club Restaurant</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Marine Club Restaurant')">🤍</button>
                </td>
                
                <td class="region" align="center">
                    <img src="Lablebi JABERI(Retila).jpg" alt="Lablebi JABERI"><br>
                    <a href="https://restaurantguru.com/Lablebi-Jaberi-Retila-Bizerte" class="btn">Lablebi JABERI</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Lablebi JABERI')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="Piccolino.jpg" alt="Piccolino "><br>
                    <a href="https://restaurantguru.com/Piccolino-Tunisia" class="btn">Piccolino</a><br><br>
                    <button class="fav-btn" onclick="toggleFav(this, 'Piccolino')">🤍</button>
                </td>
 
                <td class="region" align="center">
                    <img src="Restaurant Du Vieux Port.jpg" alt="Restaurant Du Vieux Port "><br>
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