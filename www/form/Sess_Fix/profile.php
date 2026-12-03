<?php
session_start();
if (!isset($_SESSION["authenticated"])) {
    die("Accès refusé. <a href='login.php'>Se connecter</a>");
}
echo "Bienvenue sur votre profil, admin !";
?>
