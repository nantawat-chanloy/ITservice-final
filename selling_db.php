<?php
session_start();

$cart = $_SESSION['cart'];
$quantities = $_POST['quantities'] ?? [];
$removeItems = $_POST['remove_items'] ?? [];

$newCart = [];

foreach ($cart as $item) {
    $id = $item['id'];

    // skip deleted items
    if (in_array($id, $removeItems)) continue;

    // update count
    $newCount = isset($quantities[$id]) ? (int)$quantities[$id] : $item['count'];
    if ($newCount <= 0) continue; // skip if 0
    $item['count'] = $newCount;

    $newCart[] = $item;
}

$_SESSION['cart'] = $newCart;

echo json_encode([
    'status' => 'success',
    'message' => 'Cart updated',
    'cart' => $newCart
]);

include('connect.php');

header("Content-Type: application/json");

if (!isset($_SESSION['cus_user_name'])) {
    echo json_encode(["success" => false, "message" => "กรุณาเข้าสู่ระบบก่อน"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (isset($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];

$user_id = $_SESSION['cus_id'];

$discount = 0;

// คำนวณยอดรวม
$total = 0; 
foreach ($cart as $item) {
    $total += $item['price'] * $item['count'];
    $product_id = $item['id'];
    $price = $item['price'];
    $quantity = $item['count'];
    $subtotal = $price * $quantity;
    
if (isset($_POST['coupon_code'])) {
    $coupon_cp_id = json_decode($_POST['coupon_code'], true);
}
if (!empty($coupon_cp_id)) {
    $sql = "SELECT * FROM coupon WHERE cp_id = ? AND cp_status = 'Availble' LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$coupon_cp_id]);
    $coupon_cp_id = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($coupon_cp_id) {
        $discount = ($coupon_cp_id['cp_values'] / 100);
    }
}
}
}
// บันทึกลงตาราง selling
$coupon_cp_id = 1;
$sell_status = "pending";
$delivery_status = "waiting";
date_default_timezone_set('Asia/Bangkok');
$sell_date = date("Y-m-d H:i:s");

$sql = "INSERT INTO selling (cus_id, coupon_cp_id, sell_price, sell_status, delivery_status, sell_date)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id, $coupon_cp_id, $total-($total*$discount), $sell_status, $delivery_status, $sell_date]);
$sell_id = $conn->lastInsertId();
echo json_encode(["success" => true, "sell_id" => $sell_id]);
            // 2) Insert ลง sell_detail
$sql_2 = "INSERT INTO sell_detail (sell_id, prod_id, Cp_id, sdt_amount, sdt_cost)
               VALUES (?, ?, ?, ?, ?)";
$stmt_2 = $conn->prepare($sql_2);
foreach ($cart as $item) {
    $product_id = $item['id'];
    $product_name = $item['name'];
    $price = $item['price'];
    $quantity = $item['count'];
    $subtotal = $price * $quantity;
$stmt_2->execute([$sell_id, $product_id, $coupon_cp_id, $quantity, $subtotal-($subtotal*$discount)]);
 $sdt_id = $conn->lastInsertId();}

// ✅ ตอบกลับไปหา JS
echo json_encode(["success" => true, "sdt_id" => $sdt_id]) ;
header("Location: status.php?sell_id=" . $sell_id);
unset($_SESSION['cart']);