<?php
session_start();
include 'connect.php';

// เมื่อมีการกดปุ่มสมัครสมาชิก ให้รับข้อมูลมาบันทึก
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];

    $sql = "INSERT INTO users (username, password, fullname, address) VALUES (:user, :pass, :fname, :addr)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':user' => $username, ':pass' => $password, ':fname' => $fullname, ':addr' => $address]);

    // สมัครเสร็จให้เด้งไปหน้าเข้าสู่ระบบของลูกค้า
    header("Location: login_user.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก - OPEN VIEW CCTV</title>
    <link rel="stylesheet" href="authentication_style.css">
</head>
<body>

    <div class="auth-card">
        
        <h2>🛒 สมัครสมาชิกลูกค้า</h2>
        
        <form action="register.php" method="POST">
            
            <div class="form-group">
                <label>ชื่อผู้ใช้งาน</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>ชื่อ-นามสกุล</label>
                <input type="text" name="fullname" required>
            </div>

            <div class="form-group">
                <label>ที่อยู่จัดส่ง</label>
                <textarea name="address" rows="3" required></textarea>
            </div>

            <button type="submit" class="btn-submit">สมัครสมาชิก</button>
            
        </form>
    </div>

</body>
</html>