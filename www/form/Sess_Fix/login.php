<?php
// Vérifier si un PHPSESSID est fourni dans l'URL avant de démarrer la session
if (isset($_GET['PHPSESSID'])) {
    session_id($_GET['PHPSESSID']); // Fixation de l'ID de session
}

session_start(); // Démarrer la session après avoir fixé l'ID

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["username"] === "admin" && $_POST["password"] === "password") {
        $_SESSION["authenticated"] = true;
        echo "Connexion réussie. <a href='profile.php'>Aller au profil</a>";
    } else {
        echo "Échec de connexion.";
    }
}
?>

<form method="post">
    <label>Nom d'utilisateur :</label>
    <input type="text" name="username" value="admin"><br>
    <label>Mot de passe :</label>
    <input type="password" name="password"><br>
    <input type="submit" value="Se connecter">
</form>
