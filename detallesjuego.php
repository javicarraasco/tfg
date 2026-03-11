<?php include 'carrito_contador.php'; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Juego</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>

<div class="logo-container">
        <a href="index.php"><img src="img/logo.png" alt="Logo" class="logo-icon"></a>
    </div>

    <div class="menu-container">
        <div class="menu">
            <ul>
                <li><a href="indexpc.php"><img src="img/logopc.png">PC</a></li>
                <li><a href="indexplaystation.php"><img src="img/logops.png">Playstation</a></li>
                <li><a href="indexxbox.php"><img src="img/logoxbox.png">Xbox</a></li>
                <li><a href="indexnintendo.php"><img src="img/logonintendo.png">Nintendo</a></li>
                <li>
                <form action="busqueda.php" method="GET" >
                    <input type="text" name="busqueda" class="search-input" placeholder="FC 24, Rockstar...">
                    <button type="submit">Buscar</button>
                </form>
            </li>
            </ul>
        </div>
    </div>



    <div class="user-cart-container">
        <?php if(isset($_SESSION['usuario_id'])): ?>
            <!-- Usuario ha iniciado sesión -->
            <span class="username"><?php echo $_SESSION['nombre']; ?></span> <!-- Agrega esta línea para mostrar el nombre del usuario -->
            <a href="cerrarsesion.php"><img src="img/logout.png" alt="Usuario" class="user-icon"></a>
        <?php else: ?>
            <!-- Usuario no ha iniciado sesión -->
            <a href="forminiciarsesion.html"><img src="img/usuario.png" alt="Usuario" class="user-icon"></a>
        <?php endif; ?>
        <a href="carrito.php"><img src="img/carrito.png" alt="Carrito" class="cart-icon"></a>
        <?php if(isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
            <span class="cart-count"><?php echo $_SESSION['cart_count']; ?></span>
        <?php endif; ?>
    </div>



    <div class="contenedor-detalles">
        <?php
        // Conectarse a la base de datos
        $conexion = mysqli_connect("localhost", "root", "", "tienda");
        // Revisar la conexión
        if (!$conexion) {
            die("Error de conexión: " . mysqli_connect_error());
        }

        // Recuperar el ID del juego desde la URL
        $id_juego = isset($_GET['id']) ? $_GET['id'] : die("ID de juego no especificado.");

        // Consulta para obtener los detalles del juego
        $consulta = "SELECT v.*, GROUP_CONCAT(p.nombre SEPARATOR ', ') AS plataformas 
             FROM videojuegos v 
             INNER JOIN videojuego_plataforma vp ON v.id = vp.id_videojuego
             INNER JOIN plataformas p ON vp.id_plataforma = p.id 
             WHERE v.id = $id_juego 
             GROUP BY v.id";

        $resultado = mysqli_query($conexion, $consulta);

        if (mysqli_num_rows($resultado) == 1) {
            // Mostrar los detalles del juego
            $fila = mysqli_fetch_assoc($resultado);
            echo '<div class="detalles-juego">';
            echo '<h2>' . $fila["titulo"] . '</h2>';
            echo '<img src="' . $fila["imagen"] . '" alt="' . $fila["titulo"] . '" style="width: 100%; height: auto;">'; // Ajusta el tamaño aquí
            echo '<p>' . $fila["descripcion"] . '</p>';
            echo '<p>Fecha de lanzamiento: ' . $fila["fecha_lanzamiento"] . '</p>';
            echo '<p>Género: ' . $fila["genero"] . '</p>';
            echo '<p>Clasificación: ' . $fila["clasificacion"] . '</p>';
            echo '<p>Desarrollador: ' . $fila["desarrollador"] . '</p>';
            echo '<p>Plataformas: ' . $fila["plataformas"] . '</p>'; // Mostrar las plataformas
            echo '<p>Precio: ' . $fila["precio"] . '€</p>';
        
            echo '<form class="agregar-carrito-form" action="agregaralcarrito.php" method="post">';
            echo '<input type="hidden" name="id_juego" value="' . $fila["id"] . '">';
            echo '<button type="submit" name="agregar_carrito">Añadir al Carrito</button>';
            echo '</form>';
            echo '</div>';
        } else {
            echo "No se encontraron detalles para este juego.";
        }
        

        // Cerrar la conexión
        mysqli_close($conexion);
        ?>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>



</body>

</html>
