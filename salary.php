<?php
include 'backend/auth.php';
include 'backend/db.php';
include 'backend/salary_action.php'


?>

<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8" />
  <title>Thống kê tiền lương</title>
  <link rel="stylesheet" href="css/salary.css">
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
    <div class="current-time">
        Thời gian: <span id="time"></span>
    </div>

    <div class="user-info">
        <div class="user-profile" onclick="toggleDropdown()">
            <?php 
                // Kiểm tra nếu có ảnh thì dùng, không thì dùng 'default.png' (chứ đừng để 'ttt' sẽ lỗi ảnh)
                $avatarFile = !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'default.png'; 
            ?>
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
</header>

    <div class="salary-container">
      <h2>Bảng lương nhân sự</h2>

      <form method="GET" action="" class="search-box">
        <select name="chinhanh">
          <option value="">-- Tất cả chi nhánh --</option>
          <?php
          if ($resBranch && $resBranch->num_rows > 0) {
            while ($b = $resBranch->fetch_assoc()) {
              $selected = ($filterBranch == $b['Tinh']) ? 'selected' : '';
              echo "<option value='{$b['Tinh']}' $selected>Chi nhánh {$b['Tinh']}</option>";
            }
          }
          ?>
        </select>

        <input type="text" name="keyword" placeholder="Nhập tên hoặc mã NV..."
          value="<?php echo htmlspecialchars($keyword); ?>" />

        <button type="submit" class="btn-search">🔍 Tìm kiếm</button>

        <a href="salary.php?export=excel&keyword=<?php echo urlencode($keyword); ?>&chinhanh=<?php echo urlencode($filterBranch); ?>"
          class="btn-excel">📊 Xuất Excel</a>
      </form>

      <table>
        <thead>
          <tr>
            <th>Mã NV</th>
            <th>Họ Tên</th>
            <th>Chi nhánh</th>
            <th>Chức vụ</th>
            <th>Hệ số</th>
            <th>Lương CB</th>
            <th>Tổng lương</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $tongQuyLuong = 0;
          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              $heSo = floatval($row['HeSoLuong']);
              $luongCoBan = floatval($row['LuongCoBan']);
              $tongLuong = $luongCoBan * $heSo;
              $tongQuyLuong += $tongLuong;

              echo "<tr>
                          <td>{$row['MaTaiKhoan']}</td>
                          <td>" . htmlspecialchars($row['HoTen']) . "</td>
                          <td>{$row['Tinh']}</td>
                          <td>{$row['TenChucVu']}</td>
                          <td>{$heSo}</td>
                          <td>" . number_format($luongCoBan) . " đ</td>
                          <td style='color:#c0392b; font-weight:bold;'>" . number_format($tongLuong) . " đ</td>
                        </tr>";
            }
            // Dòng tổng cộng
            echo "<tr class='total-row'>
                      <td colspan='6' style='text-align:right; padding-right:20px;'>TỔNG CHI TRẢ THÁNG:</td>
                      <td>" . number_format($tongQuyLuong) . " VND</td>
                    </tr>";
          } else {
            echo "<tr><td colspan='7' style='text-align:center; padding:20px;'>Không tìm thấy dữ liệu phù hợp</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function updateTime() {
      const now = new Date();
      document.getElementById("time").textContent = now.toLocaleString('vi-VN');
    }
    setInterval(updateTime, 1000);
    updateTime();
            /* Hàm bật/tắt menu */
        function toggleDropdown() {
            document.getElementById("userDropdown").classList.toggle("show");
        }

        /* Đóng menu nếu click ra bên ngoài */
        window.onclick = function(event) {
            if (!event.target.closest('.user-info')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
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