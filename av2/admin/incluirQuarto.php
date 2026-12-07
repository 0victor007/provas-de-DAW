<?php
require 'verificaAdmin.php';
require 'conexao.php';

$numero = trim($_POST['numero'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');

if ($numero == '') {
    header('Location: listarQuartos.php?msg=' . urlencode('Informe o número do quarto.'));
    exit;
}

$sql = $pdo->prepare('INSERT INTO quartos (numero, descricao) VALUES (?, ?)');
$sql->execute([$numero, $descricao]);

header('Location: listarQuartos.php?msg=' . urlencode('Quarto cadastrado!'));
