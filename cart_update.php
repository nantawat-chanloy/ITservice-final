<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? '';
$count = isset($_POST['count']) ? intval($_POST['count']) : 0;

switch ($action) {
    case 'update':
        foreach ($cart as &$item) {
            if ($item['id'] == $id) {
                $item['count'] = max(0, $count);
            }
        }
        break;

    case 'remove':
        $cart = array_filter($cart, fn($item) => $item['id'] != $id);
        break;
}

$_SESSION['cart'] = array_values(array_filter($cart, fn($item) => $item['count'] > 0));

echo json_encode([
    'status' => 'success',
    'cart' => $_SESSION['cart']
]);
