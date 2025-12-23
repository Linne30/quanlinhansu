<?php

include 'backend/auth.php'; // Gọi bảo vệ
include 'backend/db.php';

checkPermission(['QuanLy', 'GiamDoc', 'Admin']); 

// ... Code SQL và HTML bên dưới giữ nguyên ...


$sql = "SELECT * FROM thongtinphongban";
$result = $conn->query($sql);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <title>Quản lý Phòng Ban</title>
  <link rel="stylesheet" href="css/department.css">
  <style>
      /* Style bổ sung cho form nhập liệu nằm bên phải hoặc dưới */
      .content { display: flex; gap: 20px; }
      .table-container { flex: 2; }
      .details { flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); height: fit-content; }
      .details input, .details textarea { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
      .details label { font-weight: bold; display: block; margin-bottom: 5px; }
      .btn { padding: 8px 15px; border: none; color: white; cursor: pointer; border-radius: 4px; margin-right: 5px; }
  </style>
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

    <h2>Danh mục Phòng Ban</h2>

    <div class="content">
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Mã PB</th>
              <th>Tên Phòng Ban</th>
              <th>Mô tả</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $ma = $row['MaPB'];
                    $ten = htmlspecialchars($row['TenPB']);
                    $moTa = htmlspecialchars($row['MoTa']); // Giả sử có cột MoTa
                    echo "<tr onclick=\"fillForm('$ma', '$ten', '$moTa')\">
                            <td>$ma</td>
                            <td>$ten</td>
                            <td>$moTa</td>
                          </tr>";
                }
            } else { echo "<tr><td colspan='3'>Trống</td></tr>"; }
            ?>
          </tbody>
        </table>
      </div>

      <div class="details">
        <h3>Cập nhật Phòng Ban</h3>
        <form action="backend/department_action.php" method="POST">
            <label>Mã Phòng Ban:</label>
            <input type="text" id="maPhong" name="maPhong" placeholder="Nhập mã (VD: PB01)">
            
            <label>Tên Phòng Ban:</label>
            <input type="text" id="tenPhong" name="tenPhong" required placeholder="VD: Phòng Kế Toán">

            <label>Mô tả chức năng:</label>
            <textarea name="moTa" id="moTa" rows="3"></textarea>

            <div style="margin-top:10px;">
              <button type="submit" name="action" value="add" class="btn" style="background:#27ae60">Thêm</button>
              <button type="submit" name="action" value="edit" class="btn" style="background:#f39c12">Sửa</button>
              <button type="submit" name="action" value="delete" class="btn" style="background:#c0392b" onclick="return confirm('Xóa phòng này?');">Xóa</button>
            </div>
            <button type="button" onclick="document.forms[0].reset()" style="margin-top:10px; background:none; border:none; text-decoration:underline; cursor:pointer;">Làm mới</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function fillForm(ma, ten, mota) {
      document.getElementById('maPhong').value = ma;
      document.getElementById('tenPhong').value = ten;
      document.getElementById('moTa').value = mota;
    }
    setInterval(() => { document.getElementById("time").textContent = new Date().toLocaleString(); }, 1000);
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