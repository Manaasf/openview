<?php
session_start();
include 'connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ไม่พบสินค้านี้'); window.location.href='all_products.php';</script>";
    exit();
}

$id = $_GET['id'];

// ==========================================
// 📍 ระบบบันทึกรีวิว
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_logged_in'])) {
        echo "<script>alert('กรุณาเข้าสู่ระบบก่อนรีวิวสินค้าครับ'); window.location.href='login_user.php';</script>";
        exit();
    }
    
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $user_fullname = $_SESSION['user_fullname'];
    
    $sql_review = "INSERT INTO product_reviews (product_id, user_fullname, rating, comment) VALUES (:pid, :user, :rating, :comment)";
    $stmt_review = $conn->prepare($sql_review);
    $stmt_review->execute([':pid' => $id, ':user' => $user_fullname, ':rating' => $rating, ':comment' => $comment]);
    
    echo "<script>alert('ขอบคุณสำหรับรีวิวครับ!'); window.location.href='product_detail.php?id=$id';</script>";
    exit();
}

// 1. ดึงข้อมูลสินค้า
$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<script>alert('ไม่มีสินค้านี้ในระบบ'); window.location.href='all_products.php';</script>";
    exit();
}

// 📍 รวบรวมรูปภาพที่มีทั้งหมดเข้าด้วยกัน เพื่อเอาไปทำสไลด์
$images_array = [];
if (!empty($product['image'])) $images_array[] = $product['image'];
if (!empty($product['image2'])) $images_array[] = $product['image2'];
if (!empty($product['image3'])) $images_array[] = $product['image3'];

// 2. ดึงข้อมูลรีวิว
$stmt_rev = $conn->prepare("SELECT * FROM product_reviews WHERE product_id = :id ORDER BY review_date DESC");
$stmt_rev->execute([':id' => $id]);
$reviews = $stmt_rev->fetchAll(PDO::FETCH_ASSOC);

$total_reviews = count($reviews);
$avg_rating = 0;
if ($total_reviews > 0) {
    $sum_rating = 0;
    foreach ($reviews as $rev) { $sum_rating += $rev['rating']; }
    $avg_rating = number_format($sum_rating / $total_reviews, 1);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - OPEN VIEW</title>
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="product_detail_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f4f6f9;">

    <?php include 'navbar.php'; ?>

    <div class="pd-wrapper">
        
        <div class="pd-top-section">
            
            <div class="pd-gallery">
                <div class="pd-main-img-box">
                    <img id="mainImage" src="<?php echo htmlspecialchars($images_array[0]); ?>" class="pd-main-img">
                    
                    <?php if(count($images_array) > 1): ?>
                        <button class="slide-arrow prev" onclick="changeSlide(-1)"><i class="fas fa-chevron-left"></i></button>
                        <button class="slide-arrow next" onclick="changeSlide(1)"><i class="fas fa-chevron-right"></i></button>
                    <?php endif; ?>
                </div>
                
                <div class="pd-thumbnails">
                    <?php foreach($images_array as $index => $img): ?>
                        <img src="<?php echo htmlspecialchars($img); ?>" class="pd-thumb <?php echo $index === 0 ? 'active' : ''; ?>" onclick="jumpToSlide(<?php echo $index; ?>)">
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="pd-info">
                <h1 class="pd-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                
                <div style="margin-bottom: 15px; color: #777; font-size: 14px;">
                    <span style="color: #0066cc; font-weight: bold; font-size: 18px;"><i class="fas fa-star" style="color: #f39c12;"></i> <?php echo $avg_rating > 0 ? $avg_rating : 'ยังไม่มีคะแนน'; ?></span>
                    | รีวิว (<?php echo $total_reviews; ?>) | รหัสสินค้า: <?php echo htmlspecialchars($product['product_code'] ?? '-'); ?>
                </div>

                <div style="margin-top: 15px;">
                    <span style="background: #f4f9ff; border: 1px solid #cce5ff; padding: 6px 12px; border-radius: 4px; color: #0066cc; font-size: 14px; font-weight: bold;">
                        <i class="fas fa-box"></i> มีสินค้าทั้งหมด: <?php echo $product['stock']; ?> ชิ้น
                    </span>
                </div>

                <div class="pd-price-box">
                    <span class="pd-price">฿<?php echo number_format($product['price'], 2); ?></span>
                    <?php if (isset($product['sale_price']) && $product['sale_price'] > $product['price']): ?>
                        <span style="color: #999; text-decoration: line-through; margin-left: 10px;">฿<?php echo number_format($product['sale_price'], 2); ?></span>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 30px;">
                    <?php if ($product['stock'] > 0): ?>
                        <a href="shop.php?action=add&id=<?php echo $product['id']; ?>" style="border: 1px solid #0066cc; color: #0066cc; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold;">
                            <i class="fas fa-cart-plus"></i> เพิ่มไปยังตะกร้า
                        </a>

                        <a href="shop.php?action=buynow&id=<?php echo $product['id']; ?>" style="background: #0066cc; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold;">
                            ซื้อสินค้าเลย
                        </a>
                    <?php else: ?>
                        <button class="pd-btn-buy" style="background: #ccc; border: none; cursor: not-allowed; width: 100%; text-align: center;" disabled>
                            <i class="fas fa-ban"></i> สินค้าหมดชั่วคราว
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="pd-bottom-section">
            <div class="pd-section-title">รายละเอียดสินค้า</div>
            <div class="pd-desc-content">
                <?php echo !empty($product['description']) ? htmlspecialchars($product['description']) : "ไม่มีรายละเอียดเพิ่มเติมสำหรับสินค้านี้"; ?>
            </div>

            <hr style="margin: 40px 0; border: 0; border-top: 1px dashed #ddd;">

            <div class="pd-section-title">คะแนนและรีวิวจากผู้ซื้อ (<?php echo $total_reviews; ?>)</div>
            
            <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $rev): ?>
                    <div class="review-card">
                        <div class="review-user"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($rev['user_fullname']); ?> 
                            <span style="font-size: 12px; color: #999; font-weight: normal; margin-left: 10px;"><?php echo date("d/m/Y H:i", strtotime($rev['review_date'])); ?></span>
                        </div>
                        <div class="review-stars">
                            <?php for($i=1; $i<=5; $i++) { echo ($i <= $rev['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; } ?>
                        </div>
                        <div class="review-text"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #999; text-align: center; padding: 20px;">ยังไม่มีรีวิวสำหรับสินค้านี้ เป็นคนแรกที่รีวิวสิ!</p>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_logged_in'])): ?>
                <div class="review-form">
                    <h4 style="margin-top: 0;">เขียนรีวิวของคุณ</h4>
                    <form action="" method="POST">
                        <div style="margin-bottom: 10px;">
                            <label style="font-weight: bold; margin-right: 10px;">ให้คะแนนสินค้า:</label>
                            <select name="rating" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                                <option value="5">⭐⭐⭐⭐⭐ (5 ดาว - ดีมาก)</option>
                                <option value="4">⭐⭐⭐⭐ (4 ดาว - ดี)</option>
                                <option value="3">⭐⭐⭐ (3 ดาว - ปานกลาง)</option>
                                <option value="2">⭐⭐ (2 ดาว - พอใช้)</option>
                                <option value="1">⭐ (1 ดาว - แย่)</option>
                            </select>
                        </div>
                        <textarea name="comment" rows="3" placeholder="แบ่งปันความประทับใจเกี่ยวกับสินค้านี้..." style="width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; margin-bottom: 10px; box-sizing: border-box;" required></textarea>
                        <button type="submit" name="submit_review" style="background: #0066cc; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">ส่งรีวิว</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // ดึงรายการรูปภาพจาก PHP มาไว้ใน Javascript
        const images = <?php echo json_encode($images_array); ?>;
        let currentIndex = 0;
        let slideInterval;

        // ฟังก์ชันสำหรับอัปเดตรูปภาพและแถบไฮไลท์ด้านล่าง
        function updateMainImage(index) {
            document.getElementById('mainImage').src = images[index];
            
            let thumbs = document.getElementsByClassName('pd-thumb');
            for(let i=0; i<thumbs.length; i++) {
                thumbs[i].classList.remove('active');
            }
            if(thumbs[index]) {
                thumbs[index].classList.add('active');
            }
        }

        // กดลูกศรซ้าย/ขวา
        function changeSlide(step) {
            currentIndex += step;
            if (currentIndex >= images.length) currentIndex = 0; // ทะลุขวา กลับไปรูปแรก
            if (currentIndex < 0) currentIndex = images.length - 1; // ทะลุซ้าย ไปรูปสุดท้าย
            
            updateMainImage(currentIndex);
            resetAutoSlide(); // ผู้ใช้กดเอง ให้รีเซ็ตเวลาใหม่
        }

        // กดที่รูปเล็กด้านล่าง (Thumbnails)
        function jumpToSlide(index) {
            currentIndex = index;
            updateMainImage(currentIndex);
            resetAutoSlide();
        }

        // ฟังก์ชันสั่งให้เลื่อนรูปอัตโนมัติ (ทุก 3.5 วินาที)
        function startAutoSlide() {
            if(images.length > 1) {
                slideInterval = setInterval(() => {
                    changeSlide(1);
                }, 3500);
            }
        }

        // รีเซ็ตเวลาอัตโนมัติ
        function resetAutoSlide() {
            clearInterval(slideInterval);
            startAutoSlide();
        }

        // เริ่มทำงานเมื่อเปิดหน้าเว็บ
        startAutoSlide();
    </script>

</body>
</html>