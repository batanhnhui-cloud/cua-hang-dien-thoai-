<?php
require_once 'bootstrap.php';
$auth->protect();
$list_don_hang = $orderRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Đơn hàng - Sun Admin</title>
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
            <a href="don_hang_admin.php" class="active"><i class="fas fa-shopping-cart"></i> Đơn hàng</a>
            <a href="tai_khoan_admin.php"><i class="fas fa-users"></i> Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Thoát</a>
    </div>

    <div class="container" style="max-width: 1200px;">
        <h2><i class="fas fa-shopping-basket"></i> Danh sách Đơn hàng</h2>
        <a href="create_don_hang_admin.php" class="btn-add-new">+ Tạo đơn thủ công</a>

        <table>
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($list_don_hang as $dh): 
                    $color = 'orange';
                    if($dh->trang_thai == 'Hoàn thành') $color = 'green';
                    if($dh->trang_thai == 'Đã hủy') $color = 'red';
                    if($dh->trang_thai == 'Đang giao hàng') $color = 'blue';
                ?>
                <tr>
                    <td><strong><?= $dh->ma_don_hang; ?></strong><br><small style="color:#777"><?= date('d/m H:i', strtotime($dh->ngay_dat_hang)); ?></small></td>
                    <td style="white-space: pre-line; font-size:13px;"><?= htmlspecialchars($dh->thong_tin_nguoi_mua); ?></td>
                    <td style="color:#d35400; font-weight:bold;"><?= number_format($dh->tong_tien, 0, ',', '.'); ?> ₫</td>
                    <td><span style="color:<?= $color ?>; font-weight:bold;"><?= $dh->trang_thai ?></span></td>
                    <td>
                        <a href="edit_don_hang.php?id=<?= $dh->id ?>" class="btn btn-info"><i class="fas fa-edit"></i> Sửa</a>
                        <a onclick="return confirm('Xóa đơn này?')" href="delete_don_hang.php?id=<?= $dh->id ?>" class='btn btn-danger'><i class="fas fa-trash"></i> Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>