<?php
session_start();
// 📍 บล็อกไม่ให้คนอื่นเข้าถึง ถ้ายูสเซอร์นั้นไม่ใช่ Owner
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'owner') {
    echo "<script>alert('ปฏิเสธการเข้าถึง! เฉพาะเจ้าของระบบเท่านั้น'); window.location.href='admin_dashboard.php';</script>";
    exit();
}
include 'connect.php';

// 1. ระบบเพิ่มพนักงานใหม่
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 
    $role = $_POST['role'];

    $check = $conn->prepare("SELECT id FROM admins WHERE username = :usr");
    $check->execute([':usr' => $username]);
    if ($check->rowCount() > 0) {
        echo "<script>alert('ชื่อผู้ใช้นี้มีในระบบแล้ว!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO admins (username, password, role) VALUES (:usr, :pass, :role)");
        $stmt->execute([':usr' => $username, ':pass' => $password, ':role' => $role]);
        echo "<script>alert('เพิ่มพนักงานเรียบร้อย!'); window.location.href='admin_users.php';</script>";
        exit();
    }
}

// 2. ระบบเปลี่ยนสิทธิ์ / ตำแหน่ง
if (isset($_POST['update_role'])) {
    $update_id = $_POST['user_id'];
    $new_role = $_POST['new_role'];
    
    if ($_SESSION['admin_username'] == $_POST['target_username']) {
        echo "<script>alert('คุณไม่สามารถเปลี่ยนสิทธิ์ของตัวเองได้!');</script>";
    } else {
        $stmt = $conn->prepare("UPDATE admins SET role = :role WHERE id = :id");
        $stmt->execute([':role' => $new_role, ':id' => $update_id]);
        echo "<script>alert('ปรับตำแหน่งเรียบร้อย!'); window.location.href='admin_users.php';</script>";
        exit();
    }
}

// 3. ระบบลบพนักงาน
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM admins WHERE id = :id");
    $stmt->execute([':id' => $del_id]);
    echo "<script>alert('ลบพนักงานออกจากระบบแล้ว!'); window.location.href='admin_users.php';</script>";
    exit();
}

$stmt_users = $conn->prepare("SELECT * FROM admins ORDER BY role DESC, id ASC");
$stmt_users->execute();
$users = $stmt_users->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการพนักงาน - Admin OPEN VIEW</title>
    <link rel="stylesheet" href="admin_dashboard_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin_users_style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="display: flex; height: 100vh; overflow: hidden; margin: 0; background: #f4f6f9;">

    <?php include 'admin_sidebar.php'; ?>

    <div class="main-content" style="flex: 1; overflow-y: auto; padding: 40px 20px;">
        
        <h2><i class="fas fa-users-cog" style="color: #004c99;"></i> จัดการพนักงานในระบบ</h2>

        <div class="add-user-box">
            <h4 style="margin-top: 0; color: #333;"><i class="fas fa-user-plus"></i> เพิ่มไอดีพนักงานใหม่</h4>
            <form action="" method="POST" class="form-row">
                <div style="flex: 1;">
                    <label>ชื่อผู้ใช้ (Username)</label>
                    <input type="text" name="username" required>
                </div>
                <div style="flex: 1;">
                    <label>รหัสผ่าน (Password)</label>
                    <input type="password" name="password" required>
                </div>
                <div style="flex: 1;">
                    <label>ตำแหน่ง / สิทธิ์</label>
                    <select name="role">
                        <option value="staff">พนักงาน (Staff)</option>
                        <option value="owner">เจ้าของ (Owner)</option>
                    </select>
                </div>
                <button type="submit" name="add_user" class="btn-add-user"><i class="fas fa-plus"></i> เพิ่มไอดี</button>
            </form>
        </div>

        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อผู้ใช้ (Username)</th>
                    <th>ตำแหน่งปัจจุบัน</th>
                    <th>เปลี่ยนตำแหน่ง</th>
                    <th>ลบไอดี</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td style="font-weight: bold;"><?php echo htmlspecialchars($user['username']); ?></td>
                    <td>
                        <?php if ($user['role'] == 'owner'): ?>
                            <span class="role-badge role-owner"><i class="fas fa-crown"></i> เจ้าของร้าน</span>
                        <?php else: ?>
                            <span class="role-badge role-staff"><i class="fas fa-user"></i> พนักงาน</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form action="" method="POST" style="display: flex; gap: 5px;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <input type="hidden" name="target_username" value="<?php echo htmlspecialchars($user['username']); ?>">
                            <select name="new_role" style="padding: 5px; border: 1px solid #ccc; border-radius: 4px;">
                                <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>พนักงาน</option>
                                <option value="owner" <?php echo $user['role'] == 'owner' ? 'selected' : ''; ?>>เจ้าของ</option>
                            </select>
                            <button type="submit" name="update_role" style="background: #ffc107; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;" title="บันทึกตำแหน่ง"><i class="fas fa-save"></i></button>
                        </form>
                    </td>
                    <td>
                        <?php if ($_SESSION['admin_username'] !== $user['username']): ?>
                            <a href="admin_users.php?delete=<?php echo $user['id']; ?>" onclick="return confirm('ลบพนักงาน <?php echo htmlspecialchars($user['username']); ?> ออกจากระบบ?');" style="color: white; background: #dc3545; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px;">
                                <i class="fas fa-trash-alt"></i> ลบ
                            </a>
                        <?php else: ?>
                            <span style="color: #999; font-size: 12px;">ไอดีของคุณ</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</body>
</html>