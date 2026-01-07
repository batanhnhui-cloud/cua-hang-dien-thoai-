<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ

if (isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    
    // Lấy thông tin người dùng đang đăng nhập
    $current_user = $userRepo->findByUsername($_SESSION['email']);

    // Bảo vệ tuyệt đối: Không cho phép xóa chính mình,
    // ngay cả khi ai đó cố tình gọi URL
    if ($current_user && $current_user->id == $id_to_delete) {
        die("Lỗi: Bạn không thể xóa tài khoản của chính mình.");
    }
    
    // Tiến hành xóa
    $userRepo->delete($id_to_delete);
}

// Quay về trang quản lý
header('Location: tai_khoan_admin.php');
exit;
?>