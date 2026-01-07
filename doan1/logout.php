<?php
require_once 'bootstrap.php';
$auth->logout();
header('Location: index.php');
exit();
?>