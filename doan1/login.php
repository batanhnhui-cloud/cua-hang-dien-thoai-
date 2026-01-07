<?php
require_once 'bootstrap.php'; 
$error_message = '';

// Xử lý logic đăng nhập
if (isset($_POST['submit'])) {
    $tai_khoan = $_POST['tai_khoan'];
    $password = $_POST['password'];

    if ($auth->login($tai_khoan, $password)) {
        header('Location: dashboard.php'); // Chuyển hướng về Dashboard mới
        exit();
    } else {
        $error_message = 'Tên đăng nhập hoặc mật khẩu không đúng!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Hệ Thống - Sun Mobile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/login_styles.css">
</head>
<body>
    
    <div class="login-wrapper">
        <div class="login-card">
            <div class="brand-logo">
                <i class="fas fa-sun"></i> Sun<span>Mobile</span>
            </div>
            <h3>Đăng Nhập Quản Trị</h3>
            <p class="subtitle">Vui lòng nhập thông tin admin để tiếp tục</p>

            <?php if (!empty($error_message)): ?>
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <div class="icon"><i class="fas fa-user"></i></div>
                    <input type="text" id="tai_khoan" name="tai_khoan" placeholder="Tên đăng nhập" required>
                </div>

                <div class="input-group">
                    <div class="icon"><i class="fas fa-lock"></i></div>
                    <input type="password" id="password" name="password" placeholder="Mật khẩu" required>
                </div>

                <button type="submit" name="submit" class="btn-login">
                    ĐĂNG NHẬP <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="footer-link">
                <a href="trang_chu.php">← Quay về Trang chủ bán hàng</a>
            </div>
        </div>
    </div>

</body>
</html>