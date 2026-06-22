<?php
include("conexion.php");

$productos = mysqli_query($conexion, "SELECT * FROM productos");

$mensaje = "";
$error = "";

if (isset($_GET['mensaje'])) {
    $mensaje = $_GET['mensaje'];
}

if (isset($_GET['error'])) {
    $error = $_GET['error'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Venta Simple</title>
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

        label {
            color: #0d47a1;
            font-weight: bold;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #90caf9;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border: none;
            border-radius: 12px;
            font-weight: bold;
            padding: 10px 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .btn-success {
            border-radius: 12px;
            font-weight: bold;
            padding: 10px 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .table-dark {
            background: linear-gradient(90deg, #1d4ed8, #7c3aed) !important;
            color: white !important;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        .alert-info {
            background: #e3f2fd;
            border-left: 6px solid #0d6efd;
            color: #0d47a1;
            border-radius: 12px;
        }

        .bloque {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-radius: 15px;
            padding: 18px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
<div class="container mt-4">

    <div class="banner text-center p-4 mb-4">
        <h1 class="mb-2" style="color:#0d47a1;">🛒 Sistema de Venta Simple</h1>
        <h4 class="mb-0" style="color:#7b1fa2;">Proyecto 2 - Transacciones en Procesos de Negocio</h4>
    </div>

    <div class="card shadow p-4">

        <h2 class="text-primary mb-4">REGISTRO DE VENTA</h2>

        <div class="alert alert-info">
            <strong>Arquitectura de Servicios y Transacciones:</strong><br>
            Cuando el usuario presiona Registrar Venta, el sistema ejecuta varias operaciones:
            guarda la venta, guarda el detalle y descuenta el stock del producto.
            Si alguna operación falla, se cancela todo para proteger la información.
        </div>

        <?php if ($mensaje != "") { ?>
            <div class="alert alert-success text-center">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="alert alert-danger text-center">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST" action="registrar_venta.php" class="mb-4">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">📦 Producto:</label>
                    <select name="id_producto" class="form-control" required>
                        <option value="">Seleccione un producto</option>

                        <?php while ($producto = mysqli_fetch_assoc($productos)) { ?>
                            <option value="<?php echo $producto['id_producto']; ?>">
                                <?php echo $producto['nombre_producto']; ?> -
                                Stock: <?php echo $producto['stock']; ?> -
                                Precio: S/ <?php echo $producto['precio']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">🔢 Cantidad:</label>
                    <input type="number" name="cantidad" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">💾 Registrar Venta</button>
            <a href="productos.php" class="btn btn-success ms-2">📦 Ver Productos y Stock</a>
        </form>

        <hr>

        <div class="bloque">
            <h3 class="mt-2 mb-3 text-success">📋 VENTAS REGISTRADAS</h3>

            <table class="table table-bordered table-striped mt-3">
                <tr class="table-dark text-center">
                    <th>ID VENTA</th>
                    <th>FECHA</th>
                    <th>PRODUCTO</th>
                    <th>CANTIDAD</th>
                    <th>PRECIO</th>
                    <th>TOTAL</th>
                </tr>

                <?php
                $ventas = mysqli_query($conexion, "
                    SELECT v.id_venta, v.fecha, p.nombre_producto, d.cantidad, d.precio, v.total
                    FROM ventas v
                    INNER JOIN detalle_venta d ON v.id_venta = d.id_venta
                    INNER JOIN productos p ON d.id_producto = p.id_producto
                    ORDER BY v.id_venta DESC
                ");

                if (!$ventas) {
                    echo "<tr><td colspan='6' class='text-center text-danger'>Error en consulta: " . mysqli_error($conexion) . "</td></tr>";
                } else {
                    if (mysqli_num_rows($ventas) == 0) {
                        echo "<tr><td colspan='6' class='text-center'>Todavía no hay ventas registradas</td></tr>";
                    }

                    while ($venta = mysqli_fetch_assoc($ventas)) {
                ?>
                        <tr class="text-center">
                            <td><?php echo $venta['id_venta']; ?></td>
                            <td><?php echo $venta['fecha']; ?></td>
                            <td><?php echo $venta['nombre_producto']; ?></td>
                            <td><?php echo $venta['cantidad']; ?></td>
                            <td>S/ <?php echo $venta['precio']; ?></td>
                            <td>S/ <?php echo $venta['total']; ?></td>
                        </tr>
                <?php
                    }
                }
                ?>
            </table>
        </div>

    </div>
</div>
</body>
</html>