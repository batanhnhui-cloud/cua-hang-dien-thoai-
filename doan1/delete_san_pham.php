<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ

if (isset($_GET['id'])) {
    $productRepo->delete($_GET['id']);
}

header("Location: san_pham_admin.php");
exit;
?>