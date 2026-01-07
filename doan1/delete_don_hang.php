<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ

if (isset($_GET['id'])) {
    $orderRepo->delete($_GET['id']);
}

header('Location: don_hang_admin.php');
exit;
?>