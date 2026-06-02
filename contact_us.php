<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPEN VIEW - CCTV TECHNOLOGIES</title>
    
    <link rel="stylesheet" href="layout_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="main-content">
        <div class="contact-wrapper">
            <div class="contact-form-section">
                <form action="#">
                    <div class="form-row">
                        <div class="form-group">
                            <label>บริษัท *</label>
                            <input type="text" required>
                        </div>
                        <div class="form-group">
                            <label>ชื่อ *</label>
                            <input type="text" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>โทรศัพท์ *</label>
                            <input type="tel" required>
                        </div>
                        <div class="form-group">
                            <label>อีเมล *</label>
                            <input type="email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>รายละเอียด *</label>
                        <textarea rows="5" required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-envelope"></i> ส่งข้อความ
                    </button>
                </form>
            </div>

            <div class="contact-info-section">
                <h2>ติดต่อเรา</h2>
                
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>ที่อยู่</strong>
                        <p>17/1 ซอย เจริญพัฒนา 19 บางชัน เขตคลองสามวา กรุงเทพมหานคร | (บริษัท โปรวิวเทค จำกัด)</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <strong>เบอร์โทร</strong>
                        <p>095-XXX-XXXX</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <strong>อีเมล</strong>
                        <p>mail@.com</p>
                    </div>
                </div>

                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3874.3912982583774!2d100.70262637509143!3d13.815526486582998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x311d6499cfb7bf35%3A0xbe7f8d9d0861fbc7!2z4Lia4Lij4Li04Lip4Lix4LiXIOC5guC4m-C4o-C4p-C4suC5gOC4l-C4hCDguIjguLPguIHguLHguJQ!5e0!3m2!1sth!2sth!4v1779990798440!5m2!1sth!2sth" width="600" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

            </div> 
        </div> 
    </div> <?php include 'footer.php'; ?>

    <script src="script.js"></script>

</body>
</html>