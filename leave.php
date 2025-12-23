<?php
include 'backend/auth.php';
include 'backend/db.php';
checkPermission(['NhanVien', 'QuanLy', 'GiamDoc', 'Admin']);

// Lấy quyền và Mã NV
$role = $_SESSION['role'];
$myID = $_SESSION['id']; // Đảm bảo login_action.php đã lưu $_SESSION['user_id'] = MaTaiKhoan

// LOGIC LẤY DỮ LIỆU
if ($role == 'GiamDoc') {
    // Giám đốc: Xem tất cả đơn (Sắp xếp đơn chờ duyệt lên đầu)
    $sql = "SELECT np.*, nv.HoTen, pb.TenPB 
            FROM nghiphep np 
            JOIN thongtinnguoidung nv ON np.MaNhanVien = nv.MaTaiKhoan
            JOIN congtac ct ON nv.MaTaiKhoan = ct.MaNhanVien
            LEFT JOIN thongtinphongban pb ON ct.MaPB = pb.MaPB
            ORDER BY FIELD(np.TrangThai, 'Chờ duyệt') DESC, np.NgayTao DESC";
} else {
    // Nhân viên/Quản lý: Chỉ xem đơn của mình
    $sql = "SELECT * FROM nghiphep WHERE MaNhanVien = '$myID' ORDER BY NgayTao DESC";
}
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <title>Quản lý nghỉ phép</title>
    <link rel="stylesheet" href="css/leave.css">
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
                <?php $avatarFile = !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'default.png'; ?>
                <img src="images/<?php echo $avatarFile; ?>" alt="Avatar" class="user-avatar">
                <span class="welcome">Xin chào, <b><?php echo htmlspecialchars($_SESSION['hoten']); ?></b></span>      
                <span class="dropdown-arrow">▼</span>
            </div>
            <div id="userDropdown" class="dropdown-content">
                <p class="dropdown-header">Tài khoản</p>
                <a href="profile.php">Hồ sơ cá nhân</a>
                <hr>
                <a href="backend/logout.php" class="logout-item">Đăng xuất</a>
            </div>
        </div>
    </header>


    <h2>📋 Quản Lý Nghỉ Phép</h2>

    <div class="leave-container">
        
        <?php if ($role != 'GiamDoc') { ?>
        <div class="leave-form">
            <h3>📝 Đăng ký nghỉ mới</h3>
            <form action="backend/leave_action.php" method="POST">
                <input type="hidden" name="action" value="create_request">
                
                <div class="form-group">
                    <label>Từ ngày:</label>
                    <input type="date" name="ngayBatDau" required>
                </div>
                <div class="form-group">
                    <label>Đến ngày:</label>
                    <input type="date" name="ngayKetThuc" required>
                </div>
                <div class="form-group">
                    <label>Lý do nghỉ:</label>
                    <textarea name="lyDo" rows="4" placeholder="Nhập lý do..." required></textarea>
                </div>

                <button type="submit" class="btn-submit">Gửi đơn</button>
            </form>
        </div>
        <?php } ?>

        <div class="leave-list" style="<?php echo ($role == 'GiamDoc') ? 'flex:1;' : ''; ?>">
            <h3>
                <?php echo ($role == 'GiamDoc') ? '🔍 Danh sách cần duyệt' : '🕒 Lịch sử nghỉ phép'; ?>
            </h3>
            
            <table>
                <thead>
                    <tr>
                        <?php if ($role == 'GiamDoc') echo "<th>Nhân viên</th><th>Phòng</th>"; ?>
                        <th>Ngày nghỉ</th>
                        <th>Lý do</th>
                        <th>Trạng thái</th>
                        <?php if ($role == 'GiamDoc') echo "<th>Hành động</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { 
                            $bgClass = '';
                            if($row['TrangThai'] == 'Chờ duyệt') $bgClass = 'bg-pending';
                            elseif($row['TrangThai'] == 'Đã duyệt') $bgClass = 'bg-approved';
                            else $bgClass = 'bg-rejected';
                    ?>
                        <tr>
                            <?php if ($role == 'GiamDoc') { ?>
                                <td>
                                    <b><?php echo htmlspecialchars($row['HoTen']); ?></b><br>
                                    <small><?php echo $row['MaNhanVien']; ?></small>
                                </td>
                                <td><?php echo $row['TenPB']; ?></td>
                            <?php } ?>

                            <td>
                                <?php echo date('d/m/y', strtotime($row['NgayBatDau'])); ?> - 
                                <?php echo date('d/m/Y', strtotime($row['NgayKetThuc'])); ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['LyDo']); ?></td>
                            <td><span class="badge <?php echo $bgClass; ?>"><?php echo $row['TrangThai']; ?></span></td>

                            <?php if ($role == 'GiamDoc') { ?>
                                <td>
                                    <?php if ($row['TrangThai'] == 'Chờ duyệt') { ?>
                                        <form action="backend/leave_action.php" method="POST" style="display:flex;">
                                            <input type="hidden" name="maDon" value="<?php echo $row['MaDon']; ?>">
                                            <button type="submit" name="action" value="approve" class="btn-approve">✔</button>
                                            <button type="submit" name="action" value="reject" class="btn-reject">✖</button>
                                        </form>
                                    <?php } else { echo "-"; } ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php }} else { echo "<tr><td colspan='6' style='text-align:center'>Chưa có dữ liệu</td></tr>"; } ?>
                </tbody>
            </table>
        </div>
    </div>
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
                if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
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