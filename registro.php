<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css.css">
  <script>
    // Función para redirigir a la página de inicio de sesión
    function redirectToLogin() {
      window.location.href = "forminiciarsesion.html";
    }
    function redirectToRegistro() {
      window.location.href = "formregistro.html";
    }
  </script>
</head>
<body>
<?php
$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Verificar si el correo electrónico ya existe en la base de datos
$email = $_REQUEST['email'];

// Validar el formato del correo electrónico usando una expresión regular
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('El correo electrónico no tiene un formato válido. Por favor, introduce un correo electrónico válido.');history.back();</script>";
    exit;
}

$consulta = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email = '$email'");
if (mysqli_num_rows($consulta) > 0) {
    // Si el correo electrónico ya existe, mostrar un mensaje de error
    echo "<script>alert('El correo electrónico ya está en uso. Por favor, utiliza otro.');history.back();</script>";
    echo "<script>redirectToRegistro();</script>";
} else {
    // Si el correo electrónico no está duplicado, insertar el nuevo usuario en la base de datos
    if ($_REQUEST['pwd'] === $_REQUEST['pwd2']) {
        // Encriptar la contraseña antes de almacenarla
        $contraseña_encriptada = password_hash($_REQUEST['pwd'], PASSWORD_DEFAULT);
        
        // Guardar ambas contraseñas en la base de datos
        mysqli_query($conexion, "INSERT INTO usuarios (nombre, apellidos, email, contraseña, contraseñaencriptada) VALUES ('$_REQUEST[nombre]', '$_REQUEST[apellidos]', '$email', '$_REQUEST[pwd]',  '$contraseña_encriptada')")
            or die("Problemas en el select: " . mysqli_error($conexion));
        
        // Redirigir al formulario de inicio de sesión después de un registro exitoso
        echo "<script>redirectToLogin();</script>";
    } else {
        // Mostrar una alerta si las contraseñas no coinciden
        echo "<script>alert('Las contraseñas no coinciden. Por favor, inténtelo de nuevo.');history.back();</script>";
    }
}

mysqli_close($conexion);
?>
</body>
</html>
