<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPEN VIEW - CCTV TECHNOLOGIES</title>
    
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="product_style.css">
    <link rel="stylesheet" href="search_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

    <?php include 'navbar.php'; ?>
    <?php include 'connect.php'; ?>

    <div class="shop-container">
        <div class="shop-sidebar">
            <h3>หมวดหมู่สินค้าทั้งหมด</h3>
            <hr>
            <ul class="category-list">
                <li><input type="checkbox"> <span>กล้องวงจรปิด (CCTV)</span></li>
                <li><input type="checkbox"> <span>เครื่องบันทึกภาพ (DVR/NVR)</span></li>
                <li><input type="checkbox"> <span>สายเคเบิลและอุปกรณ์เสริม</span></li>
                <li><input type="checkbox"> <span>ระบบรักษาความปลอดภัย</span></li>
            </ul>          
        </div>

        <div class="shop-main">

            <div class="shop-header-toolbar">
                
                <div class="shop-sorting" style="margin-bottom: 0;">
                    <span>เรียงโดย</span>
                    <button class="sort-btn active">ยอดนิยม</button>
                    <button class="sort-btn">ล่าสุด</button>
                    <select class="sort-select">
                        <option value="">ราคา</option>
                        <option value="asc">ราคา: จากน้อยไปมาก</option>
                        <option value="desc">ราคา: จากมากไปน้อย</option>
                    </select>
                </div>

                <div class="search-container">
                    <form action="all_products.php" method="GET" class="search-form">
                        <input type="text" name="search" placeholder="🔍 ค้นหารหัส หรือ ชื่อสินค้า..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
                               class="search-input">
                        <button type="submit" class="search-btn">ค้นหา</button>
                        
                        <?php if(isset($_GET['search']) && $_GET['search'] != ''): ?>
                            <a href="all_products.php" class="search-clear">ล้าง</a>
                        <?php endif; ?>
                    </form>
                </div>
                
            </div>

            <div class="product-grid">
                <?php 
                try {
                    // ระบบค้นหาสินค้า
                    if (isset($_GET['search']) && $_GET['search'] != '') {
                        $search = "%" . $_GET['search'] . "%";
                        $stmt = $conn->prepare("SELECT * FROM products WHERE product_name LIKE :search OR product_code LIKE :search");
                        $stmt->execute([':search' => $search]);
                    } else {
                        // ดึงสินค้าทั้งหมด
                        $stmt = $conn->prepare("SELECT * FROM products");
                        $stmt->execute();
                    }
                    
                    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (count($products) > 0) {
                        foreach ($products as $item) { 
                ?>
                
                    <div class="product-card" style="border: 1px solid #ddd; padding: 15px; cursor: pointer;" onclick="window.location.href='product_detail.php?id=<?php echo $item['id']; ?>';">
                        <div class="product-badge"><?php echo htmlspecialchars($item['discount']); ?></div>
                        
                        <div class="product-img-wrapper">
                            <a href="product_detail.php?id=<?php echo $item['id']; ?>">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-img">
                            </a>
                        </div>
                        
                        <div class="product-info">
                            <div class="product-title"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            
                            <div class="product-sku">
                                รหัสสินค้า: <strong><?php echo isset($item['product_code']) ? htmlspecialchars($item['product_code']) : 'ไม่มีรหัส'; ?></strong>
                            </div>
                            
                            <div class="product-price-row">
                                <span class="price-discount">฿<?php echo number_format($item['price']); ?></span>
                                <span class="price-original">฿<?php echo number_format($item['sale_price']); ?></span>
                            </div>
                            
                            <div class="product-rating-sold">
                                <span class="rating">⭐⭐⭐⭐⭐</span>
                                <span class="sold">ขายแล้ว <?php echo $item['sold']; ?> ชิ้น</span>
                            </div>

                            <div style="display: flex; gap: 10px; margin-top: 15px;">
                                <?php if ($item['stock'] > 0): ?>
                                    <a href="shop.php?action=add&id=<?php echo $item['id']; ?>" 
   onclick="event.preventDefault(); event.stopPropagation(); addToCartSilent(this.href);" 
   style="display: inline-block; padding: 10px 15px; border: 1px solid #0066cc; border-radius: 4px; color: #0066cc; text-decoration: none; transition: 0.3s;" 
   title="เพิ่มลงตะกร้า">
    <i class="fas fa-shopping-cart"></i>
</a>
                                    <a href="product_detail.php?id=<?php echo $item['id']; ?>" style="background: #0066cc; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; flex: 1; text-align: center; font-weight: bold; transition: 0.3s;">ซื้อสินค้า</a>
                                <?php else: ?>
                                    <button style="border: 1px solid #ccc; color: #999; background: #f8f9fa; padding: 8px 15px; border-radius: 4px; cursor: not-allowed;" disabled><i class="fas fa-shopping-cart"></i></button>
                                    
                                    <a href="product_detail.php?id=<?php echo $item['id']; ?>" style="background: #b5b5b5; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; flex: 1; text-align: center; font-weight: bold; transition: 0.3s;">สินค้าหมด</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                <?php 
                        } // ปิดลูป
                    } else {
                        echo "<div class='search-not-found'><h3>❌ ไม่พบสินค้าที่คุณค้นหาครับ</h3></div>";
                    }
                } catch (PDOException $e) {
                    echo "<div class='search-not-found'>";
                    echo "<h3>⚠️ พบปัญหาการเชื่อมต่อฐานข้อมูล!</h3>";
                    echo "<p>กรุณาตรวจสอบว่าคุณได้สร้างคอลัมน์ <strong>product_code</strong> ในตาราง products ของ phpMyAdmin แล้วหรือยัง?</p>";
                    echo "<p style='font-size:12px; color:#666;'>Error Detail: " . $e->getMessage() . "</p>";
                    echo "</div>";
                }
                ?>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="script.js"></script>

</body>
</html>