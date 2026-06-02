<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login_user.php");
    exit();
}
include 'connect.php';

if (!isset($_GET['id'])) {
    header("Location: my_orders.php");
    exit();
}

$order_no = $_GET['id']; // รับรหัสบิลมา (เช่น ORD-260601-0001)
$fullname = $_SESSION['user_fullname']; // ชื่อลูกค้าที่กำลังล็อกอิน

// 1. ดึงข้อมูลหัวบิล (ต้องตรงกับชื่อลูกค้าด้วย ป้องกันการแอบดูบิลคนอื่น)
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE order_no = :order_no AND fullname = :fullname");
$stmt_order->execute([':order_no' => $order_no, ':fullname' => $fullname]);
$order = $stmt_order->fetch(PDO::FETCH_ASSOC);

// ถ้าหาบิลไม่เจอ หรือไม่ใช่บิลของตัวเอง ให้เด้งกลับ
if (!$order) {
    echo "<script>alert('ไม่พบข้อมูลคำสั่งซื้อ หรือคุณไม่มีสิทธิ์เข้าถึงบิลนี้ครับ'); window.location.href='my_orders.php';</script>";
    exit();
}

$order_id = $order['order_id'];

// 2. ดึงรายการสินค้าในบิลนี้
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
    <title>ใบเสร็จรับเงิน #<?php echo htmlspecialchars($order['order_no']); ?> - OPEN VIEW</title>
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="receipt_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include 'navbar.php'; ?>

    <div class="receipt-container">
        
        <div class="receipt-header">
            <div class="receipt-title">
                <h2>ใบรายละเอียดคำสั่งซื้อ</h2>
                <p>หมายเลข: <strong style="color: #0066cc;">#<?php echo htmlspecialchars($order['order_no']); ?></strong></p>
                <p>วันที่สั่งซื้อ: <?php echo date("d/m/Y H:i", strtotime($order['order_date'])); ?></p>
            </div>
            <div class="receipt-status">
                <p style="margin: 0; font-size: 14px; color: #666;">สถานะปัจจุบัน</p>
                <?php 
                if ($order['status'] == 'Pending') echo '<span style="background: #fff3cd; color: #856404; padding: 5px 15px; border-radius: 20px; font-weight: bold; display: inline-block; margin-top: 5px;">⏳ รอตรวจสอบ</span>';
                elseif ($order['status'] == 'Completed') echo '<span style="background: #d4edda; color: #155724; padding: 5px 15px; border-radius: 20px; font-weight: bold; display: inline-block; margin-top: 5px;">✅ จัดส่งสำเร็จ</span>';
                else echo '<span style="background: #f8d7da; color: #721c24; padding: 5px 15px; border-radius: 20px; font-weight: bold; display: inline-block; margin-top: 5px;">❌ ยกเลิกคำสั่งซื้อ</span>';
                ?>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <h4 style="margin: 0 0 10px 0; color: #333;"><i class="fas fa-map-marker-alt" style="color: #dc3545;"></i> ข้อมูลการจัดส่ง</h4>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #eee; color: #555; line-height: 1.6;">
                <strong>ผู้รับ:</strong> <?php echo htmlspecialchars($order['fullname']); ?><br>
                <strong>ที่อยู่:</strong> <?php echo nl2br(htmlspecialchars($order['address'] ?? 'ไม่มีข้อมูลที่อยู่')); ?>
                
                <?php if (!empty($order['tracking_number'])): ?>
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed #ccc;">
                        <strong><i class="fas fa-truck" style="color: #0066cc;"></i> เลขพัสดุสำหรับการติดตาม:</strong><br>
                        <span style="color: #0066cc; font-size: 20px; font-weight: bold; letter-spacing: 1px;">
                            <?php echo htmlspecialchars($order['tracking_number']); ?>
                        </span>
                        <p style="margin: 5px 0 0 0; font-size: 12px; color: #888;">*ท่านสามารถนำเลขพัสดุนี้ไปเช็คสถานะกับเว็บไซต์ของบริษัทขนส่งได้ (ข้อมูลอาจใช้เวลาอัปเดต 1-2 วัน)</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <h4 style="margin: 0 0 10px 0; color: #333;"><i class="fas fa-box" style="color: #17a2b8;"></i> รายการสินค้า</h4>
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>ชื่อสินค้า</th>
                    <th>ราคา/หน่วย</th>
                    <th style="text-align: center;">จำนวน</th>
                    <th style="text-align: right;">รวมเป็นเงิน</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: bold;"><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td>฿<?php echo number_format($item['price'], 2); ?></td>
                    <td style="text-align: center;"><?php echo $item['qty']; ?></td>
                    <td style="text-align: right; font-weight: bold; color: #dc3545;">
                        ฿<?php echo number_format($item['price'] * $item['qty'], 2); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="summary-box">
            <h3 style="margin: 0; color: #333;">ยอดชำระเงินรวมสุทธิ: <span style="color: #0066cc; font-size: 28px;">฿<?php echo number_format($order['total_amount'], 2); ?></span></h3>
        </div>

        <a href="my_orders.php" class="btn-back"><i class="fas fa-arrow-left"></i> กลับไปหน้าประวัติการสั่งซื้อ</a>
    </div>

</body>
</html>