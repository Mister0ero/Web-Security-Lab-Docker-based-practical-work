<?php
session_set_cookie_params(['lifetime'=>0,'path'=>/','httponly'=>true,'samesite'=>'Lax']);
session_start();
require __DIR__ . '/db.php';
if (!isset($_SESSION['username'])) { $_SESSION['username'] = 'testuser'; }
$username = $_SESSION['username'];
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
$csrf_token = $_SESSION['csrf_token'];
$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'])) {
    if (!isset($_POST['csrf_token']) || !hash_equals($csrf_token, $_POST['csrf_token'])) { http_response_code(403); $error = 'Requête rejetée : jeton CSRF invalide.'; } else { $new_password = $_POST['new_password'];
    $stmt = $mysqli->prepare("UPDATE users SET password = ? WHERE username = ?"); $stmt->bind_param("ss", $new_password, $username); $stmt->execute(); $stmt->close(); $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); $csrf_token = $_SESSION['csrf_token']; $message = 'Mot de passe mis à jour.'; }
}
$res = $mysqli->query("SELECT password FROM users WHERE username = '" . $mysqli->real_escape_string($username) . "'"); $row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Secure CSRF</title></head><body>
    <h2>CSRF - version sécurisée</h2>
    <p>Mot de passe actuel : <?= htmlspecialchars($row['password']) ?></p>
    <div style="color:red;"><?= $error ?></div>
    <div style="color:green;"><?= $message ?></div>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <input type="text" name="new_password">
        <input type="submit" value="Changer">
    </form>
</body></html>
