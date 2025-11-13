<?php

$host = 'localhost';
$dbname = 'agenda_telefonica';
$username = 'root';
$password = '1702';
// Conexión a la base de datos usando PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión checar que la base de datos 'agenda_telefonica' exista.");
}
?>