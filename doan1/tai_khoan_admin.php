<?php
require_once 'bootstrap.php';
$auth->protect();
$list_tai_khoan = $userRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Tài khoản - Sun Admin</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <div class="menu">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Tổng quan</a>
            <a href="san_pham_admin.php"><i class="fas fa-mobile-alt"></i> Sản phẩm</a>
            <a href="danh_muc_admin.php"><i class="fas fa-tags"></i> Hãng SX</a>
            <a href="don_hang_admin.php"><i class="fas fa-shopping-cart"></i> Đơn hàng</a>
            <a href="tai_khoan_admin.php" class="active"><i class="fas fa-users"></i> Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Thoát</a>
    </div>

    <div class="container">
        <h2><i class="fas fa-user-shield"></i> Quản lý Admin</h2>
        <a href="create_tai_khoan.php" class="btn-add-new">+ Thêm tài khoản</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($list_tai_khoan as $tk): ?>
                <tr>
                    <td>#<?= $tk->id; ?></td>
                    <td><strong><?= htmlspecialchars($tk->ten_dang_nhap); ?></strong></td>
                    <td>
                        <a href="edit_tai_khoan.php?id=<?= $tk->id ?>" class="btn btn-info"><i class="fas fa-edit"></i> Sửa</a>
                        <?php if ($_SESSION['email'] != $tk->ten_dang_nhap): ?>
                            <a onclick="return confirm('Xóa tài khoản này?')" href="delete_tai_khoan.php?id=<?= $tk->id ?>" class='btn btn-danger'><i class="fas fa-trash"></i> Xóa</a>
                        <?php else: ?>
                            <span style="color:#777; font-size:13px;">(Đang dùng)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>