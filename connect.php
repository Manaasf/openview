<?php
$servername = "localhost";
$username = "root";      // ชื่อผู้ใช้มาตรฐานของ XAMPP
$password = "";          // รหัสผ่านมาตรฐานของ XAMPP (ปล่อยว่างไว้)
$dbname = "openview";    // ชื่อฐานข้อมูล

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "เชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage();
    exit();
}
?>