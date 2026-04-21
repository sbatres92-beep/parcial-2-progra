<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /parcial-2-progra/login.php");
    exit();
}
?>
