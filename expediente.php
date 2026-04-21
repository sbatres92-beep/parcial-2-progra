<?php
include("auth.php");
include("conexion.php");

$id = $_GET['id'];

$res = $conexion->query("SELECT * FROM citas WHERE id='$id'");
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Expediente</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

<img src="logo.jpeg" class="logo">

<h2>📄 Expediente</h2>

<p><strong>Nombre:</strong> <?php echo $row['nombre']; ?></p>
<p><strong>Teléfono:</strong> <?php echo $row['telefono']; ?></p>
<p><strong>Servicio:</strong> <?php echo $row['servicio']; ?></p>
<p><strong>Fecha:</strong> <?php echo $row['fecha']; ?></p>
<p><strong>Comentario:</strong> <?php echo $row['comentario']; ?></p>

<br>

<a href="/parcial-2-progra/mis_citas.php">⬅ Volver</a>

</div>

</body>
</html>
