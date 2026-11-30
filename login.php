<?php
session_start();

if (isset($_GET['sair'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    require 'conexao.php';

    $dados = json_decode(file_get_contents('php://input'), true);
    $email = $dados['email'] ?? '';
    $senha = $dados['senha'] ?? '';

    $sql = $pdo->prepare('SELECT id, nome FROM usuarios WHERE email = ? AND senha = ?');
    $sql->execute([$email, $senha]);
    $usuario = $sql->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $_SESSION['id_usuario'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        echo json_encode(['sucesso' => true]);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Email ou senha incorretos.']);
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        input { display: block; margin-bottom: 10px; padding: 5px; }
        #mensagem { color: red; }
    </style>
</head>
<body>
    <h1>Login</h1>

    <label>Email:</label>
    <input type="email" id="email" value="maria@email.com">

    <label>Senha:</label>
    <input type="password" id="senha" value="123456">

    <button onclick="entrar()">Entrar</button>
    <p id="mensagem"></p>

    <script>
        function entrar() {
            var dados = {
                email: document.getElementById('email').value,
                senha: document.getElementById('senha').value
            };

            fetch('login.php', {
                method: 'POST',
                body: JSON.stringify(dados)
            })
            .then(function (resposta) { return resposta.json(); })
            .then(function (resposta) {
                if (resposta.sucesso) {
                    window.location.href = 'index.html';
                } else {
                    document.getElementById('mensagem').innerText = resposta.mensagem;
                }
            });
        }
    </script>
</body>
</html>
