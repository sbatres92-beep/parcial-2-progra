<?php
include("auth.php");
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Inicio</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

<img src="logo.jpeg" class="logo">

<h2>📊 Sistema de Citas - Farmacia</h2>

<p>
<a href="/parcial-2-progra/agregar.php">➕ Agregar cita</a> |
<a href="/parcial-2-progra/mis_citas.php">📋 Ver citas</a> |
<a href="/parcial-2-progra/logout.php">🚪 Cerrar sesión</a>
</p>

<h3>📋 Últimas citas</h3>

<table>
<tr>
<th>Nombre</th>
<th>Teléfono</th>
<th>Servicio</th>
<th>Fecha</th>
</tr>

<?php
$res = $conexion->query("SELECT * FROM citas ORDER BY fecha DESC");

while($row = $res->fetch_assoc()){
    echo "<tr>
    <td><a href='/parcial-2-progra/expediente.php?id={$row['id']}'>{$row['nombre']}</a></td>
    <td>{$row['telefono']}</td>
    <td>{$row['servicio']}</td>
    <td>{$row['fecha']}</td>
    </tr>";
}
?>

</table>

</div>
</body>
</html>
