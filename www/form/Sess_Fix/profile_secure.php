<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

if (!isset($_SESSION["authenticated"])) {
    die("Accès refusé. <a href='login_secure.php'>Se connecter</a>");
}
echo "Bienvenue sur votre profil, admin ! (session sécurisée, ID: " . htmlspecialchars(session_id()) . ")";
?>
