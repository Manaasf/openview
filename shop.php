<?php
session_start();
include 'connect.php'; // เรียกฐานข้อมูลครั้งเดียวพอ

// 1. เช็คการล็อกอิน
if (!isset($_SESSION['user_logged_in'])) {
    echo "<script>alert('กรุณาเข้าสู่ระบบก่อนครับ'); window.location.href='login_user.php';</script>";
    exit();
}

$username = $_SESSION['user_username'];

// 2. ดึงที่อยู่มาเตรียมไว้ทำ Dropdown
$stmt_addr = $conn->prepare("SELECT * FROM user_addresses WHERE username = :usr ORDER BY is_default DESC, id DESC");
$stmt_addr->execute([':usr' => $username]);
$addresses = $stmt_addr->fetchAll(PDO::FETCH_ASSOC);

// สร้างรถเข็นเปล่าๆ เตรียมไว้
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// ==========================================
// 🚀 ระบบบันทึกการสั่งซื้อ (Checkout)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_order'])) {
    if (empty($_SESSION['cart'])) {
        echo "<script>
    alert('เพิ่มสินค้าลงตะกร้าแล้ว!');
    // 📍 นี่คือจุดเปลี่ยน: ไม่ต้อง reload หน้า แต่สั่งให้อัปเดตเลขตะกร้าได้
    window.location.href = 'all_products.php'; 
</script>";
        exit();
    }

    try {
        $conn->beginTransaction();

        // คำนวณยอดรวม
        $total_amount = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total_amount += $item['price'] * $item['qty'];
        }
        
        $fullname = $_SESSION['user_fullname'];
        $final_shipping_address = "ไม่ได้ระบุที่อยู่"; 

        // จัดการที่อยู่จัดส่ง
        if (!empty($_POST['selected_address_id'])) {
            $addr_id = $_POST['selected_address_id'];
            $stmt_get_addr = $conn->prepare("SELECT * FROM user_addresses WHERE id = :id AND username = :usr");
            $stmt_get_addr->execute([':id' => $addr_id, ':usr' => $username]);
            $addr_row = $stmt_get_addr->fetch(PDO::FETCH_ASSOC);
            if ($addr_row) {
                $final_shipping_address = "ชื่อผู้รับ: " . $addr_row['recipient_name'] . " | โทร: " . $addr_row['phone'] . " | ที่อยู่: " . $addr_row['address_detail'];
            }
        } elseif (!empty($_POST['new_address_detail'])) {
            $final_shipping_address = "ชื่อผู้รับ: " . $_POST['new_recipient'] . " | โทร: " . $_POST['new_phone'] . " | ที่อยู่: " . $_POST['new_address_detail'];
            // บันทึกที่อยู่ใหม่
            $stmt_save_new = $conn->prepare("INSERT INTO user_addresses (username, recipient_name, phone, address_detail, is_default) VALUES (?, ?, ?, ?, 1)");
            $stmt_save_new->execute([$username, $_POST['new_recipient'], $_POST['new_phone'], $_POST['new_address_detail']]);
        }

        // สร้างรหัสบิล
        $date_prefix = date('ymd');
        $search_prefix = "ORD-" . $date_prefix . "-%";
        $stmt_check_no = $conn->prepare("SELECT order_no FROM orders WHERE order_no LIKE :search ORDER BY order_id DESC LIMIT 1");
        $stmt_check_no->execute([':search' => $search_prefix]);
        $last_order = $stmt_check_no->fetch(PDO::FETCH_ASSOC);

        $new_num = ($last_order && !empty($last_order['order_no'])) ? intval(substr($last_order['order_no'], -4)) + 1 : 1;
        $order_no = "ORD-" . $date_prefix . "-" . str_pad($new_num, 4, '0', STR_PAD_LEFT);

        // บันทึกบิล
        $sql_order = "INSERT INTO orders (order_no, fullname, address, total_amount, status) VALUES (:order_no, :fullname, :address, :total, 'Pending')";
        $stmt_order = $conn->prepare($sql_order);
        $stmt_order->execute([':order_no' => $order_no, ':fullname' => $fullname, ':address' => $final_shipping_address, ':total' => $total_amount]);
        $order_id = $conn->lastInsertId();

        // บันทึกสินค้า + ตัดสต๊อก
        $stmt_item = $conn->prepare("INSERT INTO order_details (order_id, product_id, product_name, price, qty) VALUES (:order_id, :product_id, :product_name, :price, :qty)");
        $stmt_stock = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");

        foreach ($_SESSION['cart'] as $product_id => $item) {
            $stmt_item->execute([':order_id' => $order_id, ':product_id' => $product_id, ':product_name' => $item['name'], ':price' => $item['price'], ':qty' => $item['qty']]);
            $stmt_stock->execute([':qty' => $item['qty'], ':id' => $product_id]);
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

// ==========================================
// 🛒 ระบบจัดการสินค้าในตะกร้า (เพิ่ม / ซื้อทันที)
// ==========================================
if (isset($_GET['action']) && ($_GET['action'] == 'add' || $_GET['action'] == 'buynow') && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        // นำสินค้าใส่ตะกร้า
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = array(
                'name' => $product['product_name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'qty' => 1
            );
        }
        
        // 🚀 แยกการทำงานตามปุ่มที่ลูกค้ากด
        if ($_GET['action'] == 'buynow') {
            // ถ้ากด "ซื้อสินค้าเลย" -> เด้งไปหน้าตะกร้าทันที (ไม่มีแจ้งเตือน)
            header("Location: shop.php");
            exit();
        } else {
            // ถ้ากด "เพิ่มไปยังตะกร้า" -> โชว์แจ้งเตือน แล้วเด้งกลับไปหน้าสินค้ารูปเดิม
            echo "<script>alert('เพิ่ม " . $product['product_name'] . " ลงตะกร้าแล้ว!'); window.history.back();</script>";
            exit();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'update' && isset($_GET['id']) && isset($_GET['qty'])) {
    $id = $_GET['id'];
    $qty = intval($_GET['qty']);
    if ($qty > 0) {
        $_SESSION['cart'][$id]['qty'] = $qty;
    } else {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: shop.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = $_GET['id'];
    unset($_SESSION['cart'][$id]); 
    header("Location: shop.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ตะกร้าสินค้า - OPEN VIEW</title>
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="shop_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="cart-container">
        <h2 style="color: #0066cc; margin-top: 0; font-size: 28px;"><i class="fas fa-shopping-cart"></i> ตะกร้าสินค้าของคุณ</h2>

        <?php if (!empty($_SESSION['cart'])) : ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>รูปภาพ</th>
                        <th>ชื่อสินค้า</th>
                        <th>ราคา/หน่วย</th>
                        <th>จำนวน</th>
                        <th>รวม</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_price = 0;
                    foreach ($_SESSION['cart'] as $id => $item) : 
                        $sum = $item['price'] * $item['qty'];
                        $total_price += $sum; 
                    ?>
                    <tr>
                        <td><img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Product" style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;"></td>
                        <td style="font-weight: bold;"><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>฿<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form action="shop.php" method="GET" style="display: flex; align-items: center; gap: 5px;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="1" style="width: 60px; padding: 5px; text-align: center; border: 1px solid #ccc; border-radius: 4px;">
                                <button type="submit" title="อัปเดตจำนวน" style="background: #0066cc; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;"><i class="fas fa-sync-alt"></i></button>
                            </form>
                        </td>
                        <td style="color: #0066cc; font-weight: bold;">฿<?php echo number_format($sum, 2); ?></td>
                        <td><a href="shop.php?action=remove&id=<?php echo $id; ?>" class="btn-remove">ลบทิ้ง</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-row">
                ยอดชำระเงินรวม: <span style="color: #dc3545; font-size: 32px;">฿<?php echo number_format($total_price, 2); ?></span>
            </div>

            <form action="shop.php" method="POST">
                <input type="hidden" name="confirm_order" value="1">
                
                <div style="background: #f9f9f9; padding: 25px; border-radius: 8px; border: 1px solid #ddd; margin-top: 30px; margin-bottom: 20px;">
                    <h4 style="margin-top: 0; font-size: 18px;"><i class="fas fa-map-marker-alt" style="color: #dc3545;"></i> ข้อมูลการจัดส่งสินค้า</h4>
                    
                    <?php if (count($addresses) > 0): ?>
                        <label style="font-weight: bold; display: block; margin-bottom: 10px;">เลือกที่อยู่จัดส่งของคุณ:</label>
                        <select name="selected_address_id" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
                            <?php foreach ($addresses as $addr): ?>
                                <option value="<?php echo $addr['id']; ?>">
                                    <?php echo htmlspecialchars($addr['recipient_name']); ?> | โทร: <?php echo htmlspecialchars($addr['phone']); ?> | <?php echo htmlspecialchars($addr['address_detail']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div style="margin-top: 10px; text-align: right;">
                            <a href="user_address.php" target="_blank" style="color: #0066cc; text-decoration: none; font-size: 14px;"><i class="fas fa-plus"></i> จัดการสมุดที่อยู่</a>
                        </div>

                    <?php else: ?>
                        <p style="color: #666; font-size: 14px; margin-bottom: 15px;">คุณยังไม่มีที่อยู่จัดส่ง กรุณากรอกข้อมูลด้านล่าง (ระบบจะบันทึกให้อัตโนมัติ)</p>
                        <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <label style="font-weight: bold; font-size: 14px;">ชื่อ-นามสกุล (ผู้รับ)</label>
                                <input type="text" name="new_recipient" required placeholder="ใส่ชื่อผู้รับสินค้า" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                            <div style="flex: 1;">
                                <label style="font-weight: bold; font-size: 14px;">เบอร์โทรศัพท์</label>
                                <input type="text" name="new_phone" required placeholder="เช่น 0812345678" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                            </div>
                        </div>
                        <label style="font-weight: bold; font-size: 14px;">ที่อยู่จัดส่งแบบละเอียด</label>
                        <textarea name="new_address_detail" rows="3" required placeholder="บ้านเลขที่, ซอย, ถนน, ตำบล, อำเภอ, จังหวัด, รหัสไปรษณีย์" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"></textarea>
                    <?php endif; ?>
                </div>
                
                <div style="text-align: right;">
                    <button type="submit" style="background: #1a1a1a; color: #fff; padding: 15px 30px; font-size: 18px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: background 0.3s;">
                        💳 ยืนยันการสั่งซื้อเลย!
                    </button>
                </div>
            </form>

        <?php else : ?>
            <div style="text-align: center; padding: 60px 0;">
                <h3 style="color: #666666; margin-bottom: 20px;">ตะกร้าสินค้ายังว่างเปล่า 😅</h3>
                <a href="all_products.php" class="btn-checkout" style="float: none; display: inline-block;">👈 ไปเลือกซื้อสินค้ากันเลย</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>