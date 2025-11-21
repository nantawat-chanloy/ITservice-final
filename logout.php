<?php
session_start();
session_unset();
session_destroy();

// ลบ cookie
setcookie("cus_user_name", "", time() - 3600, "/");

header("Location: login.php");
exit();
?>
