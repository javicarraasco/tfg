<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_juego = $_POST['id_juego'];
    $cantidad = $_POST['cantidad'];

    // Actualiza la cantidad en la sesión
    if (isset($_SESSION['carrito'][$id_juego])) {
        $_SESSION['carrito'][$id_juego]['cantidad'] = $cantidad;
    }

    // Calcula el nuevo precio total del producto
    $precio_total_producto = $_SESSION['carrito'][$id_juego]['precio'] * $cantidad;

    // Calcula el nuevo precio total del carrito
    $total_carrito = calcularTotal($_SESSION['carrito']);

    // Devuelve los precios actualizados en formato JSON
    echo json_encode([
        'product_total' => $precio_total_producto,
        'total_price' => $total_carrito
    ]);
}

function calcularTotal($carrito) {
    $total = 0;
    foreach ($carrito as $juego) {
        $total += $juego['precio'] * $juego['cantidad'];
    }
    return $total;
}
?>
