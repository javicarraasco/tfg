<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Obtener el ID del último pedido realizado
$resultado_pedido = mysqli_query($conexion, "SELECT pedidos.id AS pedido_id, pedidos.total, pedidos.fecha, usuarios.nombre, usuarios.apellidos, usuarios.email 
                                             FROM pedidos 
                                             INNER JOIN usuarios ON pedidos.usuario_id = usuarios.id 
                                             ORDER BY pedidos.fecha DESC 
                                             LIMIT 1");

$pedido = mysqli_fetch_assoc($resultado_pedido);

if ($pedido) {
    $pedido_id = $pedido['pedido_id'];

    // Obtener detalles del pedido
    $resultado_detalles = mysqli_query($conexion, "SELECT videojuegos.titulo, detalles_pedido.cantidad, detalles_pedido.precio 
                                                   FROM detalles_pedido 
                                                   INNER JOIN videojuegos ON detalles_pedido.juego_id = videojuegos.id 
                                                   WHERE detalles_pedido.pedido_id = $pedido_id");
} else {
    echo "No se encontró ningún pedido.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pedido</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <div class="logo-container">
        <a href="index.php"><img src="img/logo.png" alt="Logo" class="logo-icon"></a>
    </div>

    <div class="container">
        <h1 style="color:white;">Pedido Confirmado</h1><br><br>
        <p>Gracias por su compra. Aquí están los detalles de su pedido:</p>
        <table class="product-table">
            <thead>
                <tr>
                    <th>ID del Pedido</th>
                    <th>Nombre y apellidos</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $pedido['pedido_id']; ?></td>
                    <td><?php echo $pedido['nombre'] . " " . $pedido['apellidos']; ?></td>
                    <td><?php echo $pedido['email']; ?></td>
                    <td><?php echo $pedido['total']. " €"; ?></td>
                    <td><?php echo $pedido['fecha']; ?></td>
                </tr>
            </tbody>
        </table>

        <h2>Detalles del Pedido</h2>
        <table class="product-table">
            <thead>
                <tr>
                    <th>Nombre del Juego</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Precio Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($detalle = mysqli_fetch_assoc($resultado_detalles)): ?>
                <tr>
                    <td><?php echo $detalle['titulo']; ?></td>
                    <td><?php echo $detalle['cantidad']; ?></td>
                    <td><?php echo $detalle['precio'] / $detalle['cantidad'] . " €"; ?></td>
                    <td><?php echo $detalle['precio'] . " €"; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <br><a href="index.php" class="btn btn-inicio">Volver al Inicio</a>
    </div>
</body>
</html>

<?php
mysqli_close($conexion);
?>
