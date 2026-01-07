<?php
require_once 'bootstrap.php';
$auth->protect();

if (isset($_POST['ten_danh_muc'])) {
    $categoryRepo->create($_POST['ten_danh_muc']);
}

// Kiểm tra xem request đến từ đâu
if (isset($_POST['from']) && $_POST['from'] == 'dashboard') {
    header("Location: dashboard.php");
} else {
    header("Location: danh_muc_admin.php");
}
exit;
?>