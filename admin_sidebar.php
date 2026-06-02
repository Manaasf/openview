<?php
// ดึงชื่อไฟล์ปัจจุบัน เพื่อเอาไปเช็คไฮไลท์เมนู
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <div class="logo">
        <img src="S__125018117.png" alt="OPEN VIEW Logo" class="sidebar-logo-img">
        <div class="logo-text"> 
            <h1>OPEN VIEW</h1>
            <p>INNOVATION FOR A SAFER FUTURE</p>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="admin.php" class="<?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> แผงควบคุม (Dashboard)
            </a>
        </li>
        <li>
            <a href="admin_orders.php" class="<?php echo ($current_page == 'admin_orders.php' || $current_page == 'admin_order_detail.php') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> จัดการคำสั่งซื้อ
            </a>
        </li>
        <li>
            <a href="admin_products.php" class="<?php echo ($current_page == 'admin_products.php' || $current_page == 'add_product.php' || $current_page == 'admin_products.php' || $current_page == 'product_history.php') ? 'active' : ''; ?>">
                <i class="fas fa-box"></i> จัดการคลังสินค้า
            </a>
        </li>
        <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'owner'): ?>
            <li>
                <a href="admin_users.php" class="<?php echo ($current_page == 'admin_users.php') ? 'active' : ''; ?>">
                    <i class="fas fa-users-cog"></i> จัดการพนักงาน
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <a href="logout.php" class="sidebar-logout"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a>
</div>