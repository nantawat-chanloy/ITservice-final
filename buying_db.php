<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplier_id = $_POST['supplier_sup_id'];
    $prod_id = $_POST['prod_id'];
    $quantities = $_POST['quantity'];
    $costs = $_POST['cost_per_unit'];
    $ad_id = $_SESSION['ad_id'];
    $date = $_POST['buy_date'];
    $buy_status = 'done';
    try {
        $conn->beginTransaction();

        // 1) คำนวณราคาทั้งหมดของใบสั่งซื้อ
        $total_cost = 0;
        foreach ($quantities as $i => $qty) {
            $total_cost += $qty * $costs[$i];
        }

        // 2) Insert purchase
        $sql = "INSERT INTO buying (admin_ad_id,suplier_sup_id ,buy_cost , buy_date, buy_status)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$ad_id,$supplier_id, $total_cost,$date,$buy_status]);
        $buy_id = $conn->lastInsertId();

        // 3) Insert purchase_detail หลายรายการ
        $sql_detail = "INSERT INTO buy_detail (buying_buy_id,product_prod_id, bdt_amount, bdt_cost)
                       VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);

        foreach ($prod_ids as $i => $prod_id) {
            $stmt_detail->execute([$buy_id, $prod_id, $quantities[$i], ($costs[$i]*$quantities[$i])]);
            $bdt_id = $conn->lastInsertId();
        }
        $conn->commit();
        echo "<script>alert('บันทึกการซื้อเรียบร้อย'); window.location='buying.php';</script>";
    } catch (Exception $e) {
        $conn->rollBack();
        die(" บันทึกไม่สำเร็จ: " . $e->getMessage());
    }
}
