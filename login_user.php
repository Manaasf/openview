<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 📍 1. ค้นหาแค่ชื่อผู้ใช้ (username) อย่างเดียวก่อน
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :usr");
    $stmt->execute([':usr' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 📍 2. เช็คว่าเจอชื่อผู้ใช้ไหม และ รหัสผ่านที่กรอกมาตรงกับที่เข้ารหัสไว้ไหม
    if ($user && password_verify($password, $user['password'])) {
        // ล็อกอินสำเร็จ
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_fullname'] = $user['fullname']; // เก็บชื่อจริงไว้โชว์ด้วย
        
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        // ล็อกอินไม่สำเร็จ
        $error = "🚨 ชื่อผู้ใช้งาน หรือ รหัสผ่าน ไม่ถูกต้อง!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="authentication_style.css">
</head>
<body>
    <div class="auth-card">
        <h2>🛒 เข้าสู่ระบบลูกค้า</h2>
        <?php if (isset($error)) { echo "<p style='color: red; text-align: center; background: #ffe6e6; padding: 10px; border-radius: 5px;'>🚨 $error</p>"; } ?>
        
        <form action="" method="post">
            <div class="form-group">
                <label>ชื่อผู้ใช้งาน</label>
                <input type="text" name="username" require placeholder="กรอกชื่อผู้ใช้งานของคุณ">
            </div>

            <div class="form-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="password" required placeholder="กรอกรหัสผ่านของคุณ">
            </div>

            <button type="submit" class="btn-submit">เข้าสู่ระบบ</button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 14px;">
            ยังไม่มีบัญชีใช่ไหม? <a href="register.php" style="color: #004c99; font-weight: bold; text-decoration: none;">สมัครสมาชิกเลย!</a>
        </p>

    </div>
</body>
</html>