function toggleMenu() {
    var menu = document.getElementById("menuOptions");
    var btn = document.querySelector(".my-button"); 
    
    menu.classList.toggle("show");
    btn.classList.toggle("rotate"); 
}
// ฟังก์ชันเปิด Pop-up
function openModal() {
    // เปลี่ยนจาก none เป็น flex เพื่อให้กล่องแสดงขึ้นมาตรงกลาง
    document.getElementById("phoneModal").style.display = "flex"; 
}

// ฟังก์ชันปิด Pop-up (เมื่อกดกากบาท)
function closeModal() {
    document.getElementById("phoneModal").style.display = "none";
}

// ฟังก์ชันเสริม: ถ้าลูกค้าเผลอคลิกพื้นที่สีดำนอกกล่องขาว ก็ให้ปิดกล่องด้วย
window.onclick = function(event) {
    var modal = document.getElementById("phoneModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}


// ฟังก์ชันแอบส่งข้อมูลเข้าตะกร้าเบื้องหลัง (AJAX)
function addToCartSilent(url) {
    fetch(url) // ยิงข้อมูลไปที่ shop.php เงียบๆ
    .then(() => {
        // อัปเดตตัวเลขบน Navbar (ดึงฟังก์ชันที่เราเคยทำไว้ใน navbar.php มาใช้)
        if (typeof updateCartCount === 'function') {
            updateCartCount();
        }
        // แจ้งเตือนลูกค้า
        alert('เพิ่มสินค้าลงตะกร้าเรียบร้อยแล้วครับ! 🛒✨');
    })
    .catch(error => console.error('Error adding to cart:', error));
}