<?php
// Connexion à la base MySQL (service "db" du docker-compose)
$mysqli = new mysqli('db', 'tp5user', 'tp5pass', 'tp5db');

if ($mysqli->connect_errno) {
    die("Erreur de connexion MySSQL : " . $mysqli->connect_error);
}
