<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_POST['id'] ?? '';
$numero = trim($_POST['numero'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');

if ($id == '' || $numero == '') {
    header('Location: alterarQuarto.php?id=' . urlencode($id) . '&msg=' . urlencode('Informe o número do quarto.'));
    exit;
}

$sql = $pdo->prepare('UPDATE quartos SET numero = ?, descricao = ? WHERE id = ?');
$sql->execute([$numero, $descricao, $id]);

header('Location: listarQuartos.php?msg=' . urlencode('Quarto atualizado!'));
