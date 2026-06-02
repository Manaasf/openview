<?php
session_start(); 
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

// เมื่อมีการกดปุ่ม "เพิ่มสินค้า"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $product_code = $_POST['product_code'] ?? ''; 
    $product_name = $_POST['product_name'] ?? '';
    $description = $_POST['description'] ?? ''; // 📍 รับค่ารายละเอียดสินค้า
    $price = $_POST['price'] ?? 0;
    $sale_price = $_POST['sale_price'] ?? 0;
    
    $image = $_POST['image'] ?? '';
    $image2 = $_POST['image2'] ?? ''; // 📍 รับค่ารูปที่ 2
    $image3 = $_POST['image3'] ?? ''; // 📍 รับค่ารูปที่ 3
    
    $discount = $_POST['discount'] ?? '';
    $stock = $_POST['stock'] ?? 0; // 📍 รับค่าสต๊อก

// 📍 อัปเดต SQL
    $sql = "INSERT INTO products (product_code, product_name, description, price, sale_price, image, image2, image3, discount, stock) 
        VALUES (:product_code, :product_name, :description, :price, :sale_price, :image, :image2, :image3, :discount, :stock)";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
    ':product_code' => $product_code,
    ':product_name' => $product_name,
    ':description' => $description,
    ':price' => $price,
    ':sale_price' => $sale_price,
    ':image' => $image,
    ':image2' => $image2,
    ':image3' => $image3,
    ':discount' => $discount,
    ':stock' => $stock // 📍 ส่งค่าสต๊อกลง DB
    ]);

    try {
        // 📍 อัปเดตคำสั่ง SQL ให้บันทึก description, image2, image3 ลงฐานข้อมูลด้วย
        $sql = "INSERT INTO products (product_code, product_name, description, price, sale_price, image, image2, image3, discount) 
                VALUES (:product_code, :product_name, :description, :price, :sale_price, :image, :image2, :image3, :discount)";
        $stmt = $conn->prepare($sql);
        
        $stmt->execute([
            ':product_code' => $product_code,
            ':product_name' => $product_name,
            ':description' => $description,
            ':price' => $price,
            ':sale_price' => $sale_price,
            ':image' => $image,
            ':image2' => $image2,
            ':image3' => $image3,
            ':discount' => $discount
        ]);
        
        echo "<script>alert('เพิ่มสินค้าใหม่เรียบร้อยแล้ว!'); window.location.href='admin_products.php';</script>";
        exit();
        
    } catch (PDOException $e) {
        echo "<script>alert('เกิดข้อผิดพลาด: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้าใหม่ - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_form_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; background: #f4f6f9;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 40px 20px;">
        <div class="admin-form-wrapper">
            
            <h2 class="form-header">
                <i class="fas fa-plus-circle" style="color: #28a745;"></i> เพิ่มสินค้าใหม่
            </h2>

            <form action="add_product.php" method="POST">
                
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>รหัสสินค้า </label>
                        <input type="text" name="product_code" placeholder="เช่น CAM-8K-002" required>
                    </div>
                    <div class="form-group" style="flex: 2;">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="product_name" placeholder="เช่น กล้องวงจรปิด OPEN VIEW 8K" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>รายละเอียดสินค้า </label>
                    <textarea name="description" rows="5" placeholder="พิมพ์รายละเอียด สเปค หรือจุดเด่นของสินค้าที่นี่..." style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; font-size: 15px; resize: vertical;" required></textarea>
                </div>
                
                <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>ราคาขาย (บาท)</label>
                    <input type="number" name="price" placeholder="เช่น 1290" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>ราคาเต็มก่อนลด</label>
                    <input type="number" name="sale_price" placeholder="เช่น 1590">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>จำนวนสต๊อก *</label>
                    <input type="number" name="stock" placeholder="เช่น 50" required style="border-color: #0066cc;">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>ป้ายส่วนลด</label>
                    <input type="text" name="discount" placeholder="เช่น -20%">
                </div>
            </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #eee; margin-bottom: 20px;">
                    <h4 style="margin-top: 0; color: #0066cc;">ภาพประกอบสินค้า (ลิงก์ URL)</h4>
                    <div class="form-group">
                        <label>รูปภาพหลัก (ปก) *</label>
                        <input type="text" name="image" placeholder="เช่น uploads/cam_main.jpg" required>
                    </div>
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>รูปภาพที่ 2 (เว้นว่างได้)</label>
                            <input type="text" name="image2" placeholder="เช่น uploads/cam_side.jpg">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>รูปภาพที่ 3 (เว้นว่างได้)</label>
                            <input type="text" name="image3" placeholder="เช่น uploads/cam_back.jpg">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-save"><i class="fas fa-save"></i> บันทึกสินค้าใหม่</button>
                    <a href="admin_products.php" class="btn-cancel"><i class="fas fa-times" style="margin-right: 5px;"></i> ยกเลิก</a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>