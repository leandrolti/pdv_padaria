<?php
date_default_timezone_set('America/Fortaleza');

$host = 'localhost';
$db   = 'padaria_express';
$user = 'root';
$pass = 'ltitreinamento'; // Padrão XAMPP/Laragon é vazio

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
