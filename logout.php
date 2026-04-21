<?php
session_start();
session_destroy();
header("Location: /parcial-2-progra/login.php");
exit();
?>
