<?php
$conexion = mysqli_connect("localhost", "root", "", "bd_ventas");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>