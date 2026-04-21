<?php
include("auth.php");
include("conexion.php");

$msg = "";

if($_POST){
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $servicio = $_POST['servicio'];
    $fecha = $_POST['fecha'];
    $comentario = $_POST['comentario'];

    if($nombre != "" && $telefono != ""){
        $conexion->query("INSERT INTO citas(nombre,telefono,servicio,fecha,comentario)
        VALUES('$nombre','$telefono','$servicio','$fecha','$comentario')");

        header("Location: /parcial-2-progra/mis_citas.php");
        exit();
    } else {
        $msg = "Error en datos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Agregar cita</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

<img src="logo.jpeg" class="logo">

<h2>Registrar cita</h2>

<form method="POST">
<input type="text" name="nombre" placeholder="Nombre" required>
<input type="text" name="telefono" placeholder="Teléfono" required>

<select name="servicio">
<option>Consulta</option>
<option>Vacuna</option>
<option>Examen</option>
</select>

<input type="date" name="fecha" required>
<textarea name="comentario"></textarea>

<button>Guardar</button>
</form>

<p><?php echo $msg; ?></p>

<a href="/parcial-2-progra/index.php">⬅ Volver</a>

</div>
</body>
</html>
