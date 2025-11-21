<?php
session_start();
include('connect.php');

// ดึงสินค้าทั้งหมดจาก product
$sql = "SELECT * FROM product";
$stmt = $conn->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>บันทึกการซื้อสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        // เพิ่มแถวใหม่
        function addRow() {
            let row = document.querySelector(".product-row").cloneNode(true);
            document.querySelector("#product-rows").appendChild(row);
        }
    </script>
</head>
<body>
<div class="container mt-4">
    <h2>🛒 บันทึกการซื้อสินค้า</h2>

    <form action="buying_db.php" method="post">
        <div class="mb-3">
            <label class="form-label">วันที่สั่งซื้อ</label>
            <input type="text" name="buy_date" class="form-control" placeholder="YY-mm-dd" required>
        </div>
    
    <div class="mb-3">
            <label class="form-label">ชื่อผู้ขาย/ซัพพลายเออร์</label>
            <input type="text" name="supplier_sup_id" class="form-control">
        </div>

        <div id="product-rows">
            <div class="row g-3 product-row mb-2">
                <div class="col-md-4">
                    <select name="prod_id[]" class="form-control" required>
                        <option value="">-- เลือกสินค้า --</option>
                        <?php foreach ($products as $prod): ?>
                            <option value="<?= $prod['prod_id']; ?>">
                                <?= htmlspecialchars($prod['prod_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="quantity[]" class="form-control" placeholder="จำนวน" min="1" required>
                </div>
                 <div class="col-md-3">
                    <input type="number" step="0.01" name="cost_per_unit[]" class="form-control" placeholder="ราคาต้นทุน/ชิ้น" required>
                </div>
            </div>
        </div>

        <button type="button" onclick="addRow()" class="btn btn-secondary mb-3">+เพิ่มสินค้า</button>
        <br>
        <button type="submit" class="btn btn-success">บันทึกการซื้อ</button>
    </form>
</div>
</body>
</html>
