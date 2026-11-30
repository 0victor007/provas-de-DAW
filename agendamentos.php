<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require 'conexao.php';

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Você precisa fazer login.']);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$metodo = $_SERVER['REQUEST_METHOD'];
$dados = json_decode(file_get_contents('php://input'), true);

function temConflito($pdo, $id_cama, $inicio, $fim, $id_ignorar) {
    $sql = $pdo->prepare('SELECT COUNT(*) FROM agendamentos
                          WHERE ID_cama = ? AND DT_inicio < ? AND DT_fim > ? AND ID <> ?');
    $sql->execute([$id_cama, $fim, $inicio, $id_ignorar]);
    return $sql->fetchColumn() > 0;
}

if ($metodo == 'GET') {
    if (isset($_GET['camas'])) {
        $sql = $pdo->query('SELECT id, descricao FROM camas ORDER BY descricao');
        echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    $sql = $pdo->query('SELECT a.ID, a.DT_inicio, a.DT_fim, a.ID_cama, a.ID_cliente,
                               c.descricao AS cama, u.nome AS cliente
                        FROM agendamentos a
                        JOIN camas c ON c.id = a.ID_cama
                        JOIN usuarios u ON u.id = a.ID_cliente
                        ORDER BY a.DT_inicio');
    echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($metodo == 'POST') {
    $id_cama = $dados['id_cama'];
    $inicio = str_replace('T', ' ', $dados['inicio']);
    $fim = str_replace('T', ' ', $dados['fim']);

    if ($inicio == '' || $fim == '') {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha as datas.']);
        exit;
    }
    if ($fim <= $inicio) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'O fim deve ser depois do início.']);
        exit;
    }
    if (temConflito($pdo, $id_cama, $inicio, $fim, 0)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Essa cama já está agendada nesse horário.']);
        exit;
    }

    $sql = $pdo->prepare('INSERT INTO agendamentos (DT_inicio, DT_fim, ID_cama, ID_cliente) VALUES (?, ?, ?, ?)');
    $sql->execute([$inicio, $fim, $id_cama, $id_usuario]);
    echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento cadastrado!']);
    exit;
}

if ($metodo == 'PUT') {
    $id = $dados['id'];
    $id_cama = $dados['id_cama'];
    $inicio = str_replace('T', ' ', $dados['inicio']);
    $fim = str_replace('T', ' ', $dados['fim']);

    if ($inicio == '' || $fim == '') {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha as datas.']);
        exit;
    }
    if ($fim <= $inicio) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'O fim deve ser depois do início.']);
        exit;
    }
    if (temConflito($pdo, $id_cama, $inicio, $fim, $id)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Essa cama já está agendada nesse horário.']);
        exit;
    }

    $sql = $pdo->prepare('UPDATE agendamentos SET DT_inicio = ?, DT_fim = ?, ID_cama = ?
                          WHERE ID = ? AND ID_cliente = ?');
    $sql->execute([$inicio, $fim, $id_cama, $id, $id_usuario]);

    if ($sql->rowCount() > 0) {
        echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento atualizado!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Nada foi alterado (ou o agendamento não é seu).']);
    }
    exit;
}

if ($metodo == 'DELETE') {
    $sql = $pdo->prepare('DELETE FROM agendamentos WHERE ID = ? AND ID_cliente = ?');
    $sql->execute([$dados['id'], $id_usuario]);

    if ($sql->rowCount() > 0) {
        echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento excluído!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Não foi possível excluir (o agendamento não é seu).']);
    }
    exit;
}
