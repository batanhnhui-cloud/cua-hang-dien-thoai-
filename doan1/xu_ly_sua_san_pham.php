<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ

if (isset($_POST['id_san_pham'])) {
    
    // Gọi phương thức update từ class Product
    $success = $productRepo->update($_POST, $_FILES['anh_san_pham']);

    if ($success) {
        header("Location: san_pham_admin.php");
        exit;
    } else {
        die("Có lỗi xảy ra khi cập nhật sản phẩm.");
    }
} else {
    header("Location: san_pham_admin.php");
    exit;
}
?>