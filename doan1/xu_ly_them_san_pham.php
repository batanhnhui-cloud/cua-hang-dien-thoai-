<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ

if (isset($_POST['ten_san_pham'])) {
    
    // Gọi phương thức create từ class Product
    $success = $productRepo->create($_POST, $_FILES['anh_san_pham']);
    
    if ($success) {
      header("Location: san_pham_admin.php");
      exit;
    } else {
      die("Có lỗi xảy ra khi thêm sản phẩm.");
    }
} else {
    header("Location: create_san_pham.php");
    exit;
}
?>