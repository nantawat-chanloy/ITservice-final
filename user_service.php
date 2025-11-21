<?php
session_start();
if (!isset($_SESSION['cus_user_name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>บริการผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">MyShop</a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">หน้าแรก</a></li>
      </ul>
      <span class="navbar-text text-white">
        👤 สวัสดี, 
        <a href="user_service.php" class="text-info">
            <b><?php echo htmlspecialchars($_SESSION['cus_user_name']); ?></b>
        </a>
        | <a href="logout.php" class="text-warning">ออกจากระบบ</a>
      </span>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>บริการผู้ใช้</h2>
    <p>คุณได้เข้าสู่ระบบในชื่อ: <b><?php echo htmlspecialchars($_SESSION['cus_user_name']); ?></b></p>

    <div class="list-group">
        <a href="order_history.php" class="list-group-item list-group-item-action">ประวัติการสั่งซื้อ</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
