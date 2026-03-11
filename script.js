$(document).ready(function() {
    function actualizarContador() {
        $.get('obtener_contador.php', function(data) {
            var cartCount = data.cart_count;
            if (cartCount > 0) {
                $('.cart-count').text(cartCount).show(); // Muestra el contador si es mayor que cero
            } else {
                $('.cart-count').hide(); // Oculta el contador si es cero
            }
        }, 'json');
    }

    // Llama a la función para actualizar el contador al cargar la página
    actualizarContador();

    // Llama a la función para actualizar el contador cada vez que se cambie de página
    $(document).on('pagechange', function() {
        actualizarContador();
    });
});

