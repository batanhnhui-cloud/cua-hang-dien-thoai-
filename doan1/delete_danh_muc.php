<?php
require_once 'bootstrap.php';
$auth->protect();

if (isset($_GET['id'])) {
    $categoryRepo->delete($_GET['id']);
}

if (isset($_GET['from']) && $_GET['from'] == 'dashboard') {
    header("Location: dashboard.php");
} else {
    header("Location: danh_muc_admin.php");
}
exit;
?>