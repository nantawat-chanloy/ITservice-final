<?php
session_start();
unset($_SESSION['cart']); // clear cart after checkout

echo json_encode(['status' => 'success', 'message' => 'Cart checked out']);
