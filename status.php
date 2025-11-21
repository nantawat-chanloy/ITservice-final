<?php
session_start();
include('connect.php');

if (!isset($_SESSION['cus_id'])) {
    header("Location: login.php");
    exit();
}

$sell_id = $_GET['sell_id'] ?? null;
// ✅ ดึงข้อมูลออเดอร์หลัก
$sql = "SELECT * FROM selling WHERE sell_id = ? AND cus_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$sell_id, $_SESSION['cus_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ ดึงรายละเอียดสินค้า
$sql = "SELECT sd.*, p.prod_name 
        FROM sell_detail sd
        JOIN product p ON sd.prod_id = p.prod_id
        WHERE sd.sell_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$sell_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สถานะคำสั่งซื้อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>คำสั่งซื้อของ <?php echo htmlspecialchars($_SESSION['cus_user_name']); ?></h2>
    <h2>✅ รายละเอียดคำสั่งซื้อ #<?= htmlspecialchars($sell_id); ?></h2>

    <p>วันที่สั่งซื้อ: <?= htmlspecialchars($order['sell_date']); ?></p>
    <p>ยอดรวมทั้งหมด: <b><?= number_format($order['sell_price']); ?> THB</b></p>
    <p>สถานะการสั่งซื้อ: <?= htmlspecialchars($order['sell_status']); ?></p>
    <p>สถานะการจัดส่ง: <?= htmlspecialchars($order['delivery_status']); ?></p>

    <h4 class="mt-4">🛒 รายการสินค้า</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>สินค้า</th>
                <th>จำนวน</th>
                <th>ราคา</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['prod_name']); ?></td>
                <td><?= htmlspecialchars($item['sdt_amount']); ?></td>
                <td><?= number_format($item['sdt_cost']); ?> THB</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-primary mt-3">กลับหน้าหลัก</a>
</div>
</body>
</html>
