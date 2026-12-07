<?php
require 'verificaAdmin.php';
require 'conexao.php';

$quarto_id = $_POST['quarto_id'] ?? '';
$codigo = trim($_POST['codigo_cama'] ?? '');
$status = $_POST['status'] ?? 'livre';

if ($quarto_id == '' || $codigo == '') {
    header('Location: pedeCama.php?msg=' . urlencode('Escolha o quarto e informe o código da cama.'));
    exit;
}
if ($status != 'livre' && $status != 'ocupada') {
    header('Location: pedeCama.php?msg=' . urlencode('Status inválido.'));
    exit;
}

// Confere se o quarto existe
$sql = $pdo->prepare('SELECT COUNT(*) FROM quartos WHERE id = ?');
$sql->execute([$quarto_id]);
if ($sql->fetchColumn() == 0) {
    header('Location: pedeCama.php?msg=' . urlencode('Quarto não encontrado.'));
    exit;
}

$sql = $pdo->prepare('INSERT INTO camas (quarto_id, codigo_cama, status) VALUES (?, ?, ?)');
$sql->execute([$quarto_id, $codigo, $status]);

header('Location: listarCamas.php?msg=' . urlencode('Cama cadastrada!'));
