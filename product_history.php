<?php
include 'connect.php';

// รับ ID สินค้าจาก URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // ดึงชื่อสินค้ามาโชว์เป็นหัวข้อ
    $stmt_name = $conn->prepare("SELECT name FROM products WHERE id = :id");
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
    <title>ประวัติการแก้ไข - OPEN VIEW</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <div class="container">
        <a href="admin.php" class="btn-back">⬅️ กลับหน้าจัดการสินค้า</a>
        
        <h2>🕒 ประวัติการแก้ไข: <?php echo $product ? $product['name'] : 'ไม่พบชื่อสินค้า'; ?></h2>

        <table>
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
                        <td><?php echo date("d/m/Y H:i", strtotime($log['edit_time'])); ?></td>
                        <td style="font-weight: bold; color: #004c99;"><?php echo $log['admin_username'] ? $log['admin_username'] : 'ไม่ระบุ'; ?></td>
                        <td><?php echo $log['action_detail']; ?></td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="2" style="text-align:center; color:#999;">ยังไม่มีประวัติการแก้ไขข้อมูล</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>