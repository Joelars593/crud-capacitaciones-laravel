<?php
require "conexion.php";
$resultado = $conexion->query("SELECT * FROM capacitaciones ORDER BY creado_en DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Capacitaciones Registradas</title>
<link rel="stylesheet" href="style.css">
<style>
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ccc;padding:8px;text-align:center}
th{background:#2e8bff;color:white}
</style>
</head>
<body>

<div class="container">
<h2>Capacitaciones Registradas</h2>

<table>
<tr>
<th>Nombre</th>
<th>Tema</th>
<th>Fecha</th>
<th>Instructor</th>
<th>Hombres</th>
<th>Mujeres</th>
<th>Total</th>
</tr>

<?php while($fila = $resultado->fetch_assoc()): ?>
<tr>
<td><?= $fila["nombre"] ?></td>
<td><?= $fila["tema"] ?></td>
<td><?= $fila["fecha"] ?></td>
<td><?= $fila["instructor"] ?></td>
<td><?= $fila["hombres"] ?></td>
<td><?= $fila["mujeres"] ?></td>
<td><?= $fila["hombres"] + $fila["mujeres"] ?></td>
</tr>
<?php endwhile; ?>

</table>

<a href="index.html">
<button>Registrar nueva capacitación</button>
</a>

</div>
</body>
</html>
