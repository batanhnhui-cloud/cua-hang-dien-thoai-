<?php
require_once 'bootstrap.php';
$auth->protect();

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $username = $_POST['ten_dang_nhap'];
    $password = $_POST['mat_khau']; // Có thể rỗng

    if ($userRepo->update($id, $username, $password)) {
        header("Location: tai_khoan_admin.php");
        exit;
    } else {
        die("Lỗi cập nhật.");
    }
}
?>