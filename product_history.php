<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // ดึงชื่อสินค้ามาโชว์เป็นหัวข้อ
    $stmt_name = $conn->prepare("SELECT product_name FROM products WHERE id = :id");
    $stmt_name->execute([':id' => $product_id]);
    $product = $stmt_name->fetch(PDO::FETCH_ASSOC);

    // ดึงประวัติการแก้ไขของสินค้านี้ทั้งหมด (เรียงจากล่าสุดลงไป)
    $stmt_logs = $conn->prepare("SELECT * FROM product_logs WHERE product_id = :id ORDER BY edit_time DESC");
    $stmt_logs->execute([':id' => $product_id]);
    $logs = $stmt_logs->fetchAll(PDO::FETCH_ASSOC);
} else {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการแก้ไข - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_form_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .history-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .history-table th, .history-table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .history-table th { background-color: #f8f9fa; color: #333; }
        .history-table tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; background: #f4f6f9;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 40px 20px;">
        
        <div class="admin-form-wrapper" style="border-top-color: #17a2b8; max-width: 900px;"> <h2 class="form-header">
                <i class="fas fa-clock" style="color: #17a2b8;"></i> ประวัติการแก้ไข
            </h2>

            <p style="font-size: 18px; color: #004c99; font-weight: bold;">
                รายการ: <?php echo $product ? htmlspecialchars($product['product_name']) : 'ไม่พบชื่อสินค้า'; ?>
            </p>

            <table class="history-table">
                <thead>
                    <tr>
                        <th>วัน-เวลา ที่แก้ไข</th>
                        <th>ผู้ทำรายการ</th> 
                        <th>รายละเอียดการเปลี่ยนแปลง</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0) { ?>
                        <?php foreach ($logs as $log) { ?>
                        <tr>
                            <td style="color: #666;"><?php echo date("d/m/Y H:i", strtotime($log['edit_time'])); ?></td>
                            <td style="font-weight: bold; color: #17a2b8;"><?php echo htmlspecialchars($log['admin_username'] ? $log['admin_username'] : 'ไม่ระบุ'); ?></td>
                            <td style="font-size: 14px;"><?php echo htmlspecialchars($log['action_detail']); ?></td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="3" style="text-align:center; padding: 30px; color:#999;">ยังไม่มีประวัติการแก้ไขข้อมูล</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div style="margin-top: 30px;">
                <a href="admin_products.php" class="btn-cancel"><i class="fas fa-arrow-left" style="margin-right: 5px;"></i> กลับหน้าจัดการสินค้า</a>
            </div>

        </div>

    </div>

</body>
</html>