<?php
// sairAdmin.php - tira o login do admin e volta para a tela de login
session_start();
unset($_SESSION['admin_id']);
unset($_SESSION['admin_nome']);
header('Location: ../admin_login.html');
