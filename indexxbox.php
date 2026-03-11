<?php include 'carrito_contador.php'; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Zone</title>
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


    <div class="contenedor">
    <?php
    // Conectarse a la base de datos
    $conexion = mysqli_connect("localhost", "root", "", "tienda");
    // Revisar la conexión
    if (!$conexion) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    // Consulta para obtener los videojuegos de Xbox (Series One, Series X y Series S)
    $consulta = "SELECT v.ID, v.titulo, v.imagen, v.precio 
                 FROM videojuegos v
                 JOIN videojuego_plataforma vp ON v.ID = vp.id_videojuego
                 JOIN plataformas p ON vp.id_plataforma= p.id
                 WHERE p.nombre = 'Xbox'";

    $resultado = mysqli_query($conexion, $consulta);

    $contador = 0; // Variable para contar el número de juegos impresos

    if (mysqli_num_rows($resultado) > 0) {
        // Mostrar cada videojuego
        while ($fila = mysqli_fetch_assoc($resultado)) {
            // Si es el primer juego de la fila, abre una nueva fila
            if ($contador % 3 == 0) {
                echo '<div class="fila">';
            }

            echo '<div class="item">';
            echo '<a href="detallesjuego.php?id=' . $fila["ID"] . '">';
            echo '<div class="img-container">';
            echo '<img src="' . $fila["imagen"] . '" alt="' . $fila["titulo"] . '" style="width: 100%; height: auto;">'; // Ajusta el tamaño aquí
            echo '</div>';
            echo '<div class="info">';
            echo '<div class="texto">';
            echo '<p>' . $fila["titulo"] . '</p>';
            echo '</div>';
            echo '<div class="precio">';
            echo '<p>' . $fila["precio"] . '€</p>';
            echo '</div>';
            echo '</div>';
            echo '</a>';
            echo '</div>';

            // Si es el último juego de la fila, cierra la fila
            if ($contador % 3 == 2) {
                echo '</div>'; // Cerrar fila
            }

            $contador++;
        }

        // Si hay juegos que no completan una fila, cierra la fila
        if ($contador % 3 != 0) {
            echo '</div>'; // Cerrar fila
        }
    } else {
        echo "0 resultados";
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