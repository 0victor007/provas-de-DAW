<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_POST['id'] ?? '';

// Não deixa excluir quarto que ainda tem camas
$sql = $pdo->prepare('SELECT COUNT(*) FROM camas WHERE quarto_id = ?');
$sql->execute([$id]);
if ($sql->fetchColumn() > 0) {
    header('Location: listarQuartos.php?msg=' . urlencode('Exclua primeiro as camas desse quarto.'));
    exit;
}

$sql = $pdo->prepare('DELETE FROM quartos WHERE id = ?');
$sql->execute([$id]);

header('Location: listarQuartos.php?msg=' . urlencode('Quarto excluído!'));
