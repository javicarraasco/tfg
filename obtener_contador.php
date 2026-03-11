<?php
session_start();

$cartCount = isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0;

echo json_encode(['cart_count' => $cartCount]);
?>
