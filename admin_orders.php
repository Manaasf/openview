<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

$stmt = $conn->prepare("SELECT * FROM orders ORDER BY order_date DESC");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการคำสั่งซื้อ - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_orders_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; padding: 0;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 20px;">
        
        <div class="admin-container" style="max-width: 100%; margin: 0;">
            
            <div class="header-bar">
                <h2 class="header-title">📦 ระบบจัดการคำสั่งซื้อ (Orders Management)</h2>
                </div>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>รหัสบิล</th>
                        <th>วัน-เวลาที่สั่งซื้อ</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ยอดรวม</th>
                        <th>สถานะ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td style="font-weight: bold; color: #004c99;">#<?php echo htmlspecialchars($order['order_no']); ?></td>
                            <td style="color: #666;"><?php echo date("d/m/Y H:i", strtotime($order['order_date'])); ?></td>
                            <td style="font-weight: bold;"><?php echo htmlspecialchars($order['fullname']); ?></td>
                            <td style="font-weight: bold; color: #dc3545;">฿<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <?php 
                                if ($order['status'] == 'Pending') echo '<span class="status-badge status-pending">⏳ รอตรวจสอบ</span>';
                                elseif ($order['status'] == 'Completed') echo '<span class="status-badge status-completed">✅ จัดส่งสำเร็จ</span>';
                                else echo '<span class="status-badge status-cancelled">❌ ยกเลิก</span>';
                                ?>
                            </td>
                            <td>
                                <a href="admin_order_detail.php?id=<?php echo $order['order_id']; ?>" class="btn-view">🔍 ดูรายละเอียด</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                <h3>📭 ยังไม่มีคำสั่งซื้อเข้ามาในระบบครับ</h3>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>