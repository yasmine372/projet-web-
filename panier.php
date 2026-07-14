<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>naturetunisie</title>
    <link rel="stylesheet" href="panier.css">
</head>
<body>

<div class="notif-panier" id="notif">✓ Article ajouté au panier !</div>

<header>
    <h1>Let's discover Tunisia</h1>
    <nav>
        <ul>
            <li><a href="page1.php">Home</a></li>
            <?php if (isset($_SESSION["user_id"])): ?>
                <li><a href="compte.php">Mon Compte</a></li>
            <?php else: ?>
                <li><a href="inscription.php">Inscription</a></li>
            <?php endif; ?>
            <li><a href="histoire.html">History</a></li>
        </ul>
    </nav>
</header>

<main>

    <div class="categories-btn">
        <button class="btn-categorie" onclick="toggleCategorie('habits')">👘 Habits</button>
        <button class="btn-categorie" onclick="toggleCategorie('jeux')">🎮 Jeux traditionnels</button>
        <button class="btn-categorie" onclick="toggleCategorie('decoration')">🏺 Décoration</button>
    </div>

    <!-- ===== HABITS ===== -->
    <div id="habits" class="categorie-section" style="display:none;">
        <table class="table-nature">
            <tr>
                <td>
                    <strong>Chechiya</strong>
                    La Chechiya est un chapeau traditionnel tunisien...
                    <br><b>Prix :</b> 10 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Chechiya', 10)">Ajouter au panier</button>
                </td>
                <td><img src="chachia.jpg" alt="Chechiya" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Barnouss</strong>
                    Le Barnous est un vêtement traditionnel... Taille standard.
                    <br><b>Prix :</b> 30 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Barnouss', 30)">Ajouter au panier</button>
                </td>
                <td><img src="barnousss.jpg" alt="Barnouss" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Foulard</strong>
                    Accessoire traditionnel tunisien...
                    <br><b>Prix :</b> 7 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Foulard', 7)">Ajouter au panier</button>
                </td>
                <td><img src="foulard.jpg" alt="Foulard" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Sefseri</strong>
                    Voile élégant et léger pour un style classique et respectueux. Taille standard.
                    <br><b>Prix :</b> 15 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Sefseri', 15)">Ajouter au panier</button>
                </td>
                <td><img src="sefseri.jpg" alt="Sefseri" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Boucle d'oreille</strong>
                    Boucle élégante avec anabar pour un style raffiné.
                    <br><b>Prix :</b> 15 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Boucle d\'oreille', 15)">Ajouter au panier</button>
                </td>
                <td><img src="boucle.jpg" alt="Boucle d'oreille" class="place-img"></td>
            </tr>
        </table>
    </div>

    <!-- ===== JEUX ===== -->
    <div id="jeux" class="categorie-section" style="display:none;">
        <table class="table-nature">
            <tr>
                <td>
                    <strong>Chkoba</strong>
                    Jeu de cartes traditionnel tunisien...
                    <br><b>Prix :</b> 2 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Chkoba', 2)">Ajouter au panier</button>
                </td>
                <td><img src="chkoba.jpg" alt="Chkoba" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Action Vérité</strong>
                    Jeu tunisien...
                    <br><b>Prix :</b> 8 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Action Vérité', 8)">Ajouter au panier</button>
                </td>
                <td><img src="action verite.jpg" alt="Action Vérité" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Jeu Harissa</strong>
                    Nouveau jeu tunisien...
                    <br><b>Prix :</b> 15 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Jeu Harissa', 15)">Ajouter au panier</button>
                </td>
                <td><img src="harissa.jpg" alt="Jeu Harissa" class="place-img"></td>
            </tr>
        </table>
    </div>

    <!-- ===== DECORATION ===== -->
    <div id="decoration" class="categorie-section" style="display:none;">
        <table class="table-nature">
            <tr>
                <td>
                    <strong>Plateau en cuivre</strong>
                    Artisanat traditionnel tunisien...
                    <br><b>Prix :</b> 20 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Plateau en cuivre', 20)">Ajouter au panier</button>
                </td>
                <td><img src="plateau.jpg" alt="Plateau en cuivre" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Margoum</strong>
                    Tapis traditionnel tunisien...
                    <br><b>Prix :</b> 50 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Margoum', 50)">Ajouter au panier</button>
                </td>
                <td><img src="tapis.jpg" alt="Margoum" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Lampe tunisienne</strong>
                    Lampe pour décorer votre chambre avec une touche traditionnelle tunisienne...
                    <br><b>Prix :</b> 80 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Lampe tunisienne', 80)">Ajouter au panier</button>
                </td>
                <td><img src="lampe tra.jpg" alt="Lampe tunisienne" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Plat mural</strong>
                    Plat pour décorer le mur d'une manière traditionnelle...
                    <br><b>Prix :</b> 28 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Plat mural', 28)">Ajouter au panier</button>
                </td>
                <td><img src="murr.jpg" alt="Plat mural" class="place-img"></td>
            </tr>
            <tr>
                <td>
                    <strong>Mehress</strong>
                    Mehress traditionnel pour décorer un coin de ta cuisine...
                    <br><b>Prix :</b> 32 dt
                    <br><br>
                    <button class="btn-panier" onclick="ajouterAuPanier('Mehress', 32)">Ajouter au panier</button>
                </td>
                <td><img src="mehress.jpg" alt="Mehress" class="place-img"></td>
            </tr>
        </table>
    </div>

    <hr>

    <h2>Mon panier</h2>
    <div id="panier">
        <p id="panier-vide">Votre panier est vide.</p>
    </div>
    <h3 id="total">Total : 0 dt</h3>

    <hr>

    <h2>Validation de commande</h2>

    <form action="commande.php" method="post" id="form-commande">
        <label for="phone">Numéro de téléphone :</label>
        <input type="tel" name="telephone" id="phone" placeholder="ex: 12345678" required>

        <label for="address">Adresse :</label>
        <input type="text" name="adresse" id="address" placeholder="ex: 18 rue Ali Ibn Abi Talib, Tunis" required>

        <input type="hidden" name="produits" id="produitsCache">
        <input type="hidden" name="total" id="totalCache">

        <button type="button" class="btn-valider" onclick="validerCommande()">Valider la commande</button>
    </form>

</main>

<footer>
    <ul class="socialmedia">
        <li><img src="facebook.png" alt="Facebook" class="icon"> Let's discover Tunisia</li>
        <li><img src="twitter.png" alt="Twitter" class="icon"> Let's discover Tunisia</li>
        <li><img src="instagram.png" alt="Instagram" class="icon"> Let's discover Tunisia</li>
    </ul>
</footer>

<script>
    // ── Toggle catégories ──
    function toggleCategorie(id) {
        var sections = document.querySelectorAll('.categorie-section');
        var btns = document.querySelectorAll('.btn-categorie');
        var section = document.getElementById(id);
        var estOuverte = section.style.display === 'block';

        sections.forEach(function(s) { s.style.display = 'none'; });
        btns.forEach(function(b) { b.classList.remove('active'); });

        if (!estOuverte) {
            section.style.display = 'block';
            var btnClique = document.querySelector('[onclick="toggleCategorie(\'' + id + '\')"]');
            if (btnClique) btnClique.classList.add('active');
        }
    }

    // ── Panier ──
    var panier = [];

    function afficherNotif(nom) {
        var notif = document.getElementById('notif');
        notif.textContent = '✓ « ' + nom + ' » ajouté au panier !';
        notif.style.display = 'block';
        clearTimeout(notif._timer);
        notif._timer = setTimeout(function() { notif.style.display = 'none'; }, 2500);
    }

    function ajouterAuPanier(nom, prix) {
        panier.push({ nom: nom, prix: prix });
        afficherPanier();
        afficherNotif(nom);
    }

    function afficherPanier() {
        var conteneur = document.getElementById('panier');
        var total = 0;

        if (panier.length === 0) {
            conteneur.innerHTML = '<p id="panier-vide">Votre panier est vide.</p>';
            document.getElementById('total').innerText = 'Total : 0 dt';
            return;
        }

        var html = '';
        for (var i = 0; i < panier.length; i++) {
            html += '<div class="ligne-panier">';
            html += '<span>' + panier[i].nom + ' — <b>' + panier[i].prix + ' dt</b></span>';
            html += '<button onclick="supprimer(' + i + ')" title="Supprimer">✕</button>';
            html += '</div>';
            total += panier[i].prix;
        }

        conteneur.innerHTML = html;
        document.getElementById('total').innerText = 'Total : ' + total + ' dt';
    }

    function supprimer(index) {
        panier.splice(index, 1);
        afficherPanier();
    }

    // ── Validation commande ──
    function validerCommande() {
        var phone   = document.getElementById('phone').value.trim();
        var address = document.getElementById('address').value.trim();

        if (panier.length === 0) {
            alert('Votre panier est vide ! Ajoutez des articles avant de valider.');
            return;
        }

        if (!/^[0-9]{8}$/.test(phone)) {
            alert('Numéro invalide ! Il doit contenir exactement 8 chiffres.');
            return;
        }

        if (address.length < 5 || !/^[0-9a-zA-ZÀ-ÿ\s,'\-\.]+$/.test(address)) {
            alert('Adresse invalide ! Exemple : 18 rue Ali Ibn Abi Talib, Tunis');
            return;
        }

        var listeProduits = '';
        var total = 0;
        for (var i = 0; i < panier.length; i++) {
            listeProduits += panier[i].nom + ' (' + panier[i].prix + 'dt) | ';
            total += panier[i].prix;
        }

        document.getElementById('produitsCache').value = listeProduits;
        document.getElementById('totalCache').value = total;
        document.getElementById('form-commande').submit();
    }
</script>

</body>
</html>