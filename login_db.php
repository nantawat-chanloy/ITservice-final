<?php
session_start();
require_once 'connect.php'; // <<-- ไฟล์เชื่อมต่อฐานข้อมูลของคุณ

if (isset($_POST['cus_user_name']) && isset($_POST['cus_pass_word'])) {
    $username = $_POST['cus_user_name'];
    $password = $_POST['cus_pass_word'];
    $stmt = $conn->prepare("SELECT cus_id, cus_user_name, cus_pass_word 
                            FROM customer 
                            WHERE cus_user_name = :cus_user_name 
                              AND cus_pass_word = :cus_pass_word");
    $stmt->bindParam(':cus_user_name', $username, PDO::PARAM_STR);
    $stmt->bindParam(':cus_pass_word', $password, PDO::PARAM_STR);
    $stmt->execute();   
    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // เก็บลง session
        $_SESSION['cus_user_name'] = $row['cus_user_name'];
        $_SESSION['cus_id'] = $row['cus_id'];

        // ถ้าติ๊ก Remember Me → เก็บ cookie ไว้ 7 วัน
        if (!empty($_POST['remember'])) {
            setcookie("cus_user_name", $row['cus_user_name'], time() + (86400 * 7), "/");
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
