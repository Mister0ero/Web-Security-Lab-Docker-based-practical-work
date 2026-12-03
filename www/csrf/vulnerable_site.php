<?php
session_start();
require __DIR__ . '/db.php';

// Pour simplifier le TP : on simule un utilisateur déjà connecté
if (!isset($_SESSION['username'])) { $_SESSION['username'] = 'testuser'; }
$username = $_SESSION['username'];
$message = '';

// VULNERABILITE : mot de passe déclenché par GET, sans token CSRF.
if (isset($_GET['new_password']) && $_GET['new_password'] !== '') {
    $new_password = $_GET['new_password'];
    $stmt = $mysqli->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $new_password, $username);
    $stmt->execute();
    $stmt->close();
    $message = "Mot de passe mis à jour.";
}
$res = $mysqli->query("SELECT password FROM users WHERE username = '" . $mysqli->real_escape_string($username) . "'");
$row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Vulnerable CSRF site</title></head><body>
    <h2>Site vulnérable – <?= htmlspecialchars($username) ?></h2>
    <p>Mot de passe actuel : <?= htmlspecialchars($row['password']) ?></p>
    <?php if ($message): ?><p><?= $message ?></p><?php endif; ?>
    <form method="GET">
        <input type="text" name="new_password" placeholder="Nouveau mot de passe">
        <input type="submit" value="Changer">
    </form>
</body></html>
