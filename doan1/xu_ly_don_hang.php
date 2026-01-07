<?php
require_once 'bootstrap.php';

$order_success = false;
$final_cart = []; // Giỏ hàng an toàn để lưu DB

// Lấy giỏ hàng từ client gửi lên
$cart_json = $_POST['cart_json'] ?? '[]';
$cart_client = json_decode($cart_json, true);

if (!empty($cart_client) && isset($_POST['ho_ten'])) {
    
    // === BƯỚC QUAN TRỌNG: XÁC THỰC GIÁ TIỀN ===
    foreach ($cart_client as $client_item) {
        // Tìm sản phẩm trong DB theo tên (để lấy giá chuẩn)
        // (Lưu ý: Tốt nhất nên tìm theo ID nếu bạn đã update JS gửi ID lên)
        $results = $productRepo->search($client_item['name']); 
        
        // Giả sử tên là duy nhất hoặc lấy sản phẩm đầu tiên tìm được
        if (!empty($results)) {
            // Tìm đúng sản phẩm khớp tên hoàn toàn để tránh sai sót
            $product_db = null;
            foreach($results as $p) {
                if ($p->ten_san_pham === $client_item['name']) {
                    $product_db = $p;
                    break;
                }
            }

            if ($product_db) {
                $final_cart[] = [
                    'name' => $product_db->ten_san_pham,
                    'price' => $product_db->gia_san_pham, // Lấy GIÁ TỪ DB
                    'qty' => (int)$client_item['qty']
                ];
            }
        }
    }

    // Chỉ tạo đơn hàng nếu giỏ hàng hợp lệ (có sản phẩm tồn tại trong DB)
    if (!empty($final_cart)) {
        $ma_don_hang_moi = $orderRepo->create($_POST, $final_cart);
        if ($ma_don_hang_moi) {
        $order_success = true;
}
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin đơn hàng</title>
    <link rel="stylesheet" href="CSS/order_confirmation_styles.css">
</head>
<body>
    <div class="container">
        <?php if ($order_success): ?>
            <h1> 🎉  Bạn đã đặt hàng thành công!  🎉 </h1>
            <p style="text-align:center;">Cảm ơn bạn đã mua hàng. Dưới đây là thông tin chi tiết đơn hàng của bạn.</p>
            
            <h2>Thông tin người đặt hàng</h2>
            <p><b>Họ tên:</b> <?= htmlspecialchars($_POST['ho_ten'] ?? '') ?></p>
            <p><b>Số điện thoại:</b> <?= htmlspecialchars($_POST['so_dien_thoai'] ?? '') ?></p>
            <p><b>Địa chỉ:</b> <?= htmlspecialchars($_POST['dia_chi'] ?? '') ?></p>

            <h2>Chi tiết giỏ hàng</h2>
            <table border="1" cellpadding="5" style="width:100%; border-collapse: collapse;">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
                <?php 
                $tong = 0;
                foreach ($final_cart as $item): 
                    $so_tien = $item['price'] * $item['qty'];
                    $tong += $so_tien;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
                    <td><?= $item['qty'] ?></td>
                    <td><?= number_format($so_tien, 0, ',', '.') ?> đ</td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" style="text-align:right;"><b>Tổng cộng</b></td>
                    <td><b><?= number_format($tong, 0, ',', '.') ?> đ</b></td>
                </tr>
            </table>
            
        <?php else: ?>
            <h1 style="color: #dc3545; text-align:center;">Rất tiếc, đã có lỗi xảy ra!</h1>
            <p style="text-align:center;">Có thể giỏ hàng bị lỗi hoặc sản phẩm không còn tồn tại. Vui lòng thử lại.</p>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" class="home-btn">Về trang chủ</a>
        </div>
    </div>
</body>
</html>