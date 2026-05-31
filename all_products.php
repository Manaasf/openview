<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPEN VIEW - CCTV TECHNOLOGIES</title>
    
    <link rel="stylesheet" href="product_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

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

            <div class="shop-sorting">
                <span>เรียงโดย</span>
                <button class="sort-btn active">ยอดนิยม</button>
                <button class="sort-btn">ล่าสุด</button>

                <select class="sort-select">
                <option value="">ราคา</option>
                <option value="asc">ราคา: จากน้อยไปมาก</option>
                <option value="desc">ราคา: จากมากไปน้อย</option>
            </select>
            </div>

           <?php include 'connect.php'; ?>

        <div class="product-grid">
            
            <?php 
            // ดึงข้อมูลทั้งหมดจากตาราง products
            $stmt = $conn->prepare("SELECT * FROM products");
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // วนลูปสร้างกล่องสินค้าอัตโนมัติตามจำนวนที่มีในฐานข้อมูล
            foreach ($products as $item) { 
            ?>
            
                <a href="#" class="product-card">
                    <div class="product-badge"><?php echo $item['discount']; ?></div>
                    
                    <div class="product-img-wrapper">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="product-img">
                    </div>
                    
                    <div class="product-info">
                        <div class="product-title"><?php echo $item['name']; ?></div>
                        
                        <div class="product-price-row">
                            <span class="price-discount">฿<?php echo number_format($item['price']); ?></span>
                            <span class="price-original">฿<?php echo number_format($item['sale_price']); ?></span>
                        </div>
                        
                        <div class="product-rating-sold">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <span class="sold">ขายแล้ว <?php echo $item['sold']; ?> ชิ้น</span>
                        </div>

                        <div class="product-actions">
                            <button class="btn-cart" title="เพิ่มลงตะกร้า">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <button class="btn-buy">ซื้อสินค้า</button>
                        </div>
                    </div>
                </a>

            <?php } ?>

        </div>
            
                
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="script.js"></script>

</body>
</html>