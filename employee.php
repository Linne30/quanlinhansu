<?php
// Bắt buộc đăng nhập
include 'backend/auth.php';
include 'backend/db.php';
checkPermission(['QuanLy', 'GiamDoc', 'Admin']);

// Lấy thông tin nhân viên + Chức vụ
$sql = "SELECT t.*, 
               cv.TenChucVu, 
               cv.MaChucVu
        FROM thongtinnguoidung t
        LEFT JOIN congtac ct ON t.MaTaiKhoan = ct.MaNhanVien
        LEFT JOIN chucvu cv ON ct.MaChucVu = cv.MaChucVu
        ORDER BY t.NgayBatDauLam DESC";

$result = $conn->query($sql);

// Lấy danh sách chức vụ cho Dropdown
$sqlChucVu = "SELECT * FROM chucvu";
$resultChucVu = $conn->query($sqlChucVu);
?>

<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8" />
  <title>Quản lý nhân sự</title>
  <link rel="stylesheet" href="css/employee.css">
</head>

<body>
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
        <a href="Department.php"
          class="<?php echo basename($_SERVER['PHP_SELF']) == 'Department.php' ? 'active' : ''; ?>">
          <span class="icon">📂</span>
          <span class="text">Quản lí phòng ban</span>
        </a>
        <a href="employee.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'employee.php' ? 'active' : ''; ?>">
          <span class="icon">👥</span>
          <span class="text">Quản lí nhân viên</span>
        </a>
      <?php } ?>

      <?php if (in_array($role, ['GiamDoc'])) { ?>
        <?php if (!in_array($role, ['GiamDoc'])) { // Nếu chưa có divider ở trên thì thêm vào ?>
          <div class="divider">Tài chính</div>
        <?php } ?>
        <a href="salary.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'salary.php' ? 'active' : ''; ?>">
          <span class="icon">💰</span>
          <span class="text">Thống kê tiền lương</span>
        </a>
      <?php } ?>

      <?php if ($role == 'Admin') { ?>
        <div class="divider">Hệ thống</div>
        <a href="admin_users.php"
          class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : ''; ?>">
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
          <a href="login.php" class="logout-item">Đăng xuất</a>
        </div>
      </div>
    </header>

    <div class="dashboard-content">
      <div class="table-card">
        <h3>Danh sách nhân sự</h3>
        <table>
          <thead>
            <tr>
              <th>Avatar</th>
              <th>Mã NV</th>
              <th>Họ Tên</th>
              <th>Giới tính</th>
              <th>Chức vụ</th>
              <th>Địa chỉ</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $row['TenChucVu'] = $row['TenChucVu'] ?? 'Chưa phân công';
                // Xử lý ảnh: Nếu ko có thì dùng default.png
                $avatar = !empty($row['AnhDaiDien']) ? $row['AnhDaiDien'] : 'default.png';
                $row['AnhDaiDien'] = $avatar; // Gán lại để JS dùng
            
                $jsonData = json_encode($row, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                ?>
                <tr onclick='showDetails(<?php echo $jsonData; ?>)'>
                  <td><img src="images/<?php echo $avatar; ?>" class="avatar-cell"></td>
                  <td><strong><?php echo $row['MaTaiKhoan']; ?></strong></td>
                  <td><?php echo htmlspecialchars($row['HoTen']); ?></td>
                  <td><?php echo $row['GioiTinh']; ?></td>
                  <td
                    class="<?php echo (strpos(mb_strtolower($row['TenChucVu'], 'UTF-8'), 'giám đốc') !== false) ? 'badge-gd' : ''; ?>">
                    <?php echo $row['TenChucVu']; ?>
                  </td>
                  <td><?php echo $row['Tinh']; ?></td>
                </tr>
                <?php
              }
            } else {
              echo "<tr><td colspan='6' style='text-align:center;'>Không tìm thấy dữ liệu</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <div class="details">
        <h3>Hồ sơ chi tiết</h3>
        <form action="backend/employee_action.php" method="POST" id="employeeForm" enctype="multipart/form-data">

          <div class="avatar-preview-container">
            <img id="previewAvatar" src="images/default.png" alt="Avatar Preview">
            <div class="file-upload-wrapper">
              <label for="avatarInput" style="cursor:pointer; color:#3498db; font-weight:bold;">📸 Đổi ảnh</label>
              <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none;"
                onchange="previewFile()">
            </div>
          </div>

          <div class="form-group">
            <label>Mã nhân viên:</label>
            <input type="text" id="MaNV" name="MaNV" readonly placeholder="Tự động sinh mã" style="background:#eee;">
          </div>

          <div class="form-group">
            <label>Họ và tên <span style="color:red">*</span>:</label>
            <input type="text" id="TenNV" name="TenNV" required>
          </div>

          <div style="display:flex; gap:10px;">
            <div class="form-group" style="flex:1">
              <label>Giới tính:</label>
              <select id="GioiTinh" name="GioiTinh">
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
              </select>
            </div>
            <div class="form-group" style="flex:1">
              <label>Ngày sinh:</label>
              <input type="date" id="NgaySinh" name="NgaySinh" required>
            </div>
          </div>

          <div class="form-group"><label>CCCD:</label><input type="text" id="CCCD" name="CCCD" required></div>
          <div class="form-group"><label>SĐT:</label><input type="text" id="SoDienThoai" name="SoDienThoai" required>
          </div>
          <div class="form-group"><label>Email:</label><input type="email" id="Email" name="Email" required></div>
          <div class="form-group"><label>Địa chỉ:</label><input type="text" id="Tinh" name="Tinh" required></div>

          <div class="form-group">
            <label>Chức vụ:</label>
            <select id="MaChucVu" name="MaChucVu" required>
              <option value="">-- Chọn chức vụ --</option>
              <?php
              if ($resultChucVu && $resultChucVu->num_rows > 0) {
                $resultChucVu->data_seek(0);
                while ($cv = $resultChucVu->fetch_assoc()) {
                  echo "<option value='{$cv['MaChucVu']}'>{$cv['TenChucVu']}</option>";
                }
              }
              ?>
            </select>
          </div>

          <div class="actions">
            <button type="submit" name="action" value="add" class="btn-add" id="btnAdd">Thêm Mới</button>
            <button type="submit" name="action" value="edit" class="btn-edit" id="btnEdit">Cập Nhật</button>
            <button type="submit" name="action" value="delete" class="btn-del" id="btnDel"
              onclick="return confirm('Xóa nhân viên này?');">Xóa</button>
            <div class="export-group"
              style="width: 100%; margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px; display:flex; gap:10px; justify-content:center;">
              <a href="#" id="btnExportBoNhiem" class="btn-word"
                style="background:#2980b9; text-decoration:none; color:white; padding:8px 12px; border-radius:4px; font-size:13px; display:none; align-items:center;">
                📄 Xuất QĐ Bổ Nhiệm
              </a>
              <a href="#" id="btnExportHoSo" class="btn-word"
                style="background:#8e44ad; text-decoration:none; color:white; padding:8px 12px; border-radius:4px; font-size:13px; display:none; align-items:center;">
                📝 Xuất Hồ Sơ NV
              </a>
            </div>
          </div>

          <button type="button" class="btn-reset" onclick="resetForm()">Làm mới</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Hàm cập nhật form khi click vào bảng
    function showDetails(data) {
      document.getElementById('MaNV').value = data.MaTaiKhoan;
      document.getElementById('TenNV').value = data.HoTen;
      document.getElementById('GioiTinh').value = data.GioiTinh;
      document.getElementById('NgaySinh').value = data.NgaySinh;
      document.getElementById('CCCD').value = data.CCCD;
      document.getElementById('SoDienThoai').value = data.SoDienThoai;
      document.getElementById('Email').value = data.Email;
      document.getElementById('Tinh').value = data.Tinh;
      const btnBoNhiem = document.getElementById('btnExportBoNhiem');
      const btnHoSo = document.getElementById('btnExportHoSo');
      btnBoNhiem.href = 'backend/export_word.php?type=bonhiem&id=' + data.MaTaiKhoan;
      btnHoSo.href = 'backend/export_word.php?type=thongtin&id=' + data.MaTaiKhoan;

      // Hiện nút lên
      btnBoNhiem.style.display = 'inline-flex';
      btnHoSo.style.display = 'inline-flex';
      // Cập nhật ảnh
      const imgName = data.AnhDaiDien ? data.AnhDaiDien : 'default.png';
      document.getElementById('previewAvatar').src = 'images/' + imgName;

      if (data.MaChucVu) {
        document.getElementById('MaChucVu').value = data.MaChucVu;
      }

      // Logic Khóa Giám Đốc
      const btnDel = document.getElementById('btnDel');
      const btnEdit = document.getElementById('btnEdit');
      const chucvu = data.TenChucVu ? data.TenChucVu.toLowerCase() : "";

      if (chucvu.includes("giám đốc")) {
        btnDel.style.opacity = "0.5"; btnDel.style.pointerEvents = "none"; btnDel.innerText = "Đã Khóa";
      } else {
        btnEdit.style.opacity = "1"; btnEdit.style.pointerEvents = "auto";
        btnDel.style.opacity = "1"; btnDel.style.pointerEvents = "auto"; btnDel.innerText = "Xóa";
      }
    }

    // Hàm xem trước ảnh khi chọn file từ máy
    function previewFile() {
      const preview = document.getElementById('previewAvatar');
      const file = document.getElementById('avatarInput').files[0];
      const reader = new FileReader();

      reader.onloadend = function () {
        preview.src = reader.result;
      }

      if (file) {
        reader.readAsDataURL(file);
      } else {
        preview.src = "images/default.png";
      }
    }

    function resetForm() {
      document.getElementById("employeeForm").reset();
      document.getElementById('MaNV').value = "";
      document.getElementById('previewAvatar').src = "images/default.png"; // Reset ảnh về mặc định

      document.getElementById('btnDel').style.opacity = "1";
      document.getElementById('btnDel').style.pointerEvents = "auto";
      document.getElementById('btnDel').innerText = "Xóa";
      document.getElementById('btnExportBoNhiem').style.display = 'none';
    document.getElementById('btnExportHoSo').style.display = 'none';
    }

    function updateTime() {
      document.getElementById('time').textContent = new Date().toLocaleString('vi-VN');
    }
    setInterval(updateTime, 1000); updateTime();

    function toggleDropdown() { document.getElementById("userDropdown").classList.toggle("show"); }
    window.onclick = function (event) {
      if (!event.target.closest('.user-info')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
          if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
        }
      }
    }
    // slidebar toggle
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const main = document.querySelector('.main');

      sidebar.classList.toggle('collapsed');
      if (main) main.classList.toggle('expanded');

      // Lưu trạng thái để khi F5 không bị mất
      localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
    }

    // Giữ trạng thái khi tải lại trang
    document.addEventListener("DOMContentLoaded", function () {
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