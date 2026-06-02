<?php
session_start(); 
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

// เมื่อมีการกดปุ่ม "อัปเดตข้อมูล"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id']; 
    $product_code = $_POST['product_code']; 
    $product_name = $_POST['product_name'];
    $description = $_POST['description']; // 📍 รับค่ารายละเอียด
    $price = $_POST['price'];
    $sale_price = $_POST['sale_price'];
    
    $image = $_POST['image'];
    $image2 = $_POST['image2']; // 📍 รับค่ารูปที่ 2
    $image3 = $_POST['image3']; // 📍 รับค่ารูปที่ 3
    
    $stock = $_POST['stock'];
    $discount = $_POST['discount'];
    

    // เมื่อมีการกดปุ่ม "อัปเดตข้อมูล"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];  // 📍 รับ ID มาเพื่อหาตัวที่จะอัปเดต
    $product_code = $_POST['product_code']; 
    $product_name = $_POST['product_name'];
    $description = $_POST['description']; 
    $price = $_POST['price'];
    $sale_price = $_POST['sale_price'];
    $stock = $_POST['stock']; // 📍 รับค่าสต๊อก
    
    $image = $_POST['image'];
    $image2 = $_POST['image2']; 
    $image3 = $_POST['image3']; 
    
    $discount = $_POST['discount'];

    // 📍 ใช้ UPDATE เท่านั้น จะไม่เกิดการเบิ้ลสินค้าใหม่
    $sql = "UPDATE products 
            SET product_name = :product_name, 
                product_code = :product_code, 
                description = :description,
                price = :price, 
                sale_price = :sale_price, 
                image = :image, 
                image2 = :image2, 
                image3 = :image3, 
                discount = :discount,
                stock = :stock
            WHERE id = :id"; // 📍 ต้องมี WHERE id = :id เสมอ
            
    $stmt = $conn->prepare($sql);
    
    $stmt->execute([
        ':product_name' => $product_name,
        ':product_code' => $product_code,
        ':description' => $description,
        ':price' => $price,
        ':sale_price' => $sale_price,
        ':image' => $image,
        ':image2' => $image2,
        ':image3' => $image3,
        ':discount' => $discount,
        ':stock' => $stock,
        ':id' => $id
    ]);
    
    echo "<script>alert('อัปเดตข้อมูลสินค้าเรียบร้อยแล้ว!'); window.location.href='admin_products.php';</script>";
    exit();
}
    
    // บันทึกประวัติการแก้ไข (Log)
    $admin_name = $_SESSION['admin_username'];
    $log_detail = "อัปเดตข้อมูล - รหัส: $product_code | ชื่อ: $product_name | ราคาขาย: $price";
    
    $sql_log = "INSERT INTO product_logs (product_id, action_detail, admin_username) VALUES (:pid, :detail, :admin_name)";
    $stmt_log = $conn->prepare($sql_log);
    $stmt_log->execute([':pid' => $id, ':detail' => $log_detail, ':admin_name' => $admin_name]);

    echo "<script>alert('อัปเดตข้อมูลสินค้าเรียบร้อยแล้ว!'); window.location.href='admin_products.php';</script>";
    exit();
}

// ดึงข้อมูลเดิมมาแสดงในฟอร์ม
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        header("Location: admin_products.php");
        exit();
    }
} else {
    header("Location: admin_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_form_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; background: #f4f6f9;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 40px 20px;">
        
        <div class="admin-form-wrapper" style="border-top-color: #0066cc;"> <h2 class="form-header">
                <i class="fas fa-edit" style="color: #0066cc;"></i> แก้ไขข้อมูลสินค้า
            </h2>

            <div style="text-align: center; margin-bottom: 20px;">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="รูปสินค้า" style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 2px solid #eee; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            </div>

            <form action="edit_product.php" method="POST">
                
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>รหัสสินค้า (Product Code)</label>
                        <input type="text" name="product_code" value="<?php echo isset($product['product_code']) ? htmlspecialchars($product['product_code']) : ''; ?>" placeholder="เช่น CAM-8K-001">
                    </div>

                    <div class="form-group" style="flex: 2;">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="product_name" required value="<?php echo htmlspecialchars($product['product_name']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>รายละเอียดสินค้า (Description)</label>
                    <textarea name="description" rows="5" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; font-size: 15px; resize: vertical;" required><?php echo isset($product['description']) ? htmlspecialchars($product['description']) : ''; ?></textarea>
                </div>
                
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>ราคาขาย (บาท)</label>
                        <input type="number" name="price" required value="<?php echo $product['price']; ?>">
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label>ราคาเต็มก่อนลด (sale_price)</label>
                        <input type="number" name="sale_price" value="<?php echo $product['sale_price']; ?>">
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label>ป้ายส่วนลด (ถ้ามี)</label>
                        <input type="text" name="discount" value="<?php echo htmlspecialchars($product['discount']); ?>">
                    </div>
                </div>

                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #eee; margin-bottom: 20px;">
                    <h4 style="margin-top: 0; color: #0066cc;">ภาพประกอบสินค้า (ลิงก์ URL)</h4>
                    <div class="form-group">
                        <label>รูปภาพหลัก (ปก) *</label>
                        <input type="text" name="image" required value="<?php echo htmlspecialchars($product['image']); ?>">
                    </div>
                    
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>รูปภาพที่ 2 (เว้นว่างได้)</label>
                            <input type="text" name="image2" value="<?php echo isset($product['image2']) ? htmlspecialchars($product['image2']) : ''; ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>รูปภาพที่ 3 (เว้นว่างได้)</label>
                            <input type="text" name="image3" value="<?php echo isset($product['image3']) ? htmlspecialchars($product['image3']) : ''; ?>">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-save" style="background: #0066cc; color: #ffffff;"><i class="fas fa-save"></i> อัปเดตข้อมูล</button>
                    <a href="admin_products.php" class="btn-cancel"><i class="fas fa-times" style="margin-right: 5px;"></i> ยกเลิก</a>
                </div>

            </form>
        </div>

    </div>

</body>
</html>