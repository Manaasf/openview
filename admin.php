<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

try {
    // 1. หาจำนวน "คำสั่งซื้อรอดำเนินการ"
    $stmt = $conn->query("SELECT COUNT(*) as pending_count FROM orders WHERE status = 'Pending'");
    $pending_orders = $stmt->fetch()['pending_count'];

    // 2. หาจำนวน "คำสั่งซื้อทั้งหมด"
    $stmt = $conn->query("SELECT COUNT(*) as total_count FROM orders");
    $total_orders = $stmt->fetch()['total_count'];

    // 3. หายอดรายได้รวม (เอาเฉพาะบิลที่จัดส่งสำเร็จแล้ว)
    $stmt = $conn->query("SELECT SUM(total_amount) as total_revenue FROM orders WHERE status = 'Completed'");
    $total_revenue = $stmt->fetch()['total_revenue'];
    $total_revenue = $total_revenue ? $total_revenue : 0; // ถ้ายังไม่มีรายได้ให้เป็น 0

    // 4. หาจำนวน "สินค้าในระบบทั้งหมด"
    $stmt = $conn->query("SELECT COUNT(*) as product_count FROM products");
    $total_products = $stmt->fetch()['product_count'];

} catch (PDOException $e) {
    echo "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content">

    <div class="main-content">
        
        <div class="topbar">
            <h2 style="margin: 0; color: #2c3e50;">📊 Dashboard Overview</h2>
            <div style="font-weight: bold; color: #0066cc;">
                👋 ยินดีต้อนรับ, แอดมิน <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
            </div>
        </div>

        <div class="dashboard-container">
            
            <div class="card-grid">
                
                <div class="stat-card warning">
                    <div class="stat-title">การจอง/สั่งซื้อ รอดำเนินการ</div>
                    <div class="stat-number"><?php echo $pending_orders; ?></div>
                    <div style="font-size: 12px; color: #f39c12;"><i class="fas fa-clock"></i> บิลที่ต้องรีบตรวจสอบ</div>
                </div>

                <div class="stat-card success">
                    <div class="stat-title">รายได้รวม (บาท)</div>
                    <div class="stat-number">฿<?php echo number_format($total_revenue, 2); ?></div>
                    <div style="font-size: 12px; color: #2ecc71;"><i class="fas fa-check-circle"></i> เฉพาะบิลที่จัดส่งแล้ว</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">คำสั่งซื้อทั้งหมด</div>
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                    <div style="font-size: 12px; color: #7f8c8d;"><i class="fas fa-list"></i> ออเดอร์ทั้งหมดในระบบ</div>
                </div>

                <div class="stat-card">
                    <div class="stat-title">จำนวนสินค้าในระบบ</div>
                    <div class="stat-number"><?php echo $total_products; ?></div>
                    <div style="font-size: 12px; color: #7f8c8d;"><i class="fas fa-boxes"></i> รายการสินค้าที่วางขาย</div>
                </div>

            </div>

            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <h3 style="margin-top: 0;">💡 คำแนะนำสำหรับผู้ดูแลระบบ</h3>
                <p style="color: #666;">คุณสามารถคลิกที่เมนูด้านซ้ายเพื่อเข้าไปจัดการ <strong>คำสั่งซื้อ</strong> หรือเพิ่ม/ลด <strong>คลังสินค้า</strong> </p>
            </div>

        </div>
    </div>

</body>
</html>