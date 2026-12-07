<?php
// conexao.php - conexão com o banco, usada por todos os arquivos desta pasta
try {
    $pdo = new PDO('mysql:host=localhost;dbname=albergue;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erro ao conectar no banco de dados.');
}
