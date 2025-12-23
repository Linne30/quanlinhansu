<?php 
include 'backend/auth.php';
include 'backend/db.php';
// Lấy thông tin chi tiết mới nhất từ DB (đề phòng session cũ)
$maTaiKhoan = $_SESSION['id'];
$sql = "SELECT * FROM thongtinnguoidung WHERE MaTaiKhoan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $maTaiKhoan);
$stmt->execute();
$result = $stmt->get_result();
$userParams = $result->fetch_assoc();

// Xử lý khi người dùng nhấn nút Upload Ảnh
$msg = "";
if(isset($_POST['btnUpload'])) {
    if(isset($_FILES['avatarFile']) && $_FILES['avatarFile']['error'] == 0){
        $target_dir = "images/";
        // Đổi tên file để tránh trùng: user_id_time.jpg
        $file_extension = pathinfo($_FILES["avatarFile"]["name"], PATHINFO_EXTENSION);
        $new_filename = $maTaiKhoan . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["avatarFile"]["tmp_name"], $target_file)) {
            // Cập nhật CSDL
            $sqlUpdate = "UPDATE thongtinnguoidung SET AnhDaiDien = ? WHERE MaTaiKhoan = ?";
            $stmtUp = $conn->prepare($sqlUpdate);
            $stmtUp->bind_param("ss", $new_filename, $maTaiKhoan);
            
            if($stmtUp->execute()){
                $_SESSION['avatar'] = $new_filename; // Cập nhật luôn session
                $userParams['AnhDaiDien'] = $new_filename; // Cập nhật biến hiển thị
                $msg = "<p style='color:green'>Cập nhật ảnh thành công!</p>";
            } else {
                $msg = "<p style='color:red'>Lỗi CSDL!</p>";
            }
        } else {
            $msg = "<p style='color:red'>Lỗi upload file!</p>";
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hồ sơ cá nhân</title>
    <link rel="stylesheet" href="css/dashbroad.css">
    <link rel="stylesheet" href="css/profile.css">
    <script defer src="/dashboard.js"></script>
</head>

<body>
<?php $role = isset($_SESSION['role']) ? $_SESSION['role'] : ''; ?>

<?php $role = isset($_SESSION['role']) ? $_SESSION['role'] : ''; ?>

<div class="sidebar" id="sidebar">
    <div class="toggle-btn" onclick="toggleSidebar()">
        ☰
    </div>

    <div class="logo">
        <img src="images/logo2.png" alt="logo" id="logo-img">
        <span class="logo-text">HR SYSTEM</span>
    </div>

    <nav>
        <a href="dashbroad.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashbroad.php' ? 'active' : ''; ?>">
            <span class="icon">📊</span>
            <span class="text">Cấu trúc công ty</span>
        </a>
        
        <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
            <span class="icon">👤</span>
            <span class="text">Hồ sơ cá nhân</span>
        </a>

        <a href="leave.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'leave.php' ? 'active' : ''; ?>">
            <span class="icon">📝</span>
            <span class="text">Đăng ký nghỉ phép</span>
        </a>

        <?php if (in_array($role, ['QuanLy'])) { ?>
            <div class="divider">Quản lý</div>
            
            <a href="branch.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'branch.php' ? 'active' : ''; ?>">
                <span class="icon">🏢</span>
                <span class="text">Quản lí chi nhánh</span>
            </a>
            <a href="Department.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Department.php' ? 'active' : ''; ?>">
                <span class="icon">📂</span>
                <span class="text">Quản lí phòng ban</span>
            </a>
            <a href="employee.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'employee.php' ? 'active' : ''; ?>">
                <span class="icon">👥</span>
                <span class="text">Quản lí nhân viên</span>
            </a>
        <?php } ?>

        <?php if (in_array($role, ['GiamDoc'])) { ?>
            <?php if (!in_array($role, ['QuanLy'])) { // Nếu chưa có divider ở trên thì thêm vào ?>
                <div class="divider">Tài chính</div>
            <?php } ?>
            <a href="salary.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'salary.php' ? 'active' : ''; ?>">
                <span class="icon">💰</span>
                <span class="text">Thống kê tiền lương</span>
            </a>
        <?php } ?>

        <?php if ($role == 'Admin') { ?>
            <div class="divider">Hệ thống</div>
            <a href="admin_users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : ''; ?>">
                <span class="icon">🛡️</span>
                <span class="text">Quản lý tài khoản</span>
            </a>
        <?php } ?>
    </nav>
</div>
<div class="main">
    <header>
        <div class="current-time">Thời gian: <span id="time"></span></div>
        <div class="user-info">
            <div class="user-profile" onclick="toggleDropdown()">
                <img src="images/<?php echo !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'default.png'; ?>" alt="Avatar" class="user-avatar">
                <div class="user-text">
                    <span class="welcome-text">Xin chào,</span>
                    <span class="user-name"><?php echo $_SESSION['hoten']; ?></span>
                </div>
                <span class="dropdown-arrow">▼</span>
            </div>
            <div id="userDropdown" class="dropdown-content">
                <p class="dropdown-header">Tài khoản của tôi</p>
                <a href="profile.php" style="font-weight:bold; color:var(--accent);">Hồ sơ cá nhân</a>
                <hr>
                <a href="backend/logout.php" class="logout-item">Đăng xuất</a>
            </div>
        </div>
    </header>

    <section class="content">
        <h2 style="margin-bottom: 20px; color: var(--sidebar-bg);">Hồ Sơ Của Tôi</h2>
        
        <div class="profile-container">
            <div class="profile-left">
                <img src="images/<?php echo !empty($userParams['AnhDaiDien']) ? $userParams['AnhDaiDien'] : 'default.png'; ?>" class="large-avatar" alt="Profile Picture">
                <h3 style="margin-bottom: 5px;"><?php echo $userParams['HoTen']; ?></h3>
                <p style="color: #777; margin-bottom: 20px;"><?php echo $_SESSION['user']; ?></p>
                
               
            </div>

            <div class="profile-right">
                <div class="profile-info-group">
                    <label>Mã Nhân Viên (CCCD)</label>
                    <input type="text" value="<?php echo $userParams['CCCD']; ?>" readonly>
                </div>
                <div class="profile-info-group">
                    <label>Họ và Tên</label>
                    <input type="text" value="<?php echo $userParams['HoTen']; ?>" readonly>
                </div>
                <div class="profile-info-group">
                    <label>Email</label>
                    <input type="text" value="<?php echo $userParams['Email']; ?>" readonly>
                </div>
                <div class="profile-info-group">
                    <label>Số Điện Thoại</label>
                    <input type="text" value="<?php echo $userParams['SoDienThoai']; ?>" readonly>
                </div>
                <div class="profile-info-group">
                    <label>Ngày Bắt Đầu Làm</label>
                    <input type="text" value="<?php echo $userParams['NgayBatDauLam']; ?>" readonly>
                </div>
                
                <p style="font-size: 13px; color: #f5564bff; margin-top: 10px;">
                    * Để chỉnh sửa thông tin cá nhân, vui lòng liên hệ bộ phận Admin.
                </p>
            </div>
        </div>
    </section>
</div>

<script>
    function updateTime() {
      const now = new Date();
      document.getElementById("time").textContent = now.toLocaleString();
    }
    setInterval(updateTime, 1000);
    
    function toggleDropdown() {
        document.getElementById("userDropdown").classList.toggle("show");
    }
    window.onclick = function(event) {
        if (!event.target.closest('.user-info')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) openDropdown.classList.remove('show');
            }
        }
    }
    // Hàm thu gọn/hiện sidebar
        function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const main = document.querySelector('.main');
        
        sidebar.classList.toggle('collapsed');
        if (main) main.classList.toggle('expanded');

        // Lưu trạng thái để khi F5 không bị mất
        localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
    }

    // Giữ trạng thái khi tải lại trang
    document.addEventListener("DOMContentLoaded", function() {
        const savedState = localStorage.getItem('sidebarState');
        if (savedState === 'collapsed') {
            document.getElementById('sidebar').classList.add('collapsed');
            const main = document.querySelector('.main');
            if (main) main.classList.add('expanded');
        }
    });
</script>
</body>
</html>