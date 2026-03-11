<?php
session_start();

function calcularTotal($carrito) {
    $total = 0;
    foreach($carrito as $juego) {
        $total += $juego['precio'] * $juego['cantidad'];
    }
    return $total;
}

$clientId = "AcF47Ylc9WInx_a1_fvWDH5xxqBkKDK6RiMk1e3O18JDwD1AAOzt3Zyt7jJvSYbrI48Va99iivQW4vef";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="css.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://www.paypal.com/sdk/js?client-id=<?php echo $clientId; ?>&currency=EUR"></script>
</head>
<body>
<div class="logo-container">
    <a href="index.php"><img src="img/logo.png" alt="Logo" class="logo-icon"></a>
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
        
    </div>
<div class="container-carrito">
    <div class="carrito-grid">
        <div class="cesta">
            <h2>Cesta</h2>
            <?php if(!empty($_SESSION['carrito'])): ?>
                <?php foreach($_SESSION['carrito'] as $id_juego => $juego): ?>
                    <div class="producto" id="producto-<?php echo htmlspecialchars($id_juego); ?>">
                        <img src="<?php echo htmlspecialchars($juego['imagen']); ?>" alt="<?php echo htmlspecialchars($juego['titulo']); ?>" class="producto-img">
                        <div class="producto-info">
                            <h3><?php echo htmlspecialchars($juego['titulo']); ?></h3>
                            <p><?php echo htmlspecialchars($juego['precio']) . ' €'; ?></p>
                            <form class="update-form" action="actualizar_carrito.php" method="post">
                                <input type="hidden" name="id_juego" value="<?php echo htmlspecialchars($id_juego); ?>">
                                <select class="cantidad-select" name="cantidad" onchange="actualizarCantidad(this)">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php if ($i == $juego['cantidad']) echo 'selected'; ?>>
                                            <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </form>
                            <p class="total-producto">Total: <?php echo htmlspecialchars($juego['precio'] * $juego['cantidad']) . ' €'; ?></p>
                            <form class="delete-form" action="eliminar_del_carrito.php" method="post" onsubmit="eliminarProducto(event, <?php echo htmlspecialchars($id_juego); ?>)">
                                <input type="hidden" name="id_juego" value="<?php echo htmlspecialchars($id_juego); ?>">
                                <input class="delete-btn" type="submit" value="Eliminar">
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay productos en el carrito.</p>
            <?php endif; ?>
        </div>
        <div class="resumen">
    <h2>Resumen</h2>
    <?php if(isset($_SESSION['usuario_id'])): ?>
        <?php if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): ?>
            <p>Total: <span class="total-price"><?php echo calcularTotal($_SESSION['carrito']) . ' €'; ?></span></p>
            <div id="paypal-button-container"></div>
        <?php else: ?>
            <p>0€</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Debes <a href="forminiciarsesion.html">iniciar sesión</a> para continuar con el pago.</p>
    <?php endif; ?>
</div>

    </div>
</div>

<script>
function actualizarCantidad(selectElement) {
    const form = selectElement.closest('form');
    const formData = new FormData(form);

    $.ajax({
        url: form.action,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            const data = JSON.parse(response);
            const productoDiv = form.closest('.producto');
            productoDiv.querySelector('.total-producto').innerText = 'Total: ' + data.product_total + ' €';
            document.querySelector('.total-price').innerText = data.total_price + ' €';
            
            // Actualizar el botón de PayPal
            actualizarBotonPaypal(data.total_price);
        }
    });
}

function eliminarProducto(event, idJuego) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    $.ajax({
        url: form.action,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            const data = JSON.parse(response);
            document.querySelector('#producto-' + idJuego).remove();
            document.querySelector('.total-price').innerText = data.total_price + ' €';

            if (data.cart_count === 0) {
                document.querySelector('.cesta').innerHTML = '<p>No hay productos en el carrito.</p>';
            }

            // Actualizar el botón de PayPal
            actualizarBotonPaypal(data.total_price);
        }
    });
}

function actualizarBotonPaypal(total) {
    $('#paypal-button-container').empty();

    paypal.Buttons({
        style: {
            shape: 'rect',
            color: 'gold',
            layout: 'vertical',
            label: 'pay'
        },
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: total,
                        currency_code: 'EUR'
                    },
                    description: 'Compra de productos en tu carrito'
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                $.ajax({
                    url: 'vaciar_carrito.php',
                    type: 'POST',
                    success: function(response) {
                        console.log('Carrito vaciado');
                        window.location.href = 'confirmado.php';
                    }
                });
            });
        },
        onError: function(err) {
            console.log(err);
        }
    }).render('#paypal-button-container');
}

paypal.Buttons({
    style: {
        shape: 'rect',
        color: 'gold',
        layout: 'vertical',
        label: 'pay'
    },
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: <?php echo calcularTotal($_SESSION['carrito']); ?>,
                    currency_code: 'EUR'
                },
                description: 'Compra de productos en tu carrito'
            }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            const orderData = {
                orderID: data.orderID,
                details: details
            };
            $.ajax({
                url: 'guardar_pedido.php',
                type: 'POST',
                data: JSON.stringify(orderData),
                contentType: 'application/json',
                success: function(response) {
                    $.ajax({
                        url: 'vaciar_carrito.php',
                        type: 'POST',
                        success: function(response) {
                            console.log('Carrito vaciado');
                            window.location.href = 'confirmado.php';
                        }
                    });
                }
            });
        });
    },
    onError: function(err) {
        console.log(err);
    }
}).render('#paypal-button-container');
</script>
</body>
</html>
