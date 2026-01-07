<?php
require_once 'bootstrap.php';
$auth->protect();

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $trang_thai = $_POST['trang_thai'];
    $info = $_POST['thong_tin_nguoi_mua'];

    if ($orderRepo->update($id, $trang_thai, $info)) {
        header("Location: don_hang_admin.php");
        exit;
    } else {
        die("Lỗi cập nhật đơn hàng.");
    }
}
?>