<?php 
// 1. ดึงไฟล์เชื่อมต่อฐานข้อมูลมาใช้
include 'connect.php'; 
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการหลังบ้าน - OPEN VIEW</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <div class="admin-container">
        
        <div class="header-top">
            <h2>⚙️ จัดการสินค้า (Admin Panel)</h2>
            <a href="logout.php" class="btn btn-logout">🚪 ออกจากระบบ</a>
        </div>

        <a href="add_product.php" class="btn btn-add">+ เพิ่มสินค้าใหม่</a>

        <table>
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>ชื่อสินค้า</th>
                    <th>ราคาขาย</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // 2. ดึงข้อมูลสินค้าทั้งหมดมาแสดง (เรียงจากล่าสุดไปเก่าสุด)
                $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
                $stmt->execute();
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // 3. วนลูปสร้างแถวในตาราง
                foreach ($products as $row) {
                ?>
                <tr>
                    <td><img src="<?php echo $row['image']; ?>" class="admin-img" alt=""></td>
                    <td><?php echo $row['name']; ?></td>
                    <td>฿<?php echo number_format($row['price']); ?></td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">แก้ไข</a>
                        <a href="product_history.php?id=<?php echo $row['id']; ?>" class="btn" style="background:#17a2b8; color:white;">🕒 ประวัติ</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>