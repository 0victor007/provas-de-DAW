<?php
require 'verificaAdmin.php';
require 'conexao.php';

$sql = $pdo->query('SELECT id, numero, descricao FROM quartos ORDER BY numero');
$quartos = $sql->fetchAll(PDO::FETCH_ASSOC);
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Quartos</title>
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

<?php if ($msg != '') { ?>
    <p class="msg"><?php echo htmlspecialchars($msg); ?></p>
<?php } ?>
    <h2>Quartos</h2>
    <a href="pedeQuarto.html">Cadastrar novo quarto</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Descrição</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($quartos as $quarto) { ?>
        <tr>
            <td><?php echo $quarto['id']; ?></td>
            <td><?php echo htmlspecialchars($quarto['numero']); ?></td>
            <td><?php echo htmlspecialchars($quarto['descricao'] ?? ''); ?></td>
            <td>
                <a href="listarQuarto.php?id=<?php echo $quarto['id']; ?>">Ver</a>
                <a href="alterarQuarto.php?id=<?php echo $quarto['id']; ?>">Editar</a>
                <form method="post" action="excluirQuarto.php" class="linha" onsubmit="return confirm('Deseja excluir este quarto?');">
                    <input type="hidden" name="id" value="<?php echo $quarto['id']; ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
