<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

// ดึงข้อมูลสินค้าทั้งหมดมาแสดง
$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสินค้า - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_product_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; padding: 0; background: #f4f6f9;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 20px;">
        
        <div class="admin-product-container">
            
            <div class="header-bar">
                <h2 class="header-title"><i class="fas fa-box"></i> จัดการสินค้า (Admin Panel)</h2>
                <a href="product_form.php" class="btn-add"><i class="fas fa-plus"></i> เพิ่มสินค้าใหม่</a>
            </div>

            <table class="product-table">
                <thead>
                <tr>
                    <th style="width: 10%;">รูปภาพ</th>
                    <th style="width: 15%;">รหัสสินค้า (SKU)</th>
                    <th style="width: 25%;">ชื่อสินค้า</th>
                    <th style="width: 15%;">ราคาขาย</th>
                    <th style="width: 10%;">สต๊อก (ชิ้น)</th> <th style="width: 25%;">จัดการ</th>
                </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $item): ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="product" class="product-img">
                            </td>
                            <td style="font-weight: bold; color: #0066cc;">
                                <?php echo isset($item['product_code']) ? htmlspecialchars($item['product_code']) : '-'; ?>
                            </td>
                            <td style="font-weight: bold;">
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </td>
                            <td style="color: #dc3545; font-weight: bold;">
                                ฿<?php echo number_format($item['price'], 2); ?>
                            </td>
                            <td style="font-weight: bold; color: <?php echo ($item['stock'] <= 5) ? '#dc3545' : '#28a745'; ?>;">
                                <?php echo $item['stock']; ?>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="product_form.php?id=<?php echo $item['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> แก้ไข</a>
                                    <a href="product_history.php?id=<?php echo $item['id']; ?>" class="btn-history"><i class="fas fa-clock"></i> ประวัติ</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                <h3>📭 ยังไม่มีสินค้าในคลังครับ</h3>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>