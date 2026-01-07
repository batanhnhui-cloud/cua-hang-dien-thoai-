<?php
// index.php
require_once 'bootstrap.php';
// Logic điều hướng dựa trên trạng thái đăng nhập
if($auth->isAdmin()) {
    header("Location: san_pham_admin.php");
} else {
    // Đã thay san_pham.php bằng trang_chu.php
    header("Location: trang_chu.php"); 
}
exit;
?>