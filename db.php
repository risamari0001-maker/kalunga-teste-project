<?php
// Define o fuso horário padrão de Brasília para todo o sistema
date_default_timezone_set('America/Sao_Paulo');

$host = 'localhost';
$db   = 'kalunga';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}
?>