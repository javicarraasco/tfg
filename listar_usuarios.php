<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Eliminar usuario si se recibió una solicitud para eliminar
if (isset($_GET['eliminar_id'])) {
    $id = intval($_GET['eliminar_id']);
    mysqli_query($conexion, "DELETE FROM usuarios WHERE id = $id");
    header("Location: listar_usuarios.php");
    exit;
}

$resultado = mysqli_query($conexion, "SELECT id, nombre, apellidos, email, contraseña, contraseñaencriptada FROM usuarios");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listar Usuarios</title>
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
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Email</th>
                    <th>Contraseña</th>
                    <th>Mostrar contraseña</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($usuario = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo $usuario['id']; ?></td>
                    <td><?php echo $usuario['nombre']; ?></td>
                    <td><?php echo $usuario['apellidos']; ?></td>
                    <td><?php echo $usuario['email']; ?> </td>
                    <td><?php echo $usuario['contraseñaencriptada']; ?> </td>
                    <td>
                        <!-- Enlace para ver la contraseña desencriptada -->
                        <a href="listar_usuarios.php?ver_id=<?php echo $usuario['id']; ?>" class="btn btn-view-password"onclick="return confirm('¿Estás seguro de que deseas ver la contraseña?');">Mostrar contraseña</a>
                    </td>
                    <td>
                        <a href="listar_usuarios.php?eliminar_id=<?php echo $usuario['id']; ?>" class="btn btn-delete"onclick="return confirm('¿Estás seguro de que deseas eliminar este pedido?');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <?php
        // Ver la contraseña desencriptada si se ha solicitado
        if (isset($_GET['ver_id'])) {
            $id = intval($_GET['ver_id']);
            $resultado = mysqli_query($conexion, "SELECT contraseña FROM usuarios WHERE id = $id");
            $usuario = mysqli_fetch_assoc($resultado);
            $contraseña_original = $usuario['contraseña'];
            echo "<p>Contraseña desencriptada: $contraseña_original</p>";
        }
        ?>

    </div>
</body>
</html>

<?php
mysqli_close($conexion);
?>
