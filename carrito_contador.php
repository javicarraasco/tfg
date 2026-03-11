<?php
session_start();

// Verifica si existe la variable de sesión 'carrito' y calcula su tamaño
$cartCount = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;

// Guarda el valor del contador en una variable de sesión
$_SESSION['cart_count'] = $cartCount;
?>
