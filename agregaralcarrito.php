<?php
session_start();
// Conectarse a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "tienda");
// Revisar la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Verificar si se ha enviado un ID de juego
if(isset($_POST['id_juego'])) {
    $id_juego = $_POST['id_juego'];
    
    // Verificar si el juego ya está en el carrito
    if(isset($_SESSION['carrito'][$id_juego])) {
        // Si ya está en el carrito, incrementar la cantidad
        $_SESSION['carrito'][$id_juego]['cantidad']++;
    } else {
        // Si no está en el carrito, agregarlo con una cantidad de 1
        $consulta = "SELECT * FROM videojuegos WHERE ID = $id_juego";
        $resultado = mysqli_query($conexion, $consulta);
        
        if(mysqli_num_rows($resultado) == 1) {
            $fila = mysqli_fetch_assoc($resultado);
            $_SESSION['carrito'][$id_juego] = array(
                'ID' => $fila['id'],
                'imagen' => $fila['imagen'],
                'titulo' => $fila['titulo'],
                'precio' => $fila['precio'],
                'cantidad' => 1
            );
        } else {
            echo "No se encontró el juego en la base de datos.";
        }
    }
}

// Cerrar la conexión a la base de datos
mysqli_close($conexion);

// Redireccionar de vuelta a la página desde donde se hizo la solicitud
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>
