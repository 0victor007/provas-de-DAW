<?php
require 'verificaAdmin.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albergue - Menu</title>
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

    <h2>Menu do administrador</h2>
    <ul>
        <li><a href="listarQuartos.php">Quartos (listar, editar, excluir)</a></li>
        <li><a href="pedeQuarto.html">Cadastrar quarto</a></li>
        <li><a href="listarCamas.php">Camas (listar, editar, excluir)</a></li>
        <li><a href="pedeCama.php">Cadastrar cama</a></li>
    </ul>
</body>
</html>
