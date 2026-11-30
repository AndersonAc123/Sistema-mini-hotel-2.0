<?php
// 1. Trava o PHP no horário oficial do Brasil
date_default_timezone_set('America/Sao_Paulo');

$host = 'localhost';
$dbname = 'hostel';
$usuario = 'root';
// Tenta sem senha (XAMPP e MariaDB local) e depois com a senha padrão do MAMP
$senhas = ['', 'root'];

$pdo = null;
foreach ($senhas as $senha) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha);
        break;
    } catch (PDOException $e) {
        $erro = $e;
    }
}
if (!$pdo) {
    die("Erro de Conexão: " . $erro->getMessage());
}
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 2. Trava o Banco de Dados (MySQL) no fuso horário do Brasil (UTC -3)
$pdo->exec("SET time_zone = '-03:00'");
?>