<?php
require 'verificaAdmin.php';
require 'conexao.php';

$sql = $pdo->query('SELECT c.id, c.codigo_cama, c.status, q.numero AS quarto_numero
                    FROM camas c
                    JOIN quartos q ON q.id = c.quarto_id
                    ORDER BY q.numero, c.codigo_cama');
$camas = $sql->fetchAll(PDO::FETCH_ASSOC);
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Camas</title>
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
    <h2>Camas</h2>
    <a href="pedeCama.php">Cadastrar nova cama</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Quarto</th>
            <th>Código</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($camas as $cama) { ?>
        <tr>
            <td><?php echo $cama['id']; ?></td>
            <td>Quarto <?php echo htmlspecialchars($cama['quarto_numero']); ?></td>
            <td><?php echo htmlspecialchars($cama['codigo_cama']); ?></td>
            <td><?php echo htmlspecialchars($cama['status']); ?></td>
            <td>
                <a href="listarCama.php?id=<?php echo $cama['id']; ?>">Ver</a>
                <a href="alterarCama.php?id=<?php echo $cama['id']; ?>">Editar</a>
                <form method="post" action="excluirCama.php" class="linha" onsubmit="return confirm('Deseja excluir esta cama?');">
                    <input type="hidden" name="id" value="<?php echo $cama['id']; ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
