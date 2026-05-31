<?php
session_start();
session_destroy(); 
header("Location: login.php"); // กลับไปหน้าล็อกอิน
exit();
?>