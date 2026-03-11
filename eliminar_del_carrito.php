<?php
session_start();

if(isset($_POST['id_juego'])) {
    $id_juego = $_POST['id_juego'];
    
    // Verificar si el juego está en el carrito
    if(isset($_SESSION['carrito'][$id_juego])) {
        // Guardar el precio del producto a eliminar
        $precio_producto = $_SESSION['carrito'][$id_juego]['precio'];
        
        // Eliminar el juego del carrito
        unset($_SESSION['carrito'][$id_juego]);
        
        // Calcular el nuevo precio total del carrito
        $total = calcularTotal($_SESSION['carrito']);
        
        // Devolver el número actualizado de elementos en el carrito y el nuevo precio total
        echo json_encode(array('cart_count' => count($_SESSION['carrito']), 'total_price' => $total));
    } else {
        // Si el juego no está en el carrito, devolver el mismo número de elementos en el carrito y el precio total actualizado
        $total = calcularTotal($_SESSION['carrito']);
        echo json_encode(array('cart_count' => count($_SESSION['carrito']), 'total_price' => $total));
    }
} else {
    // Si no se proporcionó un ID de juego, devolver el mismo número de elementos en el carrito y el precio total actualizado
    $total = calcularTotal($_SESSION['carrito']);
    echo json_encode(array('cart_count' => count($_SESSION['carrito']), 'total_price' => $total));
}

// Función para calcular el total del carrito
function calcularTotal($carrito) {
    $total = 0;
    foreach($carrito as $juego) {
        $total += $juego['precio'] * $juego['cantidad'];
    }
    return $total;
}
?>
