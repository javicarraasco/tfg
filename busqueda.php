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
// Conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "tienda");
// Revisar la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener el término de búsqueda del formulario
$termino_busqueda = $_GET['busqueda'];

// Consulta para buscar en la base de datos
$consulta = "SELECT * FROM videojuegos WHERE titulo LIKE '%$termino_busqueda%' OR genero LIKE '%$termino_busqueda%' OR desarrollador LIKE '%$termino_busqueda%' OR clasificacion LIKE '%$termino_busqueda%'";

$resultado = mysqli_query($conexion, $consulta);

// Contador para controlar la cantidad de juegos por fila
$contador = 0;

if (mysqli_num_rows($resultado) > 0) {
    // Mostrar cada videojuego encontrado
    while ($fila = mysqli_fetch_assoc($resultado)) {
        // Si es el primer juego de la fila, abre una nueva fila
        if ($contador % 3 == 0) {
            echo '<div class="fila">';
        }
        
        echo '<div class="item">';
        echo '<a href="detallesjuego.php?id=' . $fila["id"] . '">';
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
    // Si no se encontraron resultados, mostrar mensaje centrado
    echo '<div style="text-align: center; font-size: 24px; color: white;">';
    echo 'Lo sentimos, no se han encontrado resultados :(<br>';
    echo 'Parece que no tenemos ningún juego que coincida con tu búsqueda.';
    echo '</div>';
}

// Cerrar la conexión
mysqli_close($conexion);
?>
</div>

</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>


</body>

</html>