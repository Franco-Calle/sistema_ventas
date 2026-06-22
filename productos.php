<?php
include("conexion.php");

$lista_productos = mysqli_query($conexion, "SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos y Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e90ff, #7b2ff7, #ff6ec4);
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .card {
            border-radius: 20px;
            border: 2px solid #dbeafe;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .banner {
            background: linear-gradient(90deg, #dff3ff, #f6dcff);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 18px;
        }

        .table-dark {
            background: linear-gradient(90deg, #1d4ed8, #7c3aed) !important;
            color: white !important;
        }
    </style>
</head>

<body>
<div class="container mt-4">

    <div class="banner text-center p-4 mb-4">
        <h1 style="color:#0d47a1;">📦 PRODUCTOS Y STOCK ACTUAL</h1>
        <h4 style="color:#7b1fa2;">VERIFICACIÓN DEL DESCUENTO DE STOCK</h4>
    </div>

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">LISTA DE PRODUCTOS</h2>

        <table class="table table-bordered table-striped mt-3">
            <tr class="table-dark text-center">
                <th>ID PRODUCTO</th>
                <th>PRODUCTO</th>
                <th>STOCK ACTUAL</th>
                <th>PRECIO</th>
            </tr>

            <?php while ($prod = mysqli_fetch_assoc($lista_productos)) { ?>
                <tr class="text-center">
                    <td><?php echo $prod['id_producto']; ?></td>
                    <td><?php echo $prod['nombre_producto']; ?></td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td>S/ <?php echo $prod['precio']; ?></td>
                </tr>
            <?php } ?>
        </table>

        <a href="index.php" class="btn btn-secondary">⬅ VOLVER AL REGISTRO DE VENTA</a>

    </div>
</div>
</body>
</html>