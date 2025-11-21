<?php
session_start();

if (isset($_POST['cart'])) {
    $cart = json_decode($_POST['cart'], true);
    $_SESSION['cart'] = $cart;
    echo json_encode(['status' => 'success', 'cart_count' => count($cart)]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No cart data received']);
}
