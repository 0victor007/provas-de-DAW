<?php
require 'verificaAdmin.php';
require 'conexao.php';

$id = $_GET['id'] ?? '';

$sql = $pdo->prepare('SELECT id, quarto_id, codigo_cama, status FROM camas WHERE id = ?');
$sql->execute([$id]);
$cama = $sql->fetch(PDO::FETCH_ASSOC);

if (!$cama) {
    header('Location: listarCamas.php?msg=' . urlencode('Cama não encontrada.'));
    exit;
}

// Quartos para o select
$sql = $pdo->query('SELECT id, numero FROM quartos ORDER BY numero');
$quartos = $sql->fetchAll(PDO::FETCH_ASSOC);
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Editar cama</title>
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
    <h2>Editar cama</h2>
    <form method="post" action="alterarCamaFinal.php" class="caixa">
        <input type="hidden" name="id" value="<?php echo $cama['id']; ?>">

        <label>Quarto:</label>
        <select name="quarto_id">
            <?php foreach ($quartos as $quarto) { ?>
                <option value="<?php echo $quarto['id']; ?>" <?php if ($quarto['id'] == $cama['quarto_id']) { echo 'selected'; } ?>>
                    Quarto <?php echo htmlspecialchars($quarto['numero']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Código da cama:</label>
        <input type="text" name="codigo_cama" value="<?php echo htmlspecialchars($cama['codigo_cama']); ?>">

        <label>Status:</label>
        <select name="status">
            <option value="livre" <?php if ($cama['status'] == 'livre') { echo 'selected'; } ?>>Livre</option>
            <option value="ocupada" <?php if ($cama['status'] == 'ocupada') { echo 'selected'; } ?>>Ocupada</option>
        </select>

        <br>
        <button type="submit">Salvar alterações</button>
        <a href="listarCamas.php">Cancelar</a>
    </form>
</body>
</html>
