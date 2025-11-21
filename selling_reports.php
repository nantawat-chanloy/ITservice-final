<?php
session_start();
include('connect.php');

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['ad_id']) || $_SESSION['ad_role'] !== 'Admin') {
    header("Location: login_admin.php");
    exit();
}

// ✅ รับช่วงวันที่ (default = ย้อนหลัง 30 วัน)
$start_date = $_GET['start_date'] ?? date("Y-m-d", strtotime("-30 days"));
$end_date   = $_GET['end_date'] ?? date("Y-m-d");

// ✅ ดึงข้อมูลการขายตามช่วงเวลา
$sql = "SELECT s.sell_id, s.cus_id, s.sell_price, s.sell_status, s.delivery_status, s.sell_date, c.cus_user_name
        FROM selling s
        JOIN customer c ON s.cus_id = c.cus_id
        WHERE DATE(s.sell_date) BETWEEN ? AND ?
        ORDER BY s.sell_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$start_date, $end_date]);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ คำนวณยอดขายรวม + กำไรรวม
$total_sales = 0;
$total_profit = 0;

foreach ($sales as $sale) {
    $total_sales += $sale['sell_price'];

    $sql_detail = "SELECT sd.sdt_amount, p.prod_cost, p.prod_price
                   FROM sell_detail sd
                   JOIN product p ON sd.prod_id = p.prod_id
                   WHERE sd.sell_id = ?";
    $stmt_detail = $conn->prepare($sql_detail);
    $stmt_detail->execute([$sale['sell_id']]);
    $items = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as $item) {
        $profit = ($item['prod_price'] - $item['prod_cost']) * $item['sdt_amount'];
        $total_profit += $profit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานการขาย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <!-- ✅ แสดงยอดขายรวม + กำไรรวม -->
    
    <h3><div class="alert alert-info">
        💰 ยอดขายรวม (<?= htmlspecialchars($start_date); ?> ถึง <?= htmlspecialchars($end_date); ?>): 
        <b><?= number_format($total_sales); ?> THB</b><br>
        📈 กำไรรวม: 
        <b><?= number_format($total_profit); ?> THB</b>
    </div>
    </h3>
    <h2>📊 รายงานการขาย</h2>

    <!-- ✅ ฟอร์มเลือกช่วงเวลา -->
    <form method="get" class="row g-3 mb-4">
        <div class="col-auto">
            <label for="start_date" class="form-label">วันที่เริ่ม</label>
            <input type="date" class="form-control" id="start_date" name="start_date"
                   value="<?= htmlspecialchars($start_date); ?>">
        </div>
        <div class="col-auto">
            <label for="end_date" class="form-label">วันที่สิ้นสุด</label>
            <input type="date" class="form-control" id="end_date" name="end_date"
                   value="<?= htmlspecialchars($end_date); ?>">
        </div>
        <div class="col-auto align-self-end">
            <button type="submit" class="btn btn-primary">ค้นหา</button>
        </div>
    </form>
    <?php if (!empty($sales)): ?>
        <?php foreach ($sales as $sale): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5>คำสั่งซื้อ #<?= htmlspecialchars($sale['sell_id']); ?></h5>
                    <p>ลูกค้า: <?= htmlspecialchars($sale['cus_user_name']); ?> (ID: <?= $sale['cus_id']; ?>)</p>
                    <p>วันที่สั่งซื้อ: <?= htmlspecialchars($sale['sell_date']); ?></p>
                    <p>ยอดรวม: <b><?= number_format($sale['sell_price']); ?> THB</b></p>
                    <p>สถานะ: <?= htmlspecialchars($sale['sell_status']); ?> / <?= htmlspecialchars($sale['delivery_status']); ?></p>

                    <!-- ✅ ดึงรายละเอียดสินค้า -->
                    <?php
                    $sql_detail = "SELECT sd.*, p.prod_name, p.prod_cost, p.prod_price
                                   FROM sell_detail sd
                                   JOIN product p ON sd.prod_id = p.prod_id
                                   WHERE sd.sell_id = ?";
                    $stmt_detail = $conn->prepare($sql_detail);
                    $stmt_detail->execute([$sale['sell_id']]);
                    $items = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);
                    ?>

                    <h6>สินค้าในออเดอร์:</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>สินค้า</th>
                                <th>จำนวน</th>
                                <th>ราคาขาย/ชิ้น</th>
                                <th>ต้นทุน/ชิ้น</th>
                                <th>กำไร</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <?php $profit = ($item['prod_price'] - $item['prod_cost']) * $item['sdt_amount']; ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['prod_name']); ?></td>
                                    <td><?= htmlspecialchars($item['sdt_amount']); ?></td>
                                    <td><?= number_format($item['prod_price']); ?> THB</td>
                                    <td><?= number_format($item['prod_cost']); ?> THB</td>
                                    <td><?= number_format($profit); ?> THB</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>❌ ไม่พบข้อมูลการขายในช่วงเวลาที่เลือก</p>
    <?php endif; ?>
</div>
</body>
</html>
