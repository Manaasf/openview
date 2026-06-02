<?php
session_start(); 
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

// ==========================================
// 1. ส่วนบันทึกข้อมูล (ทำงานเมื่อกดปุ่ม Submit)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? ''; // ถ้ารับค่า id มาแสดงว่าเป็นการแก้ไข
    $product_code = $_POST['product_code']; 
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $sale_price = $_POST['sale_price'];
    $stock = $_POST['stock'];
    $discount = $_POST['discount'];
    $image = $_POST['image'];
    $image2 = $_POST['image2'];
    $image3 = $_POST['image3'];

    if (!empty($id)) {
        // 📍 1. ดึงข้อมูลเก่าออกมาก่อนเพื่อเปรียบเทียบ
        $stmt_old = $conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt_old->execute([':id' => $id]);
        $old_data = $stmt_old->fetch(PDO::FETCH_ASSOC);

        // 📍 2. เช็คว่ามีอะไรถูกแก้บ้าง
        $changes = [];
        if ($old_data['product_code'] != $product_code) $changes[] = "รหัส ($old_data[product_code] ➔ $product_code)";
        if ($old_data['product_name'] != $product_name) $changes[] = "ชื่อสินค้า";
        if ($old_data['price'] != $price) $changes[] = "ราคาขาย ($old_data[price] ➔ $price)";
        if ($old_data['sale_price'] != $sale_price) $changes[] = "ราคาเต็ม ($old_data[sale_price] ➔ $sale_price)";
        if ($old_data['stock'] != $stock) $changes[] = "สต๊อก ($old_data[stock] ➔ $stock)";
        if ($old_data['discount'] != $discount) $changes[] = "ส่วนลด ($old_data[discount] ➔ $discount)";
        if ($old_data['description'] != $description) $changes[] = "รายละเอียดสินค้า";
        if ($old_data['image'] != $image || $old_data['image2'] != $image2 || $old_data['image3'] != $image3) $changes[] = "รูปภาพประกอบ";

        // 📍 3. สร้างข้อความประวัติ
        if (count($changes) > 0) {
            $log_detail = "อัปเดต: " . implode(' | ', $changes);
        } else {
            $log_detail = "ตรวจสอบข้อมูล (ไม่มีการเปลี่ยนแปลง)";
        }

        // ✏️ 4. อัปเดตข้อมูลลงฐานข้อมูลตามปกติ
        $sql = "UPDATE products SET product_name=:product_name, product_code=:product_code, description=:description, price=:price, sale_price=:sale_price, stock=:stock, image=:image, image2=:image2, image3=:image3, discount=:discount WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':product_name'=>$product_name, ':product_code'=>$product_code, ':description'=>$description, ':price'=>$price, ':sale_price'=>$sale_price, ':stock'=>$stock, ':image'=>$image, ':image2'=>$image2, ':image3'=>$image3, ':discount'=>$discount, ':id'=>$id]);
        
        // 📍 5. บันทึก Log เข้าตารางประวัติ
        $stmt_log = $conn->prepare("INSERT INTO product_logs (product_id, action_detail, admin_username) VALUES (:pid, :detail, :admin_name)");
        $stmt_log->execute([':pid'=>$id, ':detail'=>$log_detail, ':admin_name'=>$_SESSION['admin_username']]);
        
        echo "<script>alert('อัปเดตข้อมูลสินค้าเรียบร้อยแล้ว!'); window.location.href='admin_products.php';</script>";
    } 
    
    else {
        // ➕ โหมดเพิ่มสินค้าใหม่: ใช้คำสั่ง INSERT
        $sql = "INSERT INTO products (product_code, product_name, description, price, sale_price, stock, image, image2, image3, discount) VALUES (:product_code, :product_name, :description, :price, :sale_price, :stock, :image, :image2, :image3, :discount)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':product_code'=>$product_code, ':product_name'=>$product_name, ':description'=>$description, ':price'=>$price, ':sale_price'=>$sale_price, ':stock'=>$stock, ':image'=>$image, ':image2'=>$image2, ':image3'=>$image3, ':discount'=>$discount]);
        
        echo "<script>alert('เพิ่มสินค้าใหม่เรียบร้อยแล้ว!'); window.location.href='admin_products.php';</script>";
    }
    exit();
}

// ==========================================
// 2. ส่วนเตรียมข้อมูลแสดงผลในฟอร์ม (GET)
// ==========================================
$mode = 'add'; // ค่าเริ่มต้นเป็นโหมดเพิ่ม
$product = [
    'id' => '', 'product_code' => '', 'product_name' => '', 'description' => '', 
    'price' => '', 'sale_price' => '', 'stock' => '', 'discount' => '', 
    'image' => '', 'image2' => '', 'image3' => ''
];

if (isset($_GET['id'])) {
    // ถ้ามี URL ?id=... ให้เปลี่ยนเป็นโหมดแก้ไข และดึงข้อมูลมาเติม
    $mode = 'edit';
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
    $fetched_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched_data) {
        $product = $fetched_data; // เอาข้อมูลมาทับค่าว่าง
    } else {
        header("Location: admin_products.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo $mode == 'edit' ? 'แก้ไขสินค้า' : 'เพิ่มสินค้าใหม่'; ?> - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_form_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; background: #f4f6f9;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 40px 20px;">
        
        <div class="admin-form-wrapper" style="border-top-color: <?php echo $mode == 'edit' ? '#ffc107' : '#28a745'; ?>;">
            
            <h2 class="form-header">
                <?php if ($mode == 'edit'): ?>
                    <i class="fas fa-edit" style="color: #ffc107;"></i> แก้ไขข้อมูลสินค้า
                <?php else: ?>
                    <i class="fas fa-plus-circle" style="color: #28a745;"></i> เพิ่มสินค้าใหม่
                <?php endif; ?>
            </h2>

            <?php if ($mode == 'edit' && !empty($product['image'])): ?>
            <div style="text-align: center; margin-bottom: 20px;">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 2px solid #eee;">
            </div>
            <?php endif; ?>

            <form action="product_form.php" method="POST">
                
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
                
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>รหัสสินค้า (Product Code)</label>
                        <input type="text" name="product_code" value="<?php echo htmlspecialchars($product['product_code']); ?>" placeholder="เช่น CAM-8K-001">
                    </div>
                    <div class="form-group" style="flex: 2;">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="product_name" required value="<?php echo htmlspecialchars($product['product_name']); ?>" placeholder="เช่น กล้องวงจรปิด">
                    </div>
                </div>

                <div class="form-group">
                    <label>รายละเอียดสินค้า (Description)</label>
                    <textarea name="description" rows="5" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-family: inherit; font-size: 15px; resize: vertical;" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>ราคาขาย (บาท)</label>
                        <input type="number" name="price" required value="<?php echo htmlspecialchars($product['price']); ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>ราคาเต็ม (ก่อนลด)</label>
                        <input type="number" name="sale_price" value="<?php echo htmlspecialchars($product['sale_price']); ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>จำนวนสต๊อก *</label>
                        <input type="number" name="stock" required value="<?php echo htmlspecialchars($product['stock']); ?>" style="border-color: #0066cc;">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>ป้ายส่วนลด</label>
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
                            <input type="text" name="image2" value="<?php echo htmlspecialchars($product['image2']); ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>รูปภาพที่ 3 (เว้นว่างได้)</label>
                            <input type="text" name="image3" value="<?php echo htmlspecialchars($product['image3']); ?>">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <?php if ($mode == 'edit'): ?>
                        <button type="submit" class="btn-save" style="background: #ffc107; color: #333;"><i class="fas fa-save"></i> อัปเดตข้อมูล</button>
                    <?php else: ?>
                        <button type="submit" class="btn-save" style="background: #28a745; color: #fff;"><i class="fas fa-plus"></i> บันทึกสินค้าใหม่</button>
                    <?php endif; ?>
                    <a href="admin_products.php" class="btn-cancel"><i class="fas fa-times" style="margin-right: 5px;"></i> ยกเลิก</a>
                </div>

            </form>
        </div>

    </div>

</body>
</html>