<?php 
// เช็คก่อนว่าหน้านี้มีการเปิด session ไว้หรือยัง
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 🧮 คำนวณจำนวนชิ้นสินค้าในตะกร้า 
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}
?>

<link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
<nav class="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="S__125018117.png" alt="OPEN VIEW Logo">
        </a>
        <div class="logo-text"> 
            <h1>OPEN VIEW</h1>
            <p>INNOVATION FOR A SAFER FUTURE</p>
        </div>
    </div>
    
    <ul class="nav-links">
        <li><a href="index.php">หน้าแรก</a></li>
        <li><a href="#">เกี่ยวกับเรา</a></li>
        <li class="dropdown">
            <a href="#" class="dropbtn">บริการ ⌵</a>
            <div class="dropdown-content">
                <a href="#">ติดตั้งกล้องวงจรปิด</a>
                <a href="#">ซ่อมบำรุงระบบ</a>
                <a href="#">ให้คำปรึกษา</a>
            </div>
        </li>
        <li class="dropdown">
            <a href="all_products.php" class="dropbtn">สินค้าทั้งหมด ⌵</a>
            <div class="dropdown-content">
                <a href="#">โปรโมชั่นพิเศษ</a>
                <a href="#">โปรโมชั่นสำหรับองค์กร</a>
                <a href="#">โปรโมชั่นสำหรับบ้าน</a>
            </div>
        </li>
        <li><a href="#">ผลงาน</a></li>
        
        <li>
            <a href="contact_us.php" style="background-color: #0066cc; color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">ติดต่อเรา</a>
        </li>

        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) : ?>
            
            <li style="margin-left: 15px; display: flex; align-items: center;">
                <a href="shop.php" style="position: relative; display: inline-block; padding: 10px 15px; background: #f4f6f9; border-radius: 5px; color: #333; font-weight: bold; text-decoration: none;">
                    🛒 ตะกร้า
                    <span id="cart-count-badge" style="position: absolute; top: -5px; right: -5px; background-color: #ff3333; color: white; border-radius: 50%; padding: 2px 8px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2); display: <?php echo $cart_count > 0 ? 'inline-block' : 'none'; ?>;">
                        <?php echo $cart_count; ?>
                    </span>
                </a>
            </li>

            <?php 
                $fullname = $_SESSION['user_fullname'] ?? 'User';
                $show_name = (mb_strlen($fullname, 'UTF-8') > 15) ? mb_substr($fullname, 0, 15, 'UTF-8') . '...' : $fullname;
            ?>
            
            <li class="dropdown" style="margin-left: 15px; border-left: 2px solid #ddd; padding-left: 15px;">
                <a href="#" class="dropbtn" style="color: #0066cc; font-weight: bold; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user-circle" style="font-size: 20px;"></i>
                    <?php echo htmlspecialchars($show_name); ?> ⌵
                </a>
                <div class="dropdown-content" style="right: 0; left: auto; min-width: 220px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <a href="order_history.php"><i class="fas fa-box"></i> ประวัติการสั่งซื้อ</a>
                    <a href="user_address.php"><i class="fas fa-map-marker-alt" style="color: #555;"></i> จัดการที่อยู่จัดส่ง</a>
                    <a href="change_language.php"><i class="fas fa-globe"></i> เปลี่ยนภาษา (TH/EN)</a>
                    <hr>
                    <a href="logout_user.php" style="color: red;"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a>
                </div>
            </li>
        
        <?php else : ?>
            <li style="margin-left: 15px; white-space: nowrap !important;">
                <a href="login_user.php" style="background: #0066cc; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none;">เข้าสู่ระบบ</a>
            </li>
        <?php endif; ?>
    </ul>

    <script>
    function updateCartCount() {
        fetch('get_cart_count.php')
        .then(response => response.text())
        .then(data => {
            const badge = document.getElementById('cart-count-badge');
            if (badge) {
                badge.innerText = data;
                // ถ้าตัวเลขมากกว่า 0 ให้แสดงวงกลมสีแดง ถ้าเป็น 0 ให้ซ่อนไว้
                badge.style.display = (parseInt(data) > 0) ? 'inline-block' : 'none';
            }
        });
    }

    // ระบบตรวจจับการคลิกปุ่ม "เพิ่มไปยังตะกร้า" ทั่วทั้งหน้าเว็บอัตโนมัติ
    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('click', function(e) {
            const target = e.target.closest('a');
            
            // 📍 ถ้าตรวจเจอว่าเป็นปุ่มเพิ่มสินค้า (action=add) แต่ไม่ใช่ปุ่มซื้อเลย (buynow)
            if (target && target.href.includes('action=add') && !target.href.includes('action=buynow')) {
                e.preventDefault(); // สั่งเบราว์เซอร์ว่าไม่ต้องรีเฟรชหน้าต่างหรือเปลี่ยนหน้า
                
                fetch(target.href) // ยิงคำสั่งแอบบันทึกเข้า Session หลังบ้านเงียบๆ
                .then(() => {
                    updateCartCount(); // เรียกเลขล่าสุดมาอัปเดตบนหน้าจอทันที!
                    alert('เพิ่มสินค้าลงตะกร้าเรียบร้อยแล้วครับ! 🛒✨');
                });
            }
        });
    });
    </script>
</nav>