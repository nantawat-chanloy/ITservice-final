<?php
session_start();

// ถ้า login อยู่แล้ว → ไป index.php
if (isset($_SESSION['ad_name'])) {
    header("Location: index.php");
    exit();
}

// ถ้ามี cookie → auto login
if (isset($_COOKIE['ad_name'])) {
    $_SESSION['ad_name'] = $_COOKIE['ad_name'];
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
</head>
<body>
    <h2>เข้าสู่ระบบ</h2>
    <form method="POST" action="login_admin_db.php">
        <label>ชื่อผู้ใช้:</label><br>
        <input type="text" name="ad_name" required><br><br>

        <label>รหัสผ่าน:</label><br>
        <input type="password" name="ad_password" required><br><br>

        <label>
            <input type="checkbox" name="remember" value="1"> จำการล็อกอิน
        </label><br><br>

        <button type="submit">เข้าสู่ระบบ</button>

    </form>
</body>
</html>
