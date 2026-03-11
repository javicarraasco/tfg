<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Eliminar producto si se recibió una solicitud para eliminar
if (isset($_GET['eliminar_id'])) {
    $id = intval($_GET['eliminar_id']);
    
    // Verificar si el videojuego está asociado con algún pedido
    $query_pedidos = "SELECT COUNT(*) AS total_pedidos FROM detalles_pedido WHERE juego_id = $id";
    $resultado_pedidos = mysqli_query($conexion, $query_pedidos);
    
    if ($resultado_pedidos) {
        $fila_pedidos = mysqli_fetch_assoc($resultado_pedidos);
        $total_pedidos = intval($fila_pedidos['total_pedidos']);
        
        if ($total_pedidos > 0) {
            // Mostrar mensaje de error y redirigir
            echo "<script>alert('No se puede eliminar este videojuego porque está asociado con uno o más pedidos.');</script>";
            echo "<script>window.location.href = 'indexadmin.php';</script>";
            exit;
        } else {
            // Obtener la ruta de la imagen antes de eliminar el registro
            $resultado_imagen = mysqli_query($conexion, "SELECT imagen FROM videojuegos WHERE id = $id");
            if ($resultado_imagen && mysqli_num_rows($resultado_imagen) > 0) {
                $producto = mysqli_fetch_assoc($resultado_imagen);
                $rutaImagen = $producto['imagen'];
                
                // Eliminar el archivo de imagen del sistema de archivos
                if (file_exists($rutaImagen)) {
                    unlink($rutaImagen);
                }
            }

            // Eliminar el registro de la base de datos
            mysqli_query($conexion, "DELETE FROM videojuegos WHERE id = $id");

            header("Location: indexadmin.php");
            exit;
        }
    } else {
        echo "Error al verificar los pedidos asociados al videojuego.";
    }
}

$resultado = mysqli_query($conexion, "SELECT * FROM videojuegos");
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listar Videojuegos</title>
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
                    <th>Imagen</th>
                    <th>Descripcion</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Fecha lanzamiento</th>
                    <th>Género</th>
                    <th>Desarrollador</th>
                    <th>Clasificacion</th>
                    <th>Modificar</th> <!-- Agregamos una nueva columna para las acciones -->
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($producto = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo $producto['id']; ?></td>
                    <td><?php echo $producto['titulo']; ?></td>
                    <td><?php echo '<img src="' . $producto["imagen"] . '" alt="' . $producto["titulo"] . '" style="width: 100%; height: auto; border-radius: 10px">';  ?></td>
                    <td><?php echo $producto['descripcion']; ?></td>
                    <td><?php echo $producto['precio'] . "€"; ?> </td>
                    <td><?php echo $producto['stock']; ?> </td>
                    <td><?php echo $producto['fecha_lanzamiento']; ?></td>
                    <td><?php echo $producto['genero']; ?></td>
                    <td><?php echo $producto['desarrollador']; ?></td>
                    <td><?php echo $producto['clasificacion']; ?></td>
                    <td>
                        <a href="modificar_videojuego.php?id=<?php echo $producto['id']; ?>" class="btn btn-modify">Modificar</a>
                    </td>
                    <td>
                    <a href="indexadmin.php?eliminar_id=<?php echo $producto['id']; ?>" class="btn btn-delete" onclick="return confirm('¿Estás seguro de que deseas eliminar este videojuego?');">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div><br>
    <footer>
        <div class="footer-content">
            <p>&copy; 2024 Game Zone. Todos los derechos reservados.</p>
            <nav class="footer-nav">
                <ul>
                    <li><a href="privacy-policy.html">Política de Privacidad</a></li>
                    <li><a href="terms-of-service.html">Términos de Servicio</a></li>
                    <li><a href="contact.html">Contacto</a></li>
                </ul>
            </nav>
        </div>
        <div class="social-media">
            <a href="https://twitter.com/gamezone" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="https://instagram.com/gamezone" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://youtube.com/gamezone" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
    </footer>
</body>
</html>

<?php
mysqli_close($conexion);
?>
