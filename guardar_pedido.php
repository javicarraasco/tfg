<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "tienda") or die("Problemas con la conexión");

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['details']) && isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    $usuario_id = $_SESSION['usuario_id']; // Asumiendo que el ID del usuario está guardado en la sesión
    $total = $data['details']['purchase_units'][0]['amount']['value'];

    // Iniciar una transacción
    $conn->begin_transaction();

    try {
        // Insertar pedido
        $stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, total) VALUES (?, ?)");
        $stmt->bind_param("id", $usuario_id, $total);
        $stmt->execute();
        $pedido_id = $stmt->insert_id; // Obtener el ID del pedido insertado
        $stmt->close();

        // Insertar detalles del pedido
        $stmt = $conn->prepare("INSERT INTO detalles_pedido (pedido_id, juego_id, cantidad, precio) VALUES (?, ?, ?, ?)");

        foreach ($_SESSION['carrito'] as $id_juego => $juego) {
            $cantidad = $juego['cantidad'];
            $precio_unitario = $juego['precio'];
            $precio_total = $cantidad * $precio_unitario; // Calcular el precio total
            $stmt->bind_param("iiid", $pedido_id, $id_juego, $cantidad, $precio_total); // Usar precio total en lugar de precio unitario
            $stmt->execute();

            // Restar la cantidad vendida del stock disponible
            $stmt_stock = $conn->prepare("UPDATE videojuegos SET stock = stock - ? WHERE id = ?");
            $stmt_stock->bind_param("ii", $cantidad, $id_juego);
            $stmt_stock->execute();
            $stmt_stock->close();
        }

        $stmt->close();
        // Confirmar la transacción
        $conn->commit();

        // Limpiar el carrito
        unset($_SESSION['carrito']);

        // Enviar una respuesta de éxito
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $conn->rollback();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }

    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Datos insuficientes']);
}
?>
