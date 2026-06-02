<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 📍 รับค่าจากฟอร์ม (ใส่ ?? '' เผื่อกรณีลูกค้าไม่ได้กรอกข้อมูลบางช่อง จะได้ไม่ Error)
    $fullname = $_POST['fullname'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    // เช็คว่ามี username นี้ในระบบหรือยัง
    $check = $conn->prepare("SELECT id FROM users WHERE username = :usr");
    $check->execute([':usr' => $username]);

    if ($check->rowCount() > 0) {
        echo "<script>alert('ชื่อผู้ใช้นี้มีคนใช้แล้ว กรุณาเปลี่ยนใหม่!'); window.history.back();</script>";
        exit();
    } else {
        try {
            // บันทึกข้อมูลลงฐานข้อมูล
            $sql = "INSERT INTO users (fullname, username, password, email, phone) 
                    VALUES (:fullname, :username, :password, :email, :phone)";
            
            $stmt = $conn->prepare($sql);
            
            // เข้ารหัสผ่านก่อนบันทึก (เพื่อความปลอดภัย)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt->execute([
                ':fullname' => $fullname,
                ':username' => $username,
                ':password' => $hashed_password,
                ':email' => $email,
                ':phone' => $phone
            ]);

            echo "<script>alert('สมัครสมาชิกสำเร็จ! ยินดีต้อนรับครับ'); window.location.href='login_user.php';</script>";
            exit();
            
        } catch (PDOException $e) {
            // 📍 ถ้า Error มันจะโชว์ข้อความสีแดงแบบชัดๆ ออกมาหน้าเว็บเลยครับ
            die("เกิดข้อผิดพลาดของฐานข้อมูล: " . $e->getMessage());
        }
    }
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

            <button type="submit" class="btn-submit">สมัครสมาชิก</button>
            
        </form>
    </div>

</body>
</html>