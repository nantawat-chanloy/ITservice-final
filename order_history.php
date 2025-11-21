<?php
session_start();
include('connect.php');

if (!isset($_SESSION['cus_user_name'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['cus_id'];

// ✅ ดึงคำสั่งซื้อของลูกค้าคนนี้
$sql = "SELECT * FROM selling WHERE cus_id = ? ORDER BY sell_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการสั่งซื้อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>🛒 ประวัติการสั่งซื้อของคุณ</h2>

    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $order): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5>คำสั่งซื้อ #<?= htmlspecialchars($order['sell_id']); ?></h5>
                    <p>วันที่: <?= htmlspecialchars($order['sell_date']); ?></p>
                    <p>ยอดรวม: <b><?= number_format($order['sell_price']); ?> THB</b></p>
                    <p>สถานะคำสั่งซื้อ: <?= htmlspecialchars($order['sell_status']); ?></p>
                    <p>สถานะจัดส่ง: <?= htmlspecialchars($order['delivery_status']); ?></p>

                    <!-- ✅ ดึงสินค้าจาก sell_detail -->
                    <?php
                    $sql_detail = "SELECT sd.*, p.prod_name 
                                   FROM sell_detail sd
                                   JOIN product p ON sd.prod_id = p.prod_id
                                   WHERE sd.sell_id = ?";
                    $stmt_detail = $conn->prepare($sql_detail);
                    $stmt_detail->execute([$order['sell_id']]);
                    $items = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);
                    ?>

                    <h6>รายการสินค้า:</h6>
                    <table class="table table-sm table-bordered">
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
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>❌ คุณยังไม่มีประวัติการสั่งซื้อ</p>
    <?php endif; ?>
        <a href="user_service.php" class="btn btn-primary mt-3">กลับหน้าหลัก</a>
</div>
</body>
</html>
