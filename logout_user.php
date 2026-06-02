<?php
session_start();

// ลบข้อมูลการล็อกอินของลูกค้าออกทั้งหมด
unset($_SESSION['user_logged_in']);
unset($_SESSION['user_username']);
unset($_SESSION['user_fullname']);

// เด้งกลับไปหน้าแรก
header("Location: index.php");

session_destroy();
exit();
?>