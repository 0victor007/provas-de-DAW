<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_POST['id'] ?? '';
$quarto_id = $_POST['quarto_id'] ?? '';
$codigo = trim($_POST['codigo_cama'] ?? '');
$status = $_POST['status'] ?? 'livre';

if ($id == '' || $quarto_id == '' || $codigo == '') {
    header('Location: alterarCama.php?id=' . urlencode($id) . '&msg=' . urlencode('Escolha o quarto e informe o código da cama.'));
    exit;
}
if ($status != 'livre' && $status != 'ocupada') {
    header('Location: alterarCama.php?id=' . urlencode($id) . '&msg=' . urlencode('Status inválido.'));
    exit;
}

$sql = $pdo->prepare('UPDATE camas SET quarto_id = ?, codigo_cama = ?, status = ? WHERE id = ?');
$sql->execute([$quarto_id, $codigo, $status, $id]);

header('Location: listarCamas.php?msg=' . urlencode('Cama atualizada!'));
