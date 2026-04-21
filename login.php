<?php
session_start();
include("conexion.php");

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    $res = $conexion->query("SELECT * FROM usuarios WHERE usuario='$user' AND password='$pass'");

    if($res && $res->num_rows > 0){
        $_SESSION['usuario'] = $user;
        header("Location: /parcial-2-progra/index.php");
        exit();
    } else {
        $error = "Datos incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

<img src="logo.jpeg" class="logo">

<h2>🔐 Iniciar sesión</h2>

<form method="POST">
<input type="text" name="usuario" placeholder="Usuario" required>
<input type="password" name="password" placeholder="Contraseña" required>
<button>Ingresar</button>
</form>

<p><?php echo $error; ?></p>

</div>
</body>
</html>
