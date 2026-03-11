<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Aquí procesarías los datos enviados desde el formulario y actualizarías el registro en la base de datos
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $fecha_lanzamiento = $_POST['fecha_lanzamiento'];
    $genero = $_POST['genero'];
    $desarrollador = $_POST['desarrollador'];
    $clasificacion = $_POST['clasificacion'];
    
    // Ejecutar la consulta para actualizar el registro
    $query = "UPDATE videojuegos SET titulo='$titulo', descripcion='$descripcion', precio=$precio, stock=$stock, fecha_lanzamiento='$fecha_lanzamiento', genero='$genero', desarrollador='$desarrollador', clasificacion='$clasificacion' WHERE id=$id";
    mysqli_query($conexion, $query) or die("Problemas en la actualización: " . mysqli_error($conexion));
    
    // Redirigir a la página de listado de videojuegos después de la actualización
    header("Location: indexadmin.php");
    exit;
}

// Obtener el ID del videojuego a modificar
$id = $_GET['id'];
$resultado = mysqli_query($conexion, "SELECT * FROM videojuegos WHERE id = $id");
$videojuego = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Videojuego</title>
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
    <!-- Formulario de modificación -->
    <div class="content">
        <h2>Modificar Videojuego</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <input type="hidden" name="id" value="<?php echo $videojuego['id']; ?>">
            <input type="text" name="titulo" value="<?php echo $videojuego['titulo']; ?>" placeholder="Título del videojuego" required>
            <textarea name="descripcion" placeholder="Descripción" required><?php echo $videojuego['descripcion']; ?></textarea>
            <input type="number" name="precio" value="<?php echo $videojuego['precio']; ?>" placeholder="Precio" required>
            <input type="number" name="stock" value="<?php echo $videojuego['stock']; ?>" placeholder="Stock" required>
            <input type="date" name="fecha_lanzamiento" value="<?php echo $videojuego['fecha_lanzamiento']; ?>" placeholder="Fecha de lanzamiento" required>
            <input type="text" name="genero" value="<?php echo $videojuego['genero']; ?>" placeholder="Género" required>
            <input type="text" name="desarrollador" value="<?php echo $videojuego['desarrollador']; ?>" placeholder="Desarrollador" required>
            <input type="text" name="clasificacion" value="<?php echo $videojuego['clasificacion']; ?>" placeholder="Clasificación" required>
            <input type="submit" class="save-button" value="Guardar cambios" onclick="return confirm('¿Estás seguro de que deseas modificar este pedido?');">
        </form>
    </div>
</body>
</html>

<?php
mysqli_close($conexion);
?>
