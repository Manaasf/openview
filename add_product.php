<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
include 'connect.php';

// เช็คว่ามีการกดปุ่ม "บันทึกข้อมูล" (ส่งข้อมูลแบบ POST) มาหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // รับค่าที่กรอกมาจากช่อง Input ในฟอร์ม
    $name = $_POST['name'];
    $price = $_POST['price'];
    $sale_price = $_POST['sale_price'];
    $image = $_POST['image'];
    $discount = $_POST['discount'];

    // เตรียมคำสั่ง SQL เพื่อเพิ่มข้อมูล (ใช้ : นำหน้าเพื่อป้องกันการโดนแฮกแบบ SQL Injection)
    $sql = "INSERT INTO products (name, price, sale_price, image, discount) 
            VALUES (:name, :price, :sale_price, :image, :discount)";
    
    $stmt = $conn->prepare($sql);
    
    // เอาข้อมูลที่รับมา ยัดใส่เข้าไปในคำสั่ง SQL
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':sale_price', $sale_price);
    $stmt->bindParam(':image', $image);
    $stmt->bindParam(':discount', $discount);
    
    // สั่งรันคำสั่ง ถ้าสำเร็จให้เด้งกลับไปหน้า admin.php
    if ($stmt->execute()) {
        // 📍 ขอ ID ของสินค้าที่เพิ่งเพิ่มเข้าไป
        $new_product_id = $conn->lastInsertId();
        $admin_name = $_SESSION['admin_username'];
        $log_detail = "✨ เพิ่มสินค้าใหม่เข้าระบบ";

        // จดประวัติการเพิ่มสินค้า
        $sql_log = "INSERT INTO product_logs (product_id, action_detail, admin_username) VALUES (:pid, :detail, :admin_name)";
        $stmt_log = $conn->prepare($sql_log);
        $stmt_log->execute([':pid' => $new_product_id, ':detail' => $log_detail, ':admin_name' => $admin_name]);

        header("Location: admin.php");
        exit();
    }
    else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้าใหม่ - OPEN VIEW</title>
    <link rel="stylesheet" href="product_style.css">
</head>
<body>

    <div class="form-container">
        <h2>📦 เพิ่มสินค้าใหม่</h2>
        
        <form action="add_product.php" method="POST">
            
            <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" name="name" required placeholder="เช่น กล้องวงจรปิดโดม...">
            </div>
            
            <div class="form-group">
                <label>ราคาขาย (บาท)</label>
                <input type="number" name="price" required placeholder="เช่น 1500">
            </div>
            
            <div class="form-group">
                <label>ราคาลด (sale_price)</label>
                <input type="number" name="sale_price" placeholder="เช่น 1990">
            </div>
            
            <div class="form-group">
                <label>ลิงก์รูปภาพ (URL) หรือ ไฟล์รูปภาพ</label>
                <input type="text" name="image" required placeholder="https://...">
            </div>
            
            <div class="form-group">
                <label>ป้ายส่วนลด (ถ้ามี)</label>
                <input type="text" name="discount" placeholder="เช่น -10%">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-save">💾 บันทึกข้อมูล</button>
                <a href="admin.php" class="btn-cancel">❌ ยกเลิก</a>
            </div>

        </form>
    </div>

</body>
</html>