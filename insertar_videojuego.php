<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Videojuego</title>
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
    </div>
    <div class="content">
        <div class="form-container">
            <h2>Insertar Videojuego</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                <input type="text" name="titulo" placeholder="Título del videojuego" required>
                <input type="text" name="descripcion" placeholder="Descripción" required>
                <input type="number" name="precio" placeholder="Precio" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <input type="date" name="fecha_lanzamiento" placeholder="Fecha de lanzamiento" required>
                <input type="text" name="genero" placeholder="Género" required>
                <input type="text" name="desarrollador" placeholder="Desarrollador" required>
                <input type="text" name="clasificacion" placeholder="Clasificación" required>
                <input type="file" name="imagen" accept="image/*" required>

                <!-- Añadir checkboxes para plataformas -->
                <div>
                    <input type="checkbox" name="plataformas[]" value="1"> PC<br>
                    <input type="checkbox" name="plataformas[]" value="2"> PlayStation<br>
                    <input type="checkbox" name="plataformas[]" value="3"> Xbox<br>
                    <input type="checkbox" name="plataformas[]" value="4"> Nintendo<br>
                </div>

                <input type="submit" class="save-button" value="Insertar">
            </form>
        </div>
    </div>
</body>
</html>

<?php
session_start();

// Datos de conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $fecha_lanzamiento = $_POST['fecha_lanzamiento'];
    $genero = $_POST['genero'];
    $desarrollador = $_POST['desarrollador'];
    $clasificacion = $_POST['clasificacion'];
    $plataformas = isset($_POST['plataformas']) ? $_POST['plataformas'] : [];

    // Manejar la carga de la imagen
    $imagen = $_FILES['imagen'];
    $target_dir = "img/";
    $target_file = $target_dir . basename($imagen["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($imagen["tmp_name"]);

    if($check !== false) {
        // Verificar si el archivo ya existe
        if (file_exists($target_file)) {
            echo "Lo siento, el archivo ya existe.";
            exit;
        }
        // Verificar el tamaño del archivo
        if ($imagen["size"] > 500000) {
            echo "Lo siento, tu archivo es demasiado grande.";
            exit;
        }
        // Permitir ciertos formatos de archivo
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            echo "Lo siento, solo se permiten archivos JPG, JPEG, PNG y GIF.";
            exit;
        }
        if (move_uploaded_file($imagen["tmp_name"], $target_file)) {
            // Insertar los datos del videojuego en la base de datos
            $query = "INSERT INTO videojuegos (titulo, descripcion, precio, stock, fecha_lanzamiento, genero, desarrollador, clasificacion, imagen) VALUES ('$titulo', '$descripcion', '$precio', '$stock', '$fecha_lanzamiento', '$genero', '$desarrollador', '$clasificacion', '$target_file')";
            if (mysqli_query($conexion, $query)) {
                $id_videojuego = mysqli_insert_id($conexion);
                echo "ID del videojuego insertado: $id_videojuego <br>";

                // Insertar las plataformas
                foreach ($plataformas as $id_plataforma) {
                    $query_plataforma = "INSERT INTO videojuego_plataforma (id_videojuego, id_plataforma) VALUES ('$id_videojuego', '$id_plataforma')";
                    if (!mysqli_query($conexion, $query_plataforma)) {
                        echo "Problemas en el insert de plataformas: " . mysqli_error($conexion) . "<br>";
                    } else {
                        echo "Plataforma $id_plataforma insertada para el videojuego $id_videojuego <br>";
                    }
                }
                echo "<script>alert('Videojuego insertado correctamente.'); window.location.href = 'insertar_videojuego.php';</script>";
            } else {
                echo "Problemas en el insert: " . mysqli_error($conexion);
            }
        } else {
            echo "Lo siento, hubo un error al subir tu archivo.";
        }
    } else {
        echo "El archivo no es una imagen.";
    }
}

mysqli_close($conexion);
?>
