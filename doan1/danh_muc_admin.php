<?php
require_once 'bootstrap.php';
$auth->protect();
$list_danh_muc = $categoryRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Hãng SX - Sun Admin</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="navbar">
        <div class="menu">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Tổng quan</a>
            <a href="san_pham_admin.php"><i class="fas fa-mobile-alt"></i> Sản phẩm</a>
            <a href="danh_muc_admin.php" class="active"><i class="fas fa-tags"></i> Hãng SX</a>
            <a href="don_hang_admin.php"><i class="fas fa-shopping-cart"></i> Đơn hàng</a>
            <a href="tai_khoan_admin.php"><i class="fas fa-users"></i> Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Thoát</a>
    </div>

    <div class="container" style="max-width: 800px;">
        <h2><i class="fas fa-tags"></i> Quản lý Hãng Sản Xuất</h2>
        
        <div style="background: #fff5e6; padding: 20px; border-radius: 10px; border: 1px solid #ffe0b2; margin-bottom: 20px;">
            <form action="xu_ly_them_danh_muc.php" method="POST" style="display: flex; gap: 10px;">
                <input type="text" name="ten_danh_muc" placeholder="Nhập tên hãng mới (VD: Black Shark)..." required style="flex:1; margin:0; border:1px solid #ffcc80;">
                <button type="submit" class="btn-add-new" style="margin:0; font-size:14px;">+ Thêm Hãng</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="10%">ID</th>
                    <th>Tên Hãng</th>
                    <th width="20%">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($list_danh_muc as $dm): ?>
                <tr>
                    <td>#<?= $dm->id; ?></td>
                    <td><strong><?= htmlspecialchars($dm->ten_danh_muc); ?></strong></td>
                    <td>
                        <a onclick="return confirm('Xóa hãng này?')" href="delete_danh_muc.php?id=<?= $dm->id ?>" class='btn btn-danger'><i class="fas fa-trash"></i> Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>