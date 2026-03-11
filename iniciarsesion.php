<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css.css">
  <script>
    function redirectToIndex() {
      window.location.href = "index.php";
    }

    function redirectToAdmin() {
      window.location.href = "indexadmin.php";
    }

    function clearForm() {
      document.getElementById("email").value = "";
      document.getElementById("pwd").value = "";
    }
  </script>
</head>
<body>
<?php
session_start(); // Iniciar la sesión

$conexion = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

$email = mysqli_real_escape_string($conexion, $_POST['email']);
$pwd = $_POST['pwd'];

// Consulta SQL para seleccionar el usuario con el correo electrónico proporcionado
$query = "SELECT * FROM usuarios WHERE email = '$email'";
$resultado = mysqli_query($conexion, $query);

// Verificar si se encontró algún usuario con ese correo electrónico
if (mysqli_num_rows($resultado) > 0) {
    $usuario = mysqli_fetch_assoc($resultado);
    // Verificar si es el administrador
    if ($email === 'admin@admin.com' && $pwd === 'admin') {
        $_SESSION['usuario_id'] = $usuario['id']; // Almacenar el ID del administrador en la sesión
        $_SESSION['nombre'] = $usuario['nombre']; // Almacenar el nombre del usuario en la sesión
        echo "<script>redirectToAdmin();</script>";
    } else {
        // Verificar si la contraseña coincide utilizando password_verify()
        if (password_verify($pwd, $usuario['contraseñaencriptada'])) {
            // Contraseña correcta, almacenar el ID del usuario en la sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre']; // Almacenar el nombre del usuario en la sesión
            echo "<script>redirectToIndex();</script>";
        } else {
            // Contraseña incorrecta
            echo "<script>alert('La contraseña es incorrecta. Por favor, inténtalo de nuevo.');history.back();</script>";
        }
    }
} else {
    // No se encontró ningún usuario con ese correo electrónico
    echo "<script>alert('El correo electrónico o contraseña no existe. Por favor, regístrate primero.');history.back();</script>";
}

mysqli_close($conexion);
?>

</body>
</html>
