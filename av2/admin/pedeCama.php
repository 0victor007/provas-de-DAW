<?php
require 'verificaAdmin.php';
require 'conexao.php';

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
    <title>Albergue - Cadastrar cama</title>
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
    <h2>Cadastrar cama</h2>
    <form method="post" action="incluirCama.php" class="caixa">
        <label>Quarto:</label>
        <select name="quarto_id">
            <option value="">Escolha um quarto</option>
            <?php foreach ($quartos as $quarto) { ?>
                <option value="<?php echo $quarto['id']; ?>">Quarto <?php echo htmlspecialchars($quarto['numero']); ?></option>
            <?php } ?>
        </select>

        <label>Código da cama:</label>
        <input type="text" name="codigo_cama">

        <label>Status:</label>
        <select name="status">
            <option value="livre">Livre</option>
            <option value="ocupada">Ocupada</option>
        </select>

        <br>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
