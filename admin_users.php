<?php
include 'backend/auth.php';
include 'backend/db.php';
checkPermission(['Admin']); // Chỉ Admin được vào
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$msg = "";

// --- XỬ LÝ: THÊM MỚI & CẬP NHẬT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    // Lấy dữ liệu từ form
    $maNV = trim($_POST['maNV']);
    $hoTen = trim($_POST['hoTen']);
    $username = trim($_POST['username']);
    $password = $_POST['password']; // Nếu để trống nghĩa là không đổi pass (khi sửa)
    $quyen = $_POST['quyen'];

    if ($action == 'add') {
        // 1. Kiểm tra trùng lặp
        $check = $conn->query("SELECT MaTaiKhoan FROM taikhoan WHERE TenDangNhap='$username' OR MaTaiKhoan='$maNV'");
        if ($check->num_rows > 0) {
            $msg = "<div class='alert error'>Lỗi: Mã nhân viên hoặc Tên đăng nhập đã tồn tại!</div>";
        } else {
            // 2. Thêm vào bảng Thông Tin Người Dùng trước
            $stmt1 = $conn->prepare("INSERT INTO thongtinnguoidung (MaTaiKhoan, HoTen, TrangThai, AnhDaiDien, NgayBatDauLam) VALUES (?, ?, 'Đang làm', 'default.png', CURDATE())");
            $stmt1->bind_param("ss", $maNV, $hoTen);

            // 3. Thêm vào bảng Tài Khoản
            $stmt2 = $conn->prepare("INSERT INTO taikhoan (MaTaiKhoan, TenDangNhap, MatKhau, Quyen) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("ssss", $maNV, $username, $password, $quyen);

            // 4. Tạo bản ghi Công Tác mặc định (để không bị lỗi hiển thị)
            $stmt3 = $conn->prepare("INSERT INTO congtac (MaNhanVien, NgayBatDau) VALUES (?, CURDATE())");
            $stmt3->bind_param("s", $maNV);

            if ($stmt1->execute() && $stmt2->execute() && $stmt3->execute()) {
                $msg = "<div class='alert success'>Thêm tài khoản thành công!</div>";
            } else {
                $msg = "<div class='alert error'>Lỗi hệ thống: " . $conn->error . "</div>";
            }
        }
    } elseif ($action == 'edit') {
        // Cập nhật Thông tin
        $stmt1 = $conn->prepare("UPDATE thongtinnguoidung SET HoTen = ? WHERE MaTaiKhoan = ?");
        $stmt1->bind_param("ss", $hoTen, $maNV);
        $stmt1->execute();

        // Cập nhật Quyền
        $stmt2 = $conn->prepare("UPDATE taikhoan SET Quyen = ? WHERE MaTaiKhoan = ?");
        $stmt2->bind_param("ss", $quyen, $maNV);
        $stmt2->execute();

        // Nếu có nhập mật khẩu mới thì cập nhật, không thì thôi
        if (!empty($password)) {
            $stmt3 = $conn->prepare("UPDATE taikhoan SET MatKhau = ? WHERE MaTaiKhoan = ?");
            $stmt3->bind_param("ss", $password, $maNV);
            $stmt3->execute();
        }
        $msg = "<div class='alert success'>Cập nhật thành công!</div>";
    }
}

// --- XỬ LÝ: XÓA ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    if ($id != $_SESSION['id']) { // Không cho tự xóa mình
        $conn->query("DELETE FROM thongtinnguoidung WHERE MaTaiKhoan = '$id'");
        $msg = "<div class='alert success'>Đã xóa tài khoản $id!</div>";
    } else {
        $msg = "<div class='alert error'>Không thể tự xóa tài khoản đang đăng nhập!</div>";
    }
}

// --- LẤY DANH SÁCH HIỂN THỊ ---
$sql = "SELECT tk.*, nv.HoTen, nv.AnhDaiDien 
        FROM taikhoan tk 
        JOIN thongtinnguoidung nv ON tk.MaTaiKhoan = nv.MaTaiKhoan
        ORDER BY tk.Quyen = 'Admin' DESC, nv.HoTen ASC";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <title>Quản lý tài khoản</title>
    <link rel="stylesheet" href="css/admin.css">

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

        <h2>🛡️ Quản Trị Hệ Thống</h2>

        <?php echo $msg; ?>

        <div class="card">
            <div style="overflow: hidden;">
                <h3 style="float: left;">Danh sách tài khoản</h3>
                <button onclick="openModal('add')" class="btn-add-new">➕ Thêm tài khoản</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Mã NV</th>
                        <th>Họ Tên</th>
                        <th>Tên Đăng Nhập</th>
                        <th>Quyền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) {
                        // Chuẩn bị dữ liệu JSON để sửa
                        $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td><img src="images/<?php echo $row['AnhDaiDien']; ?>"
                                    style="width:35px; height:35px; border-radius:50%; object-fit:cover;"></td>
                            <td><b><?php echo $row['MaTaiKhoan']; ?></b></td>
                            <td><?php echo $row['HoTen']; ?></td>
                            <td style="color:#2980b9;"><?php echo $row['TenDangNhap']; ?></td>
                            <td>
                                <?php
                                $color = ($row['Quyen'] == 'Admin') ? '#c0392b' : (($row['Quyen'] == 'GiamDoc') ? '#8e44ad' : (($row['Quyen'] == 'QuanLy') ? '#d35400' : '#27ae60'));
                                echo "<span style='color:$color; font-weight:bold'>{$row['Quyen']}</span>";
                                ?>
                            </td>
                            <td>
                                <button onclick="openModal('edit', <?php echo $jsonData; ?>)" class="btn-action btn-reset"
                                    style="background:#f39c12;">✏️ Sửa</button>
                                <?php if ($row['MaTaiKhoan'] != $_SESSION['id']) { ?>
                                    <a href="admin_users.php?delete_id=<?php echo $row['MaTaiKhoan']; ?>"
                                        class="btn-action btn-delete"
                                        onclick="return confirm('CẢNH BÁO: Xóa nhân viên này sẽ mất hết dữ liệu liên quan. Tiếp tục?')">🗑️
                                        Xóa</a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="userModal" class="modal">
        <div class="modal-content">
            <span class="btn-close" onclick="closeModal()">&times;</span>
            <h3 id="modalTitle" style="text-align:center; color:#2c3e50;">Thêm tài khoản mới</h3>

            <form method="POST" action="">
                <input type="hidden" name="action" id="formAction" value="add">

                <div class="form-group">
                    <label>Mã Nhân Viên (*):</label>
                    <input type="text" name="maNV" id="maNV" required placeholder="VD: NV1011">
                </div>

                <div class="form-group">
                    <label>Họ và Tên (*):</label>
                    <input type="text" name="hoTen" id="hoTen" required placeholder="Nhập họ tên đầy đủ">
                </div>

                <div class="form-group">
                    <label>Tên đăng nhập (*):</label>
                    <input type="text" name="username" id="username" required>
                </div>

                <div class="form-group">
                    <label>Mật khẩu:</label>
                    <input type="password" name="password" id="password"
                        placeholder="Nhập mật khẩu (Để trống nếu không đổi)">
                </div>

                <div class="form-group">
                    <label>Quyền hạn:</label>
                    <select name="quyen" id="quyen">
                        <option value="NhanVien">Nhân Viên</option>
                        <option value="QuanLy">Quản Lý (Trưởng/Phó phòng)</option>
                        <option value="GiamDoc">Giám Đốc</option>
                        <option value="Admin">Admin Hệ Thống</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary" id="btnSubmit">Lưu Thông Tin</button>
            </form>
        </div>
    </div>

    <script>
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

        // Xử lý Modal
        function openModal(mode, data = null) {
            document.getElementById('userModal').style.display = 'block';

            if (mode === 'add') {
                document.getElementById('modalTitle').innerText = 'Thêm tài khoản mới';
                document.getElementById('formAction').value = 'add';
                document.getElementById('btnSubmit').innerText = 'Tạo tài khoản';

                // Reset form
                document.getElementById('maNV').value = '';
                document.getElementById('maNV').readOnly = false; // Cho nhập
                document.getElementById('maNV').style.background = '#fff';

                document.getElementById('hoTen').value = '';
                document.getElementById('username').value = '';
                document.getElementById('username').readOnly = false;
                document.getElementById('password').required = true; // Bắt buộc nhập pass khi tạo mới
                document.getElementById('password').placeholder = "Nhập mật khẩu...";
                document.getElementById('quyen').value = 'NhanVien';
            }
            else if (mode === 'edit') {
                document.getElementById('modalTitle').innerText = 'Cập nhật tài khoản';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('btnSubmit').innerText = 'Lưu thay đổi';

                // Điền dữ liệu cũ
                document.getElementById('maNV').value = data.MaTaiKhoan;
                document.getElementById('maNV').readOnly = true; // Không cho sửa mã
                document.getElementById('maNV').style.background = '#eee'; // Xám đi để biết là readonly

                document.getElementById('hoTen').value = data.HoTen;

                document.getElementById('username').value = data.TenDangNhap;
                document.getElementById('username').readOnly = true; // Thường không cho đổi username để tránh lỗi hệ thống

                document.getElementById('password').required = false; // Không bắt buộc khi sửa
                document.getElementById('password').placeholder = "Để trống nếu không muốn đổi mật khẩu";

                document.getElementById('quyen').value = data.Quyen;
            }
        }

        function closeModal() {
            document.getElementById('userModal').style.display = 'none';
        }

        // Đóng modal khi click ra ngoài
        window.onclick = function (event) {
            if (event.target == document.getElementById('userModal')) {
                closeModal();
            }
        }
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