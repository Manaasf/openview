<?php
session_start(); 
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
include 'connect.php';

//  เมื่อมีการกดปุ่ม "อัปเดตข้อมูล" (ส่งแบบ POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id']; 
    $name = $_POST['name'];
    $price = $_POST['price'];
    $sale_price = $_POST['sale_price'];
    $image = $_POST['image'];
    $discount = $_POST['discount'];

    // คำสั่ง SQL สำหรับ "อัปเดต" ข้อมูลทับของเดิม
    $sql = "UPDATE products SET name = :name, price = :price, sale_price = :sale_price, image = :image, discount = :discount WHERE id = :id";
    $stmt = $conn->prepare($sql);
    
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':sale_price', $sale_price);
    $stmt->bindParam(':image', $image);
    $stmt->bindParam(':discount', $discount);
    $stmt->bindParam(':id', $id);
    
    // บันทึกประวัติ (จะทำงานเฉพาะตอนกดปุ่ม "อัปเดตข้อมูล" เท่านั้น)
    if ($stmt->execute()) {
        // ดึงชื่อแอดมินจาก Session
        $admin_name = $_SESSION['admin_username'];
        $log_detail = "อัปเดตข้อมูล - ชื่อ: $name | ราคาขาย: $price | ราคาเต็ม: $sale_price | ส่วนลด: $discount | รูปลิงก์: $image";
        
        // เพิ่มช่อง admin_username 
        $sql_log = "INSERT INTO product_logs (product_id, action_detail, admin_username) VALUES (:pid, :detail, :admin_name)";
        $stmt_log = $conn->prepare($sql_log);
        $stmt_log->execute([':pid' => $id, ':detail' => $log_detail, ':admin_name' => $admin_name]);

        header("Location: admin.php");
        exit();
    }
    else {
        echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูล";
    }
}

// ตอนที่เพิ่งกดเข้ามาหน้านี้ (ส่งแบบ GET) ต้องดึงข้อมูลเก่ามาโชว์ก่อน
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // ถ้าหาไม่เจอให้เด้งกลับ
    if (!$product) {
        header("Location: admin.php");
        exit();
    }
} else {
    // ถ้าไม่มีการส่ง ID มา ให้เด้งกลับไปหน้าแอดมิน
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า - OPEN VIEW</title>
    <link rel="stylesheet" href="product_style.css">
</head>
<body>

    <div class="form-container">
        <h2>✏️ แก้ไขข้อมูลสินค้า</h2>
        
        <img src="<?php echo $product['image']; ?>" class="preview-img" alt="รูปสินค้า">

        <form action="edit_product.php" method="POST">
            
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            
            <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" name="name" required value="<?php echo $product['name']; ?>">
            </div>
            
            <div class="form-group">
                <label>ราคาขาย (บาท)</label>
                <input type="number" name="price" required value="<?php echo $product['price']; ?>">
            </div>
            
            <div class="form-group">
                <label>ราคาเต็มก่อนลด (sale_price)</label>
                <input type="number" name="sale_price" value="<?php echo $product['sale_price']; ?>">
            </div>
            
            <div class="form-group">
                <label>ลิงก์รูปภาพ (URL)</label>
                <input type="text" name="image" required value="<?php echo $product['image']; ?>">
            </div>
            
            <div class="form-group">
                <label>ป้ายส่วนลด (ถ้ามี)</label>
                <input type="text" name="discount" value="<?php echo $product['discount']; ?>">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-save">💾 อัปเดตข้อมูล</button>
                <a href="admin.php" class="btn-cancel">❌ ยกเลิก</a>
            </div>

        </form>
    </div>

</body>
</html>