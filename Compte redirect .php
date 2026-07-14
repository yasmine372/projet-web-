<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: compte.php");
    exit();
}
 
// Si pas connecté → aller à login avec redirection vers compte.php
header("Location: login.html?redirect=compte.php");
exit();
?>
 