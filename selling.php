<?php
session_start();

// ถ้าไม่ได้ล็อกอิน ให้ไปหน้า login
if (!isset($_SESSION['cus_user_name'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
// ตรวจสอบว่ามีการส่ง cartData มาหรือไม่

$cart = [];
if (isset($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการสั่งซื้อ</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        img { max-width: 80px; }
        .total { text-align: right; font-size: 18px; font-weight: bold; margin-top: 20px; }
        .btn-confirm {
            margin-top: 20px;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            background-color: green;
            color: white;
            border: none;
            border-radius: 6px;
        }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; }
    </style>
</head>
<body>
    <h2>คำสั่งซื้อของ <?php echo htmlspecialchars($_SESSION['cus_user_name']); ?></h2>
    <?php if (!empty($cart)): ?>
        <form method="POST" action="selling_db.php" enctype="multipart/form-data" onsubmit="return validatePayment();">
            <table>
                <thead>
                    <tr>
                        <th>รหัสสินค้า</th>
                        <th>รูปภาพ</th>
                        <th>ชื่อสินค้า</th>
                        <th>ราคา/ชิ้น</th>
                        <th>จำนวน</th>
                        <th>ราคารวม</th>
                         <th>ลบ</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($cart as $item): 
                        $subtotal = $item['price'] * $item['count'];
                        $total += $subtotal;
                    ?>
<tr>
    <td><?php echo htmlspecialchars($item['id']); ?></td>
    <td><img src="./img/<?php echo htmlspecialchars($item['img']); ?>" alt=""></td>
    <td><?php echo htmlspecialchars($item['name']); ?></td>

    <td class="item-price" data-price="<?php echo $item['price']; ?>">
        <?php echo number_format($item['price']); ?> THB
    </td>

    <td>
        <input type="number"
               name="quantities[<?php echo $item['id']; ?>]"
               value="<?php echo $item['count']; ?>"
               min="0"
               style="width:70px; text-align:center;">
    </td>

    <td class="item-subtotal">
        <?php echo number_format($item['price'] * $item['count']); ?> THB
    </td>

    <td>
        <button type="button"
                class="remove-btn"
                onclick="removeItem('<?php echo $item['id']; ?>', this)">
            🗑️
        </button>
    </td>
</tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

            <p class="total">รวมทั้งหมด: <?php echo number_format($total); ?> THB</p>

            <!-- ✅ ฟอร์มตรวจสอบการชำระเงิน -->
            <div class="form-group">
                <label>วิธีการชำระเงิน</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="">-- เลือกวิธีการชำระเงิน --</option>
                    <option value="cod">เก็บเงินปลายทาง</option>
                    <option value="transfer">โอนผ่านธนาคาร</option>
                </select>
            </div>

            <div class="form-group" id="transfer_ref" style="display:none;">
                <label>เลขอ้างอิงการโอน</label>
                <input type="text" name="transfer_ref_input" id="transfer_ref_input">
            </div>

            <div class="form-group" id="transfer_slip" style="display:none;">
                <label>อัปโหลดสลิปการโอน</label>
                <input type="file" name="slip" id="slip" accept="image/*">
            </div>

                <!-- ✅ ฟิลด์กรอกรหัสคูปอง -->
                <div class="mb-3">
                    <label method="POST" action="buying_db.php"class="form-label">รหัสคูปอง</label>
                    <input type="text" name="coupon_code" class="form-control" placeholder="ใส่รหัสคูปอง (ถ้ามี)">
                </div>
                
            <!-- ส่ง cartData เดิมไป status.php ด้วย -->
            <input type="hidden" name="cartData" value='<?php echo json_encode($cart); ?>'>
<div style="display: flex; gap: 10px; margin-top: 20px;">
    <button type="submit" class="btn-confirm" style="background-color: green;">ยืนยันการซื้อ</button>
    <a href="index.php" class="btn-confirm" style="background-color: gray; text-decoration: none; text-align:center;">กลับหน้าหลัก</a>
</div>

        </form>
    <?php else: ?>
        <p>ไม่มีสินค้าในตะกร้า</p>
    <?php endif; ?>

    <script>
        const paymentSelect = document.getElementById('payment_method');
        const refDiv = document.getElementById('transfer_ref');
        const slipDiv = document.getElementById('transfer_slip');
        
        paymentSelect.addEventListener('change', function() {
            if (this.value === 'transfer') {
                refDiv.style.display = 'block';
                slipDiv.style.display = 'block';
            } else {
                refDiv.style.display = 'none';
                slipDiv.style.display = 'none';
            }
        });

        function validatePayment() {
            const method = paymentSelect.value;
            if (!method) {
                alert('กรุณาเลือกวิธีการชำระเงิน');
                return false;
            }
            if (method === 'transfer') {
                const ref = document.getElementById('transfer_ref_input').value.trim();
                const slip = document.getElementById('slip').value;
                if (!ref || !slip) {
                    alert('กรุณากรอกเลขอ้างอิงและอัปโหลดสลิปการโอน');
                    return false;
                }
            }
            return true;
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
// update subtotal + total + sync with PHP session
document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('input', function() {
        const row = this.closest('tr');
        const price = parseFloat(row.querySelector('.item-price').dataset.price);
        const subtotalCell = row.querySelector('.item-subtotal');
        const count = parseInt(this.value) || 0;
        const id = row.querySelector('.remove-btn').getAttribute('onclick').match(/'([^']+)'/)[1];

        if (count <= 0) {
            removeItem(id, row.querySelector('.remove-btn'));
            return;
        }

        const newSubtotal = price * count;
        subtotalCell.textContent = newSubtotal.toLocaleString() + " THB";
        updateTotal();

        // 🔁 save to session
        $.ajax({
            url: 'cart_update.php',
            method: 'POST',
            data: { action: 'update', id: id, count: count },
            dataType: 'json',
            success: res => console.log('Cart updated:', res),
            error: err => console.error('Update error:', err)
        });
    });
});

// recalc total
function updateTotal() {
    let total = 0;
    document.querySelectorAll('.item-subtotal').forEach(td => {
        total += parseFloat(td.textContent.replace(/[^0-9.]/g, '')) || 0;
    });
    document.querySelector('.total').innerHTML = `รวมทั้งหมด: <b>${total.toLocaleString()} THB</b>`;
}

// remove item (with SweetAlert + AJAX)
function removeItem(productId, btn) {
    Swal.fire({
        title: 'ลบสินค้านี้?',
        text: 'คุณต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ใช่, ลบเลย',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            const row = btn.closest('tr');
            row.remove();
            updateTotal();

            // 🧠 save to session
            $.ajax({
                url: 'cart_update.php',
                method: 'POST',
                data: { action: 'remove', id: productId },
                dataType: 'json',
                success: res => console.log('Item removed:', res),
                error: err => console.error('Remove error:', err)
            });
        } else {
            const input = btn.closest('tr').querySelector('input[type="number"]');
            if (input.value == 0) input.value = 1;
        }
    });
}
</script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
