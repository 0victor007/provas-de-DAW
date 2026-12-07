<?php
// verificaAdmin.php - só deixa passar quem fez login em admin_login.html
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../admin_login.html');
    exit;
}
