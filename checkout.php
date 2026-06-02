<?php
// 📍 1. ต้องเปิด Session และเชื่อมฐานข้อมูลเป็นอันดับแรกสุดเสมอ!
session_start();
include 'connect.php';

// 📍 2. เช็คการล็อกอิน
if (!isset($_SESSION['user_logged_in'])) {
    echo "<script>alert('กรุณาเข้าสู่ระบบก่อนสั่งซื้อครับ'); window.location.href='login_user.php';</script>";
    exit();
}

$username = $_SESSION['user_username'];

// เช็คว่ามีของในตะกร้าไหม
if (empty($_SESSION['cart'])) {
    echo "<script>alert('ไม่มีสินค้าในตะกร้า!'); window.location.href='all_products.php';</script>";
    exit();
}

// 📍 3. ดึงที่อยู่ทั้งหมดของลูกค้าคนนี้มาเตรียมไว้แสดงผลใน HTML (เอาอันที่เป็นค่าเริ่มต้นขึ้นก่อน)
$stmt_addr = $conn->prepare("SELECT * FROM user_addresses WHERE username = :usr ORDER BY is_default DESC, id DESC");
$stmt_addr->execute([':usr' => $username]);
$addresses = $stmt_addr->fetchAll(PDO::FETCH_ASSOC);

// ==========================================
// 🚀 ส่วนนี้จะทำงานเมื่อลูกค้ากดปุ่ม "ยืนยันการสั่งซื้อ"
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $conn->beginTransaction();

        // คำนวณยอดรวม
        $total_amount = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total_amount += $item['price'] * $item['qty'];
        }
        
        $fullname = $_SESSION['user_fullname'];
        $final_shipping_address = "ไม่ได้ระบุที่อยู่"; // ค่าเริ่มต้นเผื่อเหนียว

        // 📍 4. ระบบจัดการที่อยู่อัจฉริยะ (ดึงของเก่า หรือ บันทึกของใหม่)
        if (!empty($_POST['selected_address_id'])) {
            // กรณีเลือกที่อยู่เดิมจาก Dropdown
            $addr_id = $_POST['selected_address_id'];
            $stmt_get_addr = $conn->prepare("SELECT * FROM user_addresses WHERE id = :id AND username = :usr");
            $stmt_get_addr->execute([':id' => $addr_id, ':usr' => $username]);
            $addr_row = $stmt_get_addr->fetch(PDO::FETCH_ASSOC);
            
            if ($addr_row) {
                $final_shipping_address = "ชื่อผู้รับ: " . $addr_row['recipient_name'] . " | โทร: " . $addr_row['phone'] . " | ที่อยู่: " . $addr_row['address_detail'];
            }
            
        } elseif (!empty($_POST['new_address_detail'])) {
            // กรณีลูกค้าใหม่เพิ่งกรอกฟอร์มเข้ามา
            $final_shipping_address = "ชื่อผู้รับ: " . $_POST['new_recipient'] . " | โทร: " . $_POST['new_phone'] . " | ที่อยู่: " . $_POST['new_address_detail'];
            
            // แอบบันทึกที่อยู่ใหม่นี้ลง "สมุดที่อยู่" ให้เป็นค่าเริ่มต้นเลย
            $stmt_save_new = $conn->prepare("INSERT INTO user_addresses (username, recipient_name, phone, address_detail, is_default) VALUES (?, ?, ?, ?, 1)");
            $stmt_save_new->execute([$username, $_POST['new_recipient'], $_POST['new_phone'], $_POST['new_address_detail']]);
        }

        // ==========================================
        // 📍 ระบบสร้างรหัสบิลอัตโนมัติ (รีเซ็ตทุกวัน)
        // ==========================================
        $date_prefix = date('ymd');
        $search_prefix = "ORD-" . $date_prefix . "-%";

        $stmt_check_no = $conn->prepare("SELECT order_no FROM orders WHERE order_no LIKE :search ORDER BY order_id DESC LIMIT 1");
        $stmt_check_no->execute([':search' => $search_prefix]);
        $last_order = $stmt_check_no->fetch(PDO::FETCH_ASSOC);

        if ($last_order && !empty($last_order['order_no'])) {
            $last_num = intval(substr($last_order['order_no'], -4));
            $new_num = $last_num + 1;
        } else {
            $new_num = 1;
        }

        $order_no = "ORD-" . $date_prefix . "-" . str_pad($new_num, 4, '0', STR_PAD_LEFT);

        // ==========================================
        // 📍 บันทึกหัวบิล
        // ==========================================
        $sql_order = "INSERT INTO orders (order_no, fullname, address, total_amount, status) VALUES (:order_no, :fullname, :address, :total, 'Pending')";
        $stmt_order = $conn->prepare($sql_order);
        $stmt_order->execute([
            ':order_no' => $order_no, 
            ':fullname' => $fullname, 
            ':address' => $final_shipping_address, // ใช้ที่อยู่ที่ประมวลผลแล้ว
            ':total' => $total_amount
        ]);
        
        $order_id = $conn->lastInsertId();

        // ==========================================
        // 📍 บันทึกรายการสินค้าและตัดสต๊อก
        // ==========================================
        $sql_item = "INSERT INTO order_details (order_id, product_id, product_name, price, qty) VALUES (:order_id, :product_id, :product_name, :price, :qty)";
        $stmt_item = $conn->prepare($sql_item);

        $sql_stock = "UPDATE products SET stock = stock - :qty WHERE id = :id";
        $stmt_stock = $conn->prepare($sql_stock);

        foreach ($_SESSION['cart'] as $product_id => $item) {
            // บันทึกลง order_details
            $stmt_item->execute([
                ':order_id' => $order_id,
                ':product_id' => $product_id,
                ':product_name' => $item['name'],
                ':price' => $item['price'],
                ':qty' => $item['qty']
            ]);

            // ตัดสต๊อก
            $stmt_stock->execute([
                ':qty' => $item['qty'],
                ':id' => $product_id
            ]);
        }

        $conn->commit();
        unset($_SESSION['cart']);

        header("Location: checkout_success.php?order_no=" . $order_no);
        exit();

    } catch (PDOException $e) {
        $conn->rollBack();
        echo "<script>alert('เกิดข้อผิดพลาดในการสั่งซื้อ: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        exit();
    }
}
?>