<?php
// cliente.php - backend da página inicial do cliente (index.html).
// Cuida de: cadastro e login do cliente.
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

// ---------- Leitura da requisição ----------
$acao = $_GET['acao'] ?? '';
$dados = json_decode(file_get_contents('php://input'), true);
if ($dados === null) {
    $dados = [];
}

// ---------- Ações ----------
try {
    switch ($acao) {

        // ===== CADASTRO E LOGIN =====

        case 'cadastrar_usuario':
            $nome = trim($dados['nome'] ?? '');
            $email = trim($dados['email'] ?? '');
            $senha = $dados['senha'] ?? '';
            if ($nome == '' || $email == '' || $senha == '') {
                responder(['sucesso' => false, 'mensagem' => 'Preencha nome, email e senha.']);
            }
            // Email não pode se repetir
            $sql = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ?');
            $sql->execute([$email]);
            if ($sql->fetchColumn() > 0) {
                responder(['sucesso' => false, 'mensagem' => 'Esse email já está cadastrado.']);
            }
            // A senha é guardada criptografada
            $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);
            $sql = $pdo->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
            $sql->execute([$nome, $email, $senha_criptografada]);
            responder(['sucesso' => true, 'mensagem' => 'Cadastro feito! Agora faça o login.']);
            break;

        case 'login':
            $email = trim($dados['email'] ?? '');
            $senha = $dados['senha'] ?? '';
            $sql = $pdo->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ?');
            $sql->execute([$email]);
            $cliente = $sql->fetch(PDO::FETCH_ASSOC);

            if ($cliente && password_verify($senha, $cliente['senha'])) {
                $_SESSION['usuario_id'] = $cliente['id'];
                $_SESSION['usuario_nome'] = $cliente['nome'];
                responder(['sucesso' => true, 'nome' => $cliente['nome']]);
            }
            responder(['sucesso' => false, 'mensagem' => 'Email ou senha incorretos.']);
            break;

        case 'sessao':
            if (isset($_SESSION['usuario_id'])) {
                responder(['sucesso' => true, 'logado' => true, 'nome' => $_SESSION['usuario_nome']]);
            }
            responder(['sucesso' => true, 'logado' => false]);
            break;

        default:
            responder(['sucesso' => false, 'mensagem' => 'Ação inválida.']);
    }
} catch (PDOException $e) {
    responder(['sucesso' => false, 'mensagem' => 'Erro no banco de dados.']);
}
