<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ

if (isset($_POST['ten_dang_nhap']) && isset($_POST['mat_khau'])) {
    $username = $_POST['ten_dang_nhap'];
    $password = $_POST['mat_khau'];
    
    // Kiểm tra mật khẩu trống
    if (empty($password)) {
        header("Location: create_tai_khoan.php?error=" . urlencode("Mật khẩu không được để trống."));
        exit;
    }

    try {
        // Dùng phương thức create đã có sẵn trong User class
        if ($userRepo->create($username, $password)) {
            // Nếu thành công, quay về trang quản lý
            header("Location: tai_khoan_admin.php");
            exit;
        }
    } catch (PDOException $e) {
        // Bắt lỗi nếu tên đăng nhập đã tồn tại (Giả sử bạn có UNIQUE constraint)
        if ($e->errorInfo[1] == 1062) {
             header("Location: create_tai_khoan.php?error=" . urlencode("Lỗi: Tên đăng nhập này đã tồn tại!"));
             exit;
        } else {
            die("Lỗi CSDL: " . $e->getMessage());
        }
    }
}
die("Có lỗi xảy ra. Vui lòng thử lại.");
?>