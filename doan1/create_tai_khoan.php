<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ trang
?>
<!doctype html>
<html lang="vi">
<head>
  <title>Thêm tài khoản mới</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="CSS/styles_admin.css">
  <link rel="stylesheet" href="CSS/form_styles.css"> 
</head>
<body>
  <div class="navbar">
    <div class="menu">
      <a href="san_pham_admin.php">Danh mục sản phẩm</a>
      <a href="don_hang_admin.php">Danh mục đơn hàng</a>
      <a href="tai_khoan_admin.php">Quản lý tài khoản</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

  <div class="container form-container">
    <h2>Thêm tài khoản Admin mới</h2>
    <?php if (isset($_GET['error'])): ?>
        <p style="color: red; background: #ffebee; padding: 10px; border-radius: 5px;">
            <?= htmlspecialchars($_GET['error']); ?>
        </p>
    <?php endif; ?>

    <form action="xu_ly_them_tai_khoan.php" method="POST">
      
      <div class="form-group">
        <label for="ten_dang_nhap">Tên đăng nhập:</label>
        <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required>
      </div>
      
      <div class="form-group">
        <label for="mat_khau">Mật khẩu:</label>
        <input type="password" id="mat_khau" name="mat_khau" required>
      </div>

      <button type="submit" name="submit" class="btn-submit">Thêm tài khoản</button>
    </form>
  </div>
</body>
</html>