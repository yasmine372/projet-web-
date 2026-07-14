<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: panier.html");
    exit();
}
 
header("Location: login.html?redirect=panier.html");
exit();
?>
 