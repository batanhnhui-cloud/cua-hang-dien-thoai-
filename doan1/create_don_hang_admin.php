<?php
require_once 'bootstrap.php';
$auth->protect();
$products = $productRepo->getAll(); // Lấy list SP để admin chọn
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Thêm đơn hàng (Admin)</title>
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="CSS/form_styles.css">
</head>
<body>
    <div class="container form-container">
        <h2>Tạo đơn hàng mới</h2>
        <form action="xu_ly_them_don_hang_admin.php" method="POST">
            
            <div class="form-group">
                <label>Chọn Sản phẩm:</label>
                <select name="product_id" required style="width:100%; padding:10px;">
                    <?php foreach($products as $p): ?>
                        <option value="<?= $p->id ?>"><?= $p->ten_san_pham ?> - <?= number_format($p->gia_san_pham) ?>đ</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Số lượng:</label>
                <input type="number" name="qty" value="1" min="1" required>
            </div>

            <h4>Thông tin khách hàng</h4>
            <div class="form-group">
                <label>Họ tên:</label>
                <input type="text" name="ho_ten" required>
            </div>
            <div class="form-group">
                <label>SĐT:</label>
                <input type="text" name="so_dien_thoai" required>
            </div>
            <div class="form-group">
                <label>Địa chỉ:</label>
                <textarea name="dia_chi" required></textarea>
            </div>

            <button type="submit" class="btn-submit">Tạo đơn hàng</button>
        </form>
        <a href="don_hang_admin.php" class="btn-back">Quay lại</a>
    </div>
</body>
</html>