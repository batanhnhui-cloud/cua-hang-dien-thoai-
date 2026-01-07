<?php
require_once 'bootstrap.php';
$auth->protect();

if (isset($_POST['product_id'])) {
    // Lấy thông tin sản phẩm được chọn
    $product = $productRepo->getById($_POST['product_id']);
    $qty = $_POST['qty'];

    // Tạo giả lập giỏ hàng
    $cart = [
        [
            'name' => $product->ten_san_pham,
            'price' => $product->gia_san_pham,
            'qty' => $qty
        ]
    ];

    // Dùng lại hàm create có sẵn của OrderRepo
    // (Hàm create() này đã bao gồm việc tính tổng tiền và lưu vào 2 bảng)
    $result = $orderRepo->create($_POST, $cart);

    if ($result) {
        header("Location: don_hang_admin.php");
        exit;
    } else {
        die("Lỗi tạo đơn hàng.");
    }
}
?>