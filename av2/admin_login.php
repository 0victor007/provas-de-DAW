<?php
// admin_login.php - login do administrador (admin_login.html).
// Recebe email e senha em JSON e responde em JSON.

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

// ---------- Lê os dados enviados pelo JavaScript ----------
$dados = json_decode(file_get_contents('php://input'), true);
$email = trim($dados['email'] ?? '');
$senha = $dados['senha'] ?? '';

// ---------- Procura o administrador no banco ----------
$sql = $pdo->prepare('SELECT id, nome, senha FROM administradores WHERE email = ?');
$sql->execute([$email]);
$admin = $sql->fetch(PDO::FETCH_ASSOC);

if ($admin && password_verify($senha, $admin['senha'])) {
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_nome'] = $admin['nome'];
    echo json_encode(['sucesso' => true]);
} else {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Email ou senha incorretos.']);
}
