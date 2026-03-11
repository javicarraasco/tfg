<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Eliminar pedido si se recibió una solicitud para eliminar
if (isset($_GET['eliminar_id'])) {
    $id = intval($_GET['eliminar_id']);
    
    // Primero eliminar los detalles del pedido
    mysqli_query($conexion, "DELETE FROM detalles_pedido WHERE pedido_id = $id");

    // Luego eliminar el pedido
    mysqli_query($conexion, "DELETE FROM pedidos WHERE id = $id");

    // Redirigir después de la eliminación
    header("Location: listar_pedidos.php");
    exit;
}

// Obtener la lista de pedidos junto con la información del usuario
$resultado = mysqli_query($conexion, "SELECT pedidos.id AS pedido_id, pedidos.total, pedidos.fecha, usuarios.nombre, usuarios.apellidos ,usuarios.email 
                                      FROM pedidos 
                                      INNER JOIN usuarios ON pedidos.usuario_id = usuarios.id");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listar Pedidos</title>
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
        <table class="product-table">
            <thead>
                <tr>
                    <th>ID del Pedido</th>
                    <th>Nombre y apellidos</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Fecha</th>
                    <th>Detalles</th> 
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($pedido = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo $pedido['pedido_id']; ?></td>
                    <td><?php echo $pedido['nombre'] ." ". $pedido['apellidos']; ?></td>
                    <td><?php echo $pedido['email']; ?></td>
                    <td><?php echo $pedido['total'] . " €"; ?></td>
                    <td><?php echo $pedido['fecha']; ?></td>
                    <td>
                        <a href="detalles_pedido.php?id=<?php echo $pedido['pedido_id']; ?>" class="btn btn-details">Mostrar detalles</a>
                    </td>
                    <td>
                        <a href="listar_pedidos.php?eliminar_id=<?php echo $pedido['pedido_id']; ?>" class="btn btn-delete" onclick="return confirm('¿Estás seguro de que deseas eliminar este pedido?');">Eliminar</a>
                    </td>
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
