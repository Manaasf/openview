<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include 'connect.php';

// เช็คว่ามีการส่งรหัสบิลมาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: admin_orders.php");
    exit();
}
$order_id = $_GET['id'];

// ==========================================
//  ระบบอัปเดตสถานะบิล (ทำงานเมื่อกดปุ่มบันทึก)
// ==========================================
if (isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $tracking_number = $_POST['tracking_number']; // 📍 รับค่าเลขพัสดุ
    
    // 📍 อัปเดตทั้งสถานะและเลขพัสดุลงฐานข้อมูล
    $stmt_update = $conn->prepare("UPDATE orders SET status = :status, tracking_number = :tracking WHERE order_id = :id");
    if ($stmt_update->execute([':status' => $new_status, ':tracking' => $tracking_number, ':id' => $order_id])) {
        echo "<script>alert('อัปเดตสถานะและเลขพัสดุเรียบร้อยแล้ว!'); window.location.href='admin_order_detail.php?id=$order_id';</script>";
        exit();
    }
}

// ==========================================
//  ดึงข้อมูล "หัวบิล" (ข้อมูลลูกค้า)
// ==========================================
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE order_id = :id");
$stmt_order->execute([':id' => $order_id]);
$order = $stmt_order->fetch(PDO::FETCH_ASSOC);

// ==========================================
//  ดึงข้อมูล "รายการสินค้าในบิล" (ใช้ LEFT JOIN เพื่อดึงรูปภาพจากตาราง products มาด้วย)
// ==========================================
$sql_items = "SELECT od.*, p.image 
              FROM order_details od 
              LEFT JOIN products p ON od.product_id = p.id 
              WHERE od.order_id = :id";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->execute([':id' => $order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดบิล #<?php echo htmlspecialchars($order['order_no']); ?></title>
    <link rel="stylesheet" href="admin_order_detail_style.css?v=<?php echo time(); ?>">
</head>
<body>

    <div class="admin-container">
        <a href="admin_orders.php" class="btn-back">⬅️ กลับหน้ารายการสั่งซื้อ</a>

        <div class="info-card">
            <div>
                <h2 style="margin-top: 0; color: #004c99;">บิลเลขที่: #<?php echo htmlspecialchars($order['order_no']); ?></h2>
                <p><strong>ชื่อลูกค้า:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>
                
                <p><strong>ที่อยู่จัดส่ง:</strong> <span style="color: #000000; padding: 5px 10px; display: inline-block; margin-top: 5px"><?php echo nl2br(htmlspecialchars($order['address'] ?? 'ไม่มีข้อมูลที่อยู่')); ?></span></p>
                
                <p><strong>วัน-เวลา ที่สั่งซื้อ:</strong> <?php echo date("d/m/Y H:i", strtotime($order['order_date'])); ?></p>
                <p><strong>ยอดชำระเงินรวม:</strong> <span style="color: #dc3545; font-size: 20px; font-weight: bold;">฿<?php echo number_format($order['total_amount'], 2); ?></span></p>
            </div>

            <div class="status-form">
                <p style="margin-top: 0; font-weight: bold;">อัปเดตสถานะคำสั่งซื้อ:</p>
                <form action="" method="POST">
                    <select name="status" class="status-select" style="width: 100%; margin-bottom: 10px;">
                        <option value="Pending" <?php if($order['status'] == 'Pending') echo 'selected'; ?>>⏳ รอตรวจสอบ</option>
                        <option value="Completed" <?php if($order['status'] == 'Completed') echo 'selected'; ?>>✅ จัดส่งสำเร็จ</option>
                        <option value="Cancelled" <?php if($order['status'] == 'Cancelled') echo 'selected'; ?>>❌ ยกเลิก</option>
                    </select>
                    
                    <input type="text" name="tracking_number" placeholder="เลขพัสดุ (เช่น TH123456789)" value="<?php echo htmlspecialchars($order['tracking_number'] ?? ''); ?>" style="width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box;">
                    
                    <button type="submit" name="update_status" class="btn-update" style="width: 100%;">บันทึกข้อมูล</button>
                </form>
            </div>
        </div>

        <div class="detail-card">
            <h3 style="margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;">📋 รายการสินค้าในบิลนี้</h3>
            
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>รูปภาพ</th>
                        <th>รหัสสินค้า (SKU)</th>
                        <th>ชื่อสินค้า</th>
                        <th>ราคา/หน่วย</th>
                        <th>จำนวน</th>
                        <th>รวมเป็นเงิน</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc;">
                            <?php else: ?>
                                <span style="color: #999;">ไม่มีรูป</span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="font-weight: bold; color: #0066cc;">
                            <?php echo htmlspecialchars($item['product_code']); ?>
                        </td>
                        
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td>฿<?php echo number_format($item['price'], 2); ?></td>
                        <td style="text-align: center; font-weight: bold;"><?php echo $item['qty']; ?></td>
                        <td style="color: #dc3545; font-weight: bold;">
                            ฿<?php echo number_format($item['price'] * $item['qty'], 2); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>