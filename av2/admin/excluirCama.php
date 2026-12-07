<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_POST['id'] ?? '';

// Não deixa excluir cama que já tem agendamentos
$sql = $pdo->prepare('SELECT COUNT(*) FROM agendamentos WHERE cama_id = ?');
$sql->execute([$id]);
if ($sql->fetchColumn() > 0) {
    header('Location: listarCamas.php?msg=' . urlencode('Essa cama tem agendamentos e não pode ser excluída.'));
    exit;
}

$sql = $pdo->prepare('DELETE FROM camas WHERE id = ?');
$sql->execute([$id]);

header('Location: listarCamas.php?msg=' . urlencode('Cama excluída!'));
