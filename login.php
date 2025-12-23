<?php
session_start();
// Nếu đã đăng nhập rồi thì chuyển thẳng vào dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashbroad.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập hệ thống HR</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

    <div class="left-panel">
        <img src="images/icons8-human-resources-68.png" alt="Illustration" style="width: 200px; height: auto;">
        <h1>HR SYSTEM</h1>
        <p>Hệ thống Quản lý Nhân sự </p>
    </div>

    <div class="right-panel">
        <div class="login-wrapper">
            <div class="login-header">
                <img src="images/logo.png" alt="Logo">
                <h2>Xin chào trở lại!</h2>
                <p>Vui lòng đăng nhập để tiếp tục</p>
            </div>

            <?php if(isset($_GET['error'])) { ?>
                <div class="error-msg">
                    ⚠️ <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php } ?>

            <form action="backend/login_action.php" method="POST">
                
                <div class="form-group">
                    <img src="images/icons8-user-60.png" class="input-icon" alt="">
                    <input type="text" name="username" placeholder="Tên đăng nhập" required>
                </div>

                <div class="form-group">
                    <img src="images/icons8-password-48.png" class="input-icon" alt="">
                    <input type="password" name="password" placeholder="Mật khẩu" id="password" required>
                    <img src="images/icons8-eye-24.png" alt="Show/Hide" class="eye-icon" id="toggleEye">
                </div>

                <button type="submit">Đăng nhập</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('toggleEye');
            const pwd = document.getElementById('password');
            
            if (!toggle || !pwd) return;

            toggle.addEventListener('click', function () {
                const isHidden = pwd.type === 'password';
                pwd.type = isHidden ? 'text' : 'password';
                
                // Hiệu ứng mờ khi click để người dùng biết đã tương tác
                toggle.style.opacity = isHidden ? '1' : '0.5';
            });
        });
    </script>
</body>
</html>