<?php
session_start();
require_once 'connect.php'; // <<-- ไฟล์เชื่อมต่อฐานข้อมูลของคุณ

if (isset($_POST['ad_name']) && isset($_POST['ad_password'])) {
    $username = $_POST['ad_name'];
    $password = $_POST['ad_password'];

    $stmt = $conn->prepare("SELECT ad_id, ad_name, ad_password,ad_role
                            FROM admin 
                            WHERE ad_name = :ad_name 
                              AND ad_password = :ad_password");
    $stmt->bindParam(':ad_name', $username, PDO::PARAM_STR);
    $stmt->bindParam(':ad_password', $password, PDO::PARAM_STR);
    $stmt->execute();
    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // เก็บลง session
        $_SESSION['ad_name'] = $row['ad_name'];
        $_SESSION['ad_id'] = $row['ad_id'];
        $_SESSION['ad_role'] = $row['ad_role'];

        // ถ้าติ๊ก Remember Me → เก็บ cookie ไว้ 7 วัน
        if (!empty($_POST['remember'])) {
            setcookie("ad_name", $row['ad_name'], time() + (86400 * 7), "/");
        }

        header("Location: index.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
