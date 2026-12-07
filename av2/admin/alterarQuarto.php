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
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Editar quarto</title>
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
    <h2>Editar quarto</h2>
    <form method="post" action="alterarQuartoFinal.php" class="caixa">
        <input type="hidden" name="id" value="<?php echo $quarto['id']; ?>">

        <label>Número:</label>
        <input type="text" name="numero" value="<?php echo htmlspecialchars($quarto['numero']); ?>">

        <label>Descrição:</label>
        <input type="text" name="descricao" size="40" value="<?php echo htmlspecialchars($quarto['descricao'] ?? ''); ?>">

        <br>
        <button type="submit">Salvar alterações</button>
        <a href="listarQuartos.php">Cancelar</a>
    </form>
</body>
</html>
