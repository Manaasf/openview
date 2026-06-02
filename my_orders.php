<?php
session_start();
// ถ้ายังไม่ล็อกอิน ให้เด้งไปหน้าล็อกอิน
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login_user.php");
    exit();
}

include 'connect.php';

// ดึงบิลเฉพาะของลูกค้าคนนี้ (ใช้ fullname ในการอ้างอิง)
$fullname = $_SESSION['user_fullname'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE fullname = :fullname ORDER BY order_date DESC");
$stmt->execute([':fullname' => $fullname]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการสั่งซื้อ - OPEN VIEW</title>
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="my_orders_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include 'navbar.php'; ?>

    <div class="my-orders-container">
        <h2 style="color: #004c99; margin-top: 0;"><i class="fas fa-box-open"></i> ประวัติการสั่งซื้อของฉัน</h2>
        <p style="color: #666;">คุณสามารถตรวจสอบสถานะการจัดส่งได้จากหน้านี้</p>

        <table class="my-orders-table">
            <thead>
                <tr>
                    <th>รหัสคำสั่งซื้อ</th>
                    <th>วันที่สั่งซื้อ</th>
                    <th>ยอดชำระเงิน</th>
                    <th>สถานะ</th>
                    <th>รายละเอียด</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="font-weight: bold; color: #0066cc;">#<?php echo htmlspecialchars($order['order_no']); ?></td>
                        <td style="color: #555;"><?php echo date("d/m/Y H:i", strtotime($order['order_date'])); ?></td>
                        <td style="font-weight: bold; color: #dc3545;">฿<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <?php 
                            if ($order['status'] == 'Pending') echo '<span class="badge badge-pending">⏳ รอตรวจสอบ</span>';
                            elseif ($order['status'] == 'Completed') echo '<span class="badge badge-completed">✅ จัดส่งสำเร็จ</span>';
                            else echo '<span class="badge badge-cancelled">❌ ยกเลิก</span>';
                            ?>
                        </td>
                        <td>
                            <a href="my_order_detail.php?id=<?php echo urlencode($order['order_no']); ?>" class="btn-detail">ดูใบเสร็จ</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                            <i class="fas fa-shopping-bag" style="font-size: 40px; margin-bottom: 15px;"></i>
                            <h3>คุณยังไม่มีประวัติการสั่งซื้อสินค้า</h3>
                            <a href="all_products.php" style="display: inline-block; margin-top: 10px; padding: 10px 20px; background: #0066cc; color: white; text-decoration: none; border-radius: 5px;">ไปเลือกซื้อสินค้ากันเลย</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>