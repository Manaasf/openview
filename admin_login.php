<?php
session_start();
include 'connect.php';

// เช็คว่ามีการกดปุ่ม "เข้าสู่ระบบ" มาหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ไปค้นหาในตาราง admins ว่ามี username และ password นี้ตรงกันไหม
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = :user AND password = :pass");
    $stmt->execute([':user' => $username, ':pass' => $password]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_role'] = $admin['role']; 
        // เพิ่มบรรทัดนี้ เพื่อให้ระบบจำชื่อผู้ใช้ (username)
        $_SESSION['admin_username'] = $admin['username']; 
        
        header("Location: admin.php");
        exit();
    } 
    else {
        // ถ้ารหัสผิด ให้สร้างตัวแปรเก็บข้อความแจ้งเตือนไว้
        $error = "ชื่อผู้ใช้ หรือ รหัสผ่าน ไม่ถูกต้อง!";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบแอดมิน - OPEN VIEW</title>
    <link rel="stylesheet" href="authentication_style.css">
</head>
<body>
    <div class="auth-card">
        <h2>เข้าสู่ระบบ</h2>
        <form action="" method="POST">

            <div class="form-group">
                <label>ชื่อผู้ใช้งาน</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">เข้าสู่ระบบ</button>
        </form>
    </div>
</body>