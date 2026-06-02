<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login_user.php");
    exit();
}

$username = $_SESSION['user_username']; 

// ==========================================
// 1. ระบบเพิ่มที่อยู่ใหม่
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_address'])) {
    $recipient_name = $_POST['recipient_name'];
    $phone = $_POST['phone'];
    $address_detail = $_POST['address_detail'];
    
    // เช็คว่ามีที่อยู่เดิมในระบบไหม ถ้าไม่มี ให้ตั้งอันนี้เป็นค่าเริ่มต้น (is_default = 1)
    $check_stmt = $conn->prepare("SELECT COUNT(*) FROM user_addresses WHERE username = :usr");
    $check_stmt->execute([':usr' => $username]);
    $is_first = ($check_stmt->fetchColumn() == 0) ? 1 : 0;

    $sql_insert = "INSERT INTO user_addresses (username, recipient_name, phone, address_detail, is_default) VALUES (:usr, :name, :phone, :addr, :def)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->execute([
        ':usr' => $username, ':name' => $recipient_name, ':phone' => $phone, ':addr' => $address_detail, ':def' => $is_first
    ]);
    
    echo "<script>alert('เพิ่มที่อยู่ใหม่เรียบร้อยแล้ว!'); window.location.href='user_address.php';</script>";
    exit();
}

// ==========================================
// 2. ระบบตั้งค่าที่อยู่หลัก (Default)
// ==========================================
if (isset($_GET['set_default'])) {
    $def_id = $_GET['set_default'];
    // รีเซ็ตทุกคนให้เป็น 0 ก่อน
    $conn->prepare("UPDATE user_addresses SET is_default = 0 WHERE username = :usr")->execute([':usr' => $username]);
    // เซ็ตอันที่เลือกให้เป็น 1
    $conn->prepare("UPDATE user_addresses SET is_default = 1 WHERE id = :id AND username = :usr")->execute([':id' => $def_id, ':usr' => $username]);
    header("Location: user_address.php");
    exit();
}

// ==========================================
// 3. ระบบลบที่อยู่
// ==========================================
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $conn->prepare("DELETE FROM user_addresses WHERE id = :id AND username = :usr")->execute([':id' => $del_id, ':usr' => $username]);
    header("Location: user_address.php");
    exit();
}

// ดึงที่อยู่ทั้งหมดของยูสเซอร์คนนี้มาแสดง (เอาอันที่เป็น Default ขึ้นก่อน)
$stmt = $conn->prepare("SELECT * FROM user_addresses WHERE username = :usr ORDER BY is_default DESC, id DESC");
$stmt->execute([':usr' => $username]);
$addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมุดที่อยู่ - OPEN VIEW</title>
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="user_address_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include 'navbar.php'; ?>

    <div class="address-container">
        
        <div class="address-list">
            <div class="address-header">
                <span><i class="fas fa-address-book" style="color: #0066cc;"></i> สมุดที่อยู่ของฉัน</span>
            </div>

            <?php if (count($addresses) > 0): ?>
                <?php foreach ($addresses as $addr): ?>
                    <div class="address-card <?php echo $addr['is_default'] ? 'default' : ''; ?>">
                        <div class="address-info">
                            <h4>
                                <?php echo htmlspecialchars($addr['recipient_name']); ?> 
                                <span style="color: #666; font-weight: normal; font-size: 15px;"> | <?php echo htmlspecialchars($addr['phone']); ?></span>
                                <?php if ($addr['is_default']): ?>
                                    <span class="default-badge">✓ ค่าเริ่มต้น</span>
                                <?php endif; ?>
                            </h4>
                            <p><?php echo nl2br(htmlspecialchars($addr['address_detail'])); ?></p>
                        </div>
                        <div class="address-actions">
                            <?php if (!$addr['is_default']): ?>
                                <a href="user_address.php?set_default=<?php echo $addr['id']; ?>" class="btn-set-default">ตั้งเป็นค่าเริ่มต้น</a>
                            <?php endif; ?>
                            <a href="user_address.php?delete=<?php echo $addr['id']; ?>" class="btn-delete" onclick="return confirm('แน่ใจหรือไม่ว่าต้องการลบที่อยู่นี้?');">ลบ</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">คุณยังไม่มีที่อยู่จัดส่งในระบบ กรุณาเพิ่มที่อยู่ด้านล่างครับ</p>
            <?php endif; ?>
        </div>

        <div class="address-box">
            <div class="address-header" style="font-size: 18px;"><i class="fas fa-plus-circle"></i> เพิ่มที่อยู่ใหม่</div>
            <form action="" method="POST">
                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>ชื่อ-นามสกุล (ผู้รับ)</label>
                        <input type="text" name="recipient_name" required placeholder="ใส่ชื่อผู้รับสินค้า">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>เบอร์โทรศัพท์ติดต่อ</label>
                        <input type="text" name="phone" required placeholder="เช่น 0812345678">
                    </div>
                </div>

                <div class="form-group">
                    <label>ที่อยู่จัดส่งแบบละเอียด</label>
                    <textarea name="address_detail" rows="4" required placeholder="บ้านเลขที่, ซอย, หมู่, ถนน, ตำบล/แขวง, อำเภอ/เขต, จังหวัด, รหัสไปรษณีย์"></textarea>
                </div>

                <button type="submit" name="add_address" class="btn-save">+ บันทึกที่อยู่ใหม่</button>
            </form>
        </div>

    </div>

</body>
</html>