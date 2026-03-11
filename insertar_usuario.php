<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar Usuario</title>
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
        <div class="form-container">
            <h2>Insertar Usuario</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="text" name="nombre" placeholder="Nombre" required>
                <input type="text" name="apellidos" placeholder="Apellidos" required>
                <input type="email" name="correo" placeholder="Correo electrónico" required>
                <input type="password" name="pwd" placeholder="Contraseña" required>
                <input type="password" name="pwd2" placeholder="Confirmar contraseña" required>
                <input type="submit" class="save-button" value="Insertar">
            </form>
        </div>
    </div>
</body>
</html>

<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $contraseña = $_POST['pwd'];
    $contraseña2 = $_POST['pwd2'];

    // Validar el formato del correo electrónico
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('El correo electrónico no tiene un formato válido. Por favor, introduce un correo electrónico válido.');history.back();</script>";
        exit;
    }

    // Verificar si el correo electrónico ya existe en la base de datos
    $consulta = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email = '$correo'");
    if (mysqli_num_rows($consulta) > 0) {
        // Si el correo electrónico ya existe, mostrar un mensaje de error
        echo "<script>alert('El correo electrónico ya está en uso. Por favor, utiliza otro.');history.back();</script>";
    } else {
        // Si el correo electrónico no está duplicado, insertar el nuevo usuario en la base de datos
        if ($contraseña === $contraseña2) {
            // Encriptar la contraseña antes de almacenarla
            $contraseña_encriptada = password_hash($contraseña, PASSWORD_DEFAULT);
            $query = "INSERT INTO usuarios (nombre, apellidos, email, contraseñaencriptada) VALUES ('$nombre', '$apellidos', '$correo', '$contraseña_encriptada')";
            mysqli_query($conexion, $query) or die("Problemas en el insert: " . mysqli_error($conexion));
            echo "<script>alert('Usuario registrado exitosamente.');window.location.href='insertar_usuario.php';</script>";
        } else {
            // Mostrar una alerta si las contraseñas no coinciden
            echo "<script>alert('Las contraseñas no coinciden. Por favor, inténtelo de nuevo.');history.back();</script>";
        }
    }
}

mysqli_close($conexion);
?>
