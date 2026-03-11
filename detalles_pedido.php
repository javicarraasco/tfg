<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Verificar si se recibió un ID de pedido válido
if(isset($_GET['id'])) {
    $pedido_id = intval($_GET['id']);
    
    // Obtener detalles del pedido
    $resultado = mysqli_query($conexion, "SELECT videojuegos.titulo, detalles_pedido.cantidad, detalles_pedido.precio 
                                            FROM detalles_pedido 
                                            INNER JOIN videojuegos ON detalles_pedido.juego_id = videojuegos.id 
                                            WHERE detalles_pedido.pedido_id = $pedido_id");
} else {
    // Redireccionar si no se proporcionó un ID de pedido válido
    header("Location: listar_pedidos.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles del Pedido</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <!-- Menú superior -->
    <div class="top-menu">
        <div class="menu-title">Panel de Control</div>
        <a href="forminiciarsesion.html" class="user-link"><img src="img/usuario.png"></a>
    </div>

    <!-- Menú lateral -->
    <div class="sidebar">
        <a href="indexadmin.php">Ver videojuegos</a>
        <a href="listar_usuarios.php">Ver Usuarios</a>
        <a href="insertar_videojuego.php">Añadir Videojuego</a>
        <a href="insertar_usuario.php">Añadir Usuario</a>
        <a href="listar_pedidos.php">Listar Pedidos</a>
        <!-- Agrega más enlaces según sea necesario -->
    </div>
    <div class="content">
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
                <?php while ($detalle = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo $detalle['titulo']; ?></td>
                    <td><?php echo $detalle['cantidad']; ?></td>
                    <td><?php echo $detalle['precio'] / $detalle['cantidad'] . " €"; ?></td>
                    <td><?php echo $detalle['precio'] . " €"; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
mysqli_close($conexion);
?>
