<?php
include("conexion.php");

$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];

mysqli_begin_transaction($conexion);

try {
    $consulta = mysqli_query($conexion, "SELECT * FROM productos WHERE id_producto = $id_producto");
    $producto = mysqli_fetch_assoc($consulta);

    if ($producto['stock'] < $cantidad) {
        throw new Exception("Stock insuficiente");
    }

    $precio = $producto['precio'];
    $subtotal = $precio * $cantidad;
    $total = $subtotal;

    mysqli_query($conexion, "INSERT INTO ventas(total) VALUES($total)");
    $id_venta = mysqli_insert_id($conexion);

    mysqli_query($conexion, "INSERT INTO detalle_venta(id_venta, id_producto, cantidad, precio, subtotal)
                             VALUES($id_venta, $id_producto, $cantidad, $precio, $subtotal)");

    mysqli_query($conexion, "UPDATE productos 
                             SET stock = stock - $cantidad 
                             WHERE id_producto = $id_producto");

    mysqli_commit($conexion);

    header("Location: index.php?mensaje=Venta registrada correctamente");

} catch (Exception $e) {
    mysqli_rollback($conexion);

    header("Location: index.php?error=" . $e->getMessage());
}
?>