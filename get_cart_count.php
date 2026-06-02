<?php
session_start();
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['qty'];
    }
}
echo $cart_count; // ส่งตัวเลขกลับไปอัปเดตที่หน้าจอ
?>