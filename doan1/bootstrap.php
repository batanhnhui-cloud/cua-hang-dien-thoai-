<?php
// Bật báo lỗi
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Tải tất cả các class
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/ImageUploader.php';
require_once __DIR__ . '/src/User.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/Product.php';
require_once __DIR__ . '/src/Order.php';
require_once __DIR__ . '/src/Category.php';
// --- Khởi tạo các đối tượng dùng chung ---

// 1. Kết nối CSDL
$db = Database::getInstance()->getConnection();

// 2. Bộ xử lý ảnh (chỉ định thư mục upload)
$uploader = new ImageUploader(__DIR__ . '/Images/');

// 3. Các "Repository" (Kho chứa logic)
$userRepo = new User($db);
$productRepo = new Product($db, $uploader);
$orderRepo = new Order($db);

$categoryRepo = new Category($db);
// 4. Bộ xử lý Đăng nhập
$auth = new Auth($userRepo);

?>