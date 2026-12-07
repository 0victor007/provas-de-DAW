<?php
// agendamento.php - backend da página de agendamento (agendamento.html).
// Cuida de: listar quartos e camas livres, CRUD dos agendamentos e logout.
// Só funciona se o cliente tiver feito login em index.html.
// Recebe ?acao=nome_da_acao e responde sempre em JSON.

session_start();
header('Content-Type: application/json; charset=utf-8');

// ---------- Conexão com o banco (PDO) ----------
$host = 'localhost';
$banco = 'albergue';
$usuario_banco = 'root';
$senha_banco = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario_banco, $senha_banco);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao conectar no banco de dados.']);
    exit;
}

// ---------- Funções auxiliares ----------

// Envia a resposta em JSON e para o código
function responder($resposta) {
    echo json_encode($resposta);
    exit;
}

// Só deixa continuar se o cliente estiver logado
function precisaLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        http_response_code(401);
        responder(['sucesso' => false, 'logado' => false, 'mensagem' => 'Você precisa fazer login.']);
    }
}

// Retorna true se a cama já tem reserva que bate com o período.
// $ignorar_id serve na edição, para não comparar a reserva com ela mesma.
function temConflito($pdo, $cama_id, $checkin, $checkout, $ignorar_id) {
    $sql = $pdo->prepare('SELECT COUNT(*) FROM agendamentos
                          WHERE cama_id = ? AND data_checkin < ? AND data_checkout > ? AND id <> ?');
    $sql->execute([$cama_id, $checkout, $checkin, $ignorar_id]);
    return $sql->fetchColumn() > 0;
}

// Valida os dados de um agendamento. Retorna o texto do erro, ou '' se estiver tudo certo.
function validarAgendamento($pdo, $cama_id, $checkin, $checkout, $ignorar_id) {
    if ($cama_id == '' || $checkin == '' || $checkout == '') {
        return 'Preencha a cama e as datas.';
    }
    if ($checkout <= $checkin) {
        return 'O check-out deve ser depois do check-in.';
    }

    $sql = $pdo->prepare('SELECT status FROM camas WHERE id = ?');
    $sql->execute([$cama_id]);
    $status = $sql->fetchColumn();
    if ($status === false) {
        return 'Cama não encontrada.';
    }
    if ($status != 'livre') {
        return 'Essa cama não está disponível.';
    }

    if (temConflito($pdo, $cama_id, $checkin, $checkout, $ignorar_id)) {
        return 'Essa cama já está reservada nesse período.';
    }
    return '';
}

// ---------- Leitura da requisição ----------
$acao = $_GET['acao'] ?? '';
$dados = json_decode(file_get_contents('php://input'), true);
if ($dados === null) {
    $dados = [];
}

// Todas as ações deste arquivo exigem cliente logado
precisaLogin();

// ---------- Ações ----------
try {
    switch ($acao) {

        // Devolve o nome do cliente logado (para o "Olá, ...")
        case 'sessao':
            responder(['sucesso' => true, 'nome' => $_SESSION['usuario_nome']]);
            break;

        case 'logout':
            // Só tira o login do cliente (não mexe na sessão do admin)
            unset($_SESSION['usuario_id']);
            unset($_SESSION['usuario_nome']);
            responder(['sucesso' => true]);
            break;

        case 'listar_quartos':
            $sql = $pdo->query('SELECT id, numero, descricao FROM quartos ORDER BY numero');
            responder(['sucesso' => true, 'dados' => $sql->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'listar_camas_quarto':
            $quarto_id = $dados['quarto_id'] ?? '';
            $sql = $pdo->prepare("SELECT id, codigo_cama FROM camas
                                  WHERE quarto_id = ? AND status = 'livre'
                                  ORDER BY codigo_cama");
            $sql->execute([$quarto_id]);
            responder(['sucesso' => true, 'dados' => $sql->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'listar_agendamentos':
            $sql = $pdo->prepare('SELECT a.id, a.cama_id, c.quarto_id, q.numero AS quarto_numero,
                                         c.codigo_cama, a.data_checkin, a.data_checkout
                                  FROM agendamentos a
                                  JOIN camas c ON c.id = a.cama_id
                                  JOIN quartos q ON q.id = c.quarto_id
                                  WHERE a.usuario_id = ?
                                  ORDER BY a.data_checkin');
            $sql->execute([$_SESSION['usuario_id']]);
            responder(['sucesso' => true, 'dados' => $sql->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'cadastrar_agendamento':
            $cama_id = $dados['cama_id'] ?? '';
            $checkin = $dados['data_checkin'] ?? '';
            $checkout = $dados['data_checkout'] ?? '';

            $erro = validarAgendamento($pdo, $cama_id, $checkin, $checkout, 0);
            if ($erro != '') {
                responder(['sucesso' => false, 'mensagem' => $erro]);
            }

            $sql = $pdo->prepare('INSERT INTO agendamentos (usuario_id, cama_id, data_checkin, data_checkout)
                                  VALUES (?, ?, ?, ?)');
            $sql->execute([$_SESSION['usuario_id'], $cama_id, $checkin, $checkout]);
            responder(['sucesso' => true, 'mensagem' => 'Agendamento cadastrado!']);
            break;

        case 'editar_agendamento':
            $id = $dados['id'] ?? '';
            $cama_id = $dados['cama_id'] ?? '';
            $checkin = $dados['data_checkin'] ?? '';
            $checkout = $dados['data_checkout'] ?? '';

            // Confere se o agendamento existe e é do cliente logado
            $sql = $pdo->prepare('SELECT COUNT(*) FROM agendamentos WHERE id = ? AND usuario_id = ?');
            $sql->execute([$id, $_SESSION['usuario_id']]);
            if ($sql->fetchColumn() == 0) {
                responder(['sucesso' => false, 'mensagem' => 'Agendamento não encontrado.']);
            }

            $erro = validarAgendamento($pdo, $cama_id, $checkin, $checkout, $id);
            if ($erro != '') {
                responder(['sucesso' => false, 'mensagem' => $erro]);
            }

            $sql = $pdo->prepare('UPDATE agendamentos SET cama_id = ?, data_checkin = ?, data_checkout = ?
                                  WHERE id = ? AND usuario_id = ?');
            $sql->execute([$cama_id, $checkin, $checkout, $id, $_SESSION['usuario_id']]);
            responder(['sucesso' => true, 'mensagem' => 'Agendamento atualizado!']);
            break;

        case 'excluir_agendamento':
            $id = $dados['id'] ?? '';
            $sql = $pdo->prepare('DELETE FROM agendamentos WHERE id = ? AND usuario_id = ?');
            $sql->execute([$id, $_SESSION['usuario_id']]);
            if ($sql->rowCount() > 0) {
                responder(['sucesso' => true, 'mensagem' => 'Agendamento cancelado!']);
            }
            responder(['sucesso' => false, 'mensagem' => 'Agendamento não encontrado.']);
            break;

        default:
            responder(['sucesso' => false, 'mensagem' => 'Ação inválida.']);
    }
} catch (PDOException $e) {
    responder(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}
