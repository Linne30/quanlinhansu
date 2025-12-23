<?php
// 1. Kết nối Database & Xác thực
include 'backend/auth.php';
include 'backend/db.php';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
// --- SỬA LỖI SQL TẠI ĐÂY ---
// Logic đúng: Từ Người dùng -> Join sang bảng Công Tác -> Từ Công Tác lấy tên Chi Nhánh, Phòng Ban
$sql = "SELECT 
            nv.HoTen, 
            nv.MaTaiKhoan, 
            cn.TenChiNhanh AS ChiNhanh,  -- Lấy tên chi nhánh chính xác từ bảng chinhanh
            pb.TenPB,                    -- Lấy tên phòng ban từ bảng thongtinphongban
            cv.TenChucVu
        FROM thongtinnguoidung nv
        -- BẮT BUỘC JOIN VỚI BẢNG CONGTAC (Nơi chứa thông tin làm việc)
        JOIN congtac ct ON nv.MaTaiKhoan = ct.MaNhanVien 
        -- Từ bảng công tác mới join ra các bảng khác
        LEFT JOIN chinhanh cn ON ct.MaChiNhanh = cn.MaChiNhanh
        LEFT JOIN thongtinphongban pb ON ct.MaPB = pb.MaPB
        LEFT JOIN chucvu cv ON ct.MaChucVu = cv.MaChucVu
        ORDER BY cn.TenChiNhanh, pb.TenPB, nv.HoTen";

$result = $conn->query($sql);

// 3. Xử lý dữ liệu sang dạng Mảng Cây (Tree Array)
$tree = [];
$totalEmployees = 0;
$statsBranch = []; 

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $totalEmployees++;
        
        // Xử lý dữ liệu trống nếu nhân viên chưa được xếp phòng
        $cn = !empty($row['ChiNhanh']) ? $row['ChiNhanh'] : "Chưa phân bổ";
        $pb = !empty($row['TenPB']) ? $row['TenPB'] : "Chưa vào phòng";
        
        // Đếm nhân sự cho từng chi nhánh
        if (!isset($statsBranch[$cn])) $statsBranch[$cn] = 0;
        $statsBranch[$cn]++;

        // Đưa vào mảng cây: Branch -> Dept -> Employee
        $tree[$cn][$pb][] = [
            'ten' => $row['HoTen'],
            'cv'  => $row['TenChucVu']
        ];
    }
}
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cấu trúc công ty</title>
    <link rel="stylesheet" href="css/dashbroad.css">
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

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-total">👥</div>
            <div class="stat-info">
                <h3>Tổng nhân sự</h3>
                <p><?php echo $totalEmployees; ?></p>
            </div>
        </div>
        
        <?php 
        $icons = ['icon-hn', 'icon-dn', 'icon-hcm', 'icon-total']; 
        $i = 0;
        foreach ($statsBranch as $branchName => $count) {
            $iconClass = isset($icons[$i]) ? $icons[$i] : 'icon-total';
            echo "<div class='stat-card'>
                    <div class='stat-icon $iconClass'>📍</div>
                    <div class='stat-info'>
                        <h3>$branchName</h3>
                        <p>$count</p>
                    </div>
                  </div>";
            $i++;
        }
        ?>
    </div>

    <section class="content">
        <div class="tree-container">
            <div class="tree-header">
                <h2>Cấu Trúc Công Ty</h2>
                <input type="text" id="searchTree" onkeyup="filterTree()" placeholder="🔍 Tìm kiếm nhân viên...">
            </div>

            <ul id="companyTree">
                <li>
                    <input type="checkbox" checked id="root">
                    <label for="root" class="label-root">🏢 CÔNG TY LHTV (Trụ Sở Chính)</label>
                    
                    <ul>
                        <?php 
                        if (empty($tree)) {
                            echo "<li style='padding:10px; color:red;'>Chưa có dữ liệu nhân sự phù hợp.</li>";
                        }
                        
                        $bCount = 0;
                        foreach ($tree as $branchName => $departments) { 
                            $bCount++;
                            $branchID = "branch_" . $bCount;
                            $branchTotal = $statsBranch[$branchName]; 
                        ?>
                            <li>
                                <input type="checkbox" id="<?php echo $branchID; ?>" checked> <label for="<?php echo $branchID; ?>" class="label-branch">
                                    📍 <?php echo $branchName; ?> (<?php echo $branchTotal; ?> NS)
                                </label>
                                
                                <ul>
                                    <?php 
                                    $dCount = 0;
                                    foreach ($departments as $deptName => $employees) { 
                                        $dCount++;
                                        $deptID = $branchID . "_dept_" . $dCount;
                                    ?>
                                        <li>
                                            <input type="checkbox" id="<?php echo $deptID; ?>">
                                            <label for="<?php echo $deptID; ?>" class="label-dept">
                                                📂 <?php echo $deptName; ?>
                                            </label>
                                            
                                            <ul>
                                                <?php foreach ($employees as $emp) { ?>
                                                    <li class="staff">
                                                        👤 <b><?php echo htmlspecialchars($emp['ten']); ?></b> 
                                                        <span style="font-size:12px; color:#888;"> - <?php echo $emp['cv'] ?? 'NV'; ?></span>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>
                    </ul>
                </li>
            </ul>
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
                if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
            }
        }
    }

    function filterTree() {
        var input, filter, ul, li, i, txtValue;
        input = document.getElementById('searchTree');
        filter = input.value.toUpperCase();
        ul = document.getElementById("companyTree");
        var staffs = document.getElementsByClassName("staff");

        // Reset hiển thị
        for (i = 0; i < staffs.length; i++) {
             staffs[i].style.display = "";
        }

        if (filter === "") return;

        for (i = 0; i < staffs.length; i++) {
            txtValue = staffs[i].textContent || staffs[i].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                staffs[i].style.display = "";
                // Mở các cấp cha
                var parentUL = staffs[i].parentElement;
                parentUL.style.display = "block";
                var grandParentLI = parentUL.parentElement;
                var grandParentUL = grandParentLI.parentElement;
                grandParentUL.style.display = "block";
            } else {
                staffs[i].style.display = "none";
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