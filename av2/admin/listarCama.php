<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_GET['id'] ?? '';

$sql = $pdo->prepare('SELECT c.id, c.codigo_cama, c.status, q.numero AS quarto_numero, q.descricao
                      FROM camas c
                      JOIN quartos q ON q.id = c.quarto_id
                      WHERE c.id = ?');
$sql->execute([$id]);
$cama = $sql->fetch(PDO::FETCH_ASSOC);

if (!$cama) {
    header('Location: listarCamas.php?msg=' . urlencode('Cama não encontrada.'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Cama</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Albergue - Administração</h1>
    <nav>
        <a href="menuAdmin.php">Menu</a>
        <a href="listarQuartos.php">Quartos</a>
        <a href="listarCamas.php">Camas</a>
        <a href="sairAdmin.php">Sair</a>
    </nav>

    <h2>Cama <?php echo htmlspecialchars($cama['codigo_cama']); ?></h2>
    <p><strong>ID:</strong> <?php echo $cama['id']; ?></p>
    <p><strong>Quarto:</strong> <?php echo htmlspecialchars($cama['quarto_numero']); ?> - <?php echo htmlspecialchars($cama['descricao'] ?? ''); ?></p>
    <p><strong>Código:</strong> <?php echo htmlspecialchars($cama['codigo_cama']); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($cama['status']); ?></p>

    <a href="alterarCama.php?id=<?php echo $cama['id']; ?>">Editar</a>
    <a href="listarCamas.php">Voltar</a>
</body>
</html>
