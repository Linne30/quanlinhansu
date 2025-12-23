<?php
include 'backend/auth.php';
include 'backend/db.php';
checkPermission(['QuanLy', 'GiamDoc', 'Admin']);
// Lấy danh sách chi nhánh
$sql = "SELECT * FROM chinhanh";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <title>Quản lý chi nhánh</title>
  <link rel="stylesheet" href="css/branch.css">

</head>
<body>
<?php $role = isset($_SESSION['role']) ? $_SESSION['role'] : ''; ?>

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

    <div class="branch-container">
      <div class="branch-list">
        <h3>Danh sách chi nhánh</h3>
        <table class="branch-table">
          <thead>
            <tr>
              <th>Mã Chi Nhánh</th>
              <th>Tên Chi Nhánh</th>
              <th>Tỉnh/Thành</th>
              <th>Ngày tạo</th>
              <th>Số điện thoại</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Tạo tham số cho JS
                    $ma = $row['MaChiNhanh'];
                    $ten = htmlspecialchars($row['TenChiNhanh'], ENT_QUOTES);
                    $tinh = htmlspecialchars($row['Tinh'], ENT_QUOTES);
                    $sdt = $row['SoDienThoai'];
                    
                    echo "<tr onclick=\"showDetails('$ma', '$ten', '$tinh', '$sdt')\">
                            <td>{$row['MaChiNhanh']}</td>
                            <td>{$row['TenChiNhanh']}</td>
                            <td>{$row['Tinh']}</td>
                            <td>{$row['NgayTaoChiNhanh']}</td>
                            <td>{$row['SoDienThoai']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Chưa có chi nhánh nào</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <div class="details">
        <h3>Thông tin chi nhánh</h3>
        <form action="backend/branch_action.php" method="POST">
            <div>
                <label>Mã Chi Nhánh:</label>
                <input type="text" id="MaCN" name="MaChiNhanh" placeholder="Tự động hoặc nhập mới">
            </div>
            <div>
                <label>Tên Chi Nhánh:</label>
                <input type="text" id="TenCN" name="TenChiNhanh" required>
            </div>
            <div>
                <label>Tỉnh/Thành:</label>
                <input type="text" id="Tinh" name="Tinh" required>
            </div>
            <div>
                <label>Số điện thoại:</label>
                <input type="text" id="SDT" name="SoDienThoai">
            </div>

            <div class="action-buttons" style="margin-top:20px;">
              <button type="submit" name="action" value="add" class="add-btn">Thêm</button>
              <button type="submit" name="action" value="edit" class="edit-btn">Sửa</button>
              <button type="submit" name="action" value="delete" class="delete-btn" onclick="return confirm('Xóa chi nhánh này?');">Xóa</button>
            </div>
        </form>
      </div>
    </div>
  </div>
  
  <script>
    function showDetails(ma, ten, tinh, sdt) {
        document.getElementById('MaCN').value = ma;
        document.getElementById('TenCN').value = ten;
        document.getElementById('Tinh').value = tinh;
        document.getElementById('SDT').value = sdt;
    }
    function updateTime() {
      const now = new Date();
      document.getElementById("time").textContent = now.toLocaleString();
    }
    setInterval(updateTime, 1000);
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