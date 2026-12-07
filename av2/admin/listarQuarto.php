<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_GET['id'] ?? '';

$sql = $pdo->prepare('SELECT id, numero, descricao FROM quartos WHERE id = ?');
$sql->execute([$id]);
$quarto = $sql->fetch(PDO::FETCH_ASSOC);

if (!$quarto) {
    header('Location: listarQuartos.php?msg=' . urlencode('Quarto não encontrado.'));
    exit;
}

// Camas desse quarto
$sql = $pdo->prepare('SELECT id, codigo_cama, status FROM camas WHERE quarto_id = ? ORDER BY codigo_cama');
$sql->execute([$id]);
$camas = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Quarto</title>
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

    <h2>Quarto <?php echo htmlspecialchars($quarto['numero']); ?></h2>
    <p><strong>ID:</strong> <?php echo $quarto['id']; ?></p>
    <p><strong>Descrição:</strong> <?php echo htmlspecialchars($quarto['descricao'] ?? ''); ?></p>

    <h3>Camas deste quarto</h3>
    <table>
        <tr>
            <th>Código</th>
            <th>Status</th>
        </tr>
        <?php foreach ($camas as $cama) { ?>
        <tr>
            <td><?php echo htmlspecialchars($cama['codigo_cama']); ?></td>
            <td><?php echo htmlspecialchars($cama['status']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <p>
        <a href="alterarQuarto.php?id=<?php echo $quarto['id']; ?>">Editar</a>
        <a href="listarQuartos.php">Voltar</a>
    </p>
</body>
</html>
