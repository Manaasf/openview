<?php
session_start();
// เปลี่ยนมารับค่า order_no แทน order_id
if (!isset($_GET['order_no'])) {
    header("Location: index.php");
    exit();
}
$order_no = $_GET['order_no'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สั่งซื้อสำเร็จ - OPEN VIEW</title>
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="success_style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="success-box">
        <h2>สั่งซื้อสินค้าสำเร็จ</h2>
        <p>ขอบคุณที่ไว้วางใจเลือกซื้อสินค้ากับ OPEN VIEW</p>

        <div class="order-number">
            หมายเลขคำสั่งซื้อของคุณคือ: <span style="color: #0066cc;">#<?php echo htmlspecialchars($order_no); ?></span>
        </div>

        <p style="color: #666; font-size: 14px;">เจ้าหน้าที่จะทำการตรวจสอบและจัดส่งสินค้าให้ท่านโดยเร็วที่สุด</p>

        <a href="all_products.php" class="btn-home">เลือกซื้อสินค้าต่อ</a>
    </div>
</body>
</html>