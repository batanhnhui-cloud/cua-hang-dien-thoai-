<?php
// admin_navbar.php

// Lấy tên file hiện tại (ví dụ: dashboard.php)
$current_page = basename($_SERVER['PHP_SELF']);

// Hàm kiểm tra để thêm class 'active'
function isActive($page_name) {
    global $current_page;
    return ($current_page === $page_name) ? 'active' : '';
}
?>
<div class="navbar">
    <div class="menu">
        <a href="dashboard.php" class="<?= isActive('dashboard.php') ?>">
            <i class="fas fa-tachometer-alt"></i> Tổng quan
        </a>
        <a href="san_pham_admin.php" class="<?= isActive('san_pham_admin.php') ?> <?= isActive('create_san_pham.php') ?> <?= isActive('edit_san_pham.php') ?>">
            <i class="fas fa-box"></i> Sản phẩm
        </a>
        <a href="danh_muc_admin.php" class="<?= isActive('danh_muc_admin.php') ?>">
            <i class="fas fa-tags"></i> Hãng (Danh mục)
        </a>
        <a href="don_hang_admin.php" class="<?= isActive('don_hang_admin.php') ?> <?= isActive('edit_don_hang.php') ?> <?= isActive('create_don_hang_admin.php') ?>">
            <i class="fas fa-shopping-cart"></i> Đơn hàng
        </a>
        <a href="tai_khoan_admin.php" class="<?= isActive('tai_khoan_admin.php') ?> <?= isActive('edit_tai_khoan.php') ?> <?= isActive('create_tai_khoan.php') ?>">
            <i class="fas fa-users"></i> Tài khoản
        </a>
    </div>
    
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="color: white; font-size: 13px;">Xin chào, Admin</span>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Thoát</a>
    </div>
</div>