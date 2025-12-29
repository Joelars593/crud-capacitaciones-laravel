<?php
require "conexion.php";

$nombre = $_POST["nombre"];
$tema = $_POST["tema"];
$fecha = $_POST["fecha"];
$instructor = $_POST["instructor"];
$duracion = $_POST["duracion"];
$lugar = $_POST["lugar"];
$hombres = $_POST["hombres"];
$mujeres = $_POST["mujeres"];
$observaciones = $_POST["observaciones"];

$sql = "INSERT INTO capacitaciones 
(nombre, tema, fecha, instructor, duracion, lugar, hombres, mujeres, observaciones)
VALUES 
('$nombre','$tema','$fecha','$instructor','$duracion','$lugar',$hombres,$mujeres,'$observaciones')";

if ($conexion->query($sql)) {
    echo "Capacitación registrada correctamente";
} else {
    echo "Error: " . $conexion->error;
}
?>
