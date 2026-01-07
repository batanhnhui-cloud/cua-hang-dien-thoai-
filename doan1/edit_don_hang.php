<?php
require_once 'bootstrap.php';
$auth->protect();

$id = $_GET['id'] ?? null;
$order = $orderRepo->getById($id);

if (!$order) {
    die("Không tìm thấy đơn hàng!");
}

$details = $orderRepo->getOrderDetails($order->ma_don_hang);
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Cập nhật Đơn hàng - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <style>
        body { background-color: #f0f2f5; }
        .main-wrapper {
            display: flex;
            gap: 30px;
            max-width: 1100px;
            margin: 40px auto;
            align-items: flex-start;
            padding: 0 15px;
        }
        
        /* CỘT TRÁI */
        .info-card {
            flex: 1;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }
        .info-card h3 { margin-top: 0; color: #ff6600; border-bottom: 2px solid #eee; padding-bottom: 10px; font-size: 18px; }
        .product-list { list-style: none; padding: 0; margin: 0; }
        .product-list li {
            display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #eee; font-size: 14px;
        }
        .total-section { margin-top: 20px; text-align: right; font-size: 18px; font-weight: bold; color: #d70018; }

        /* CỘT PHẢI */
        .edit-card {
            flex: 1.5;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .card-header { background: linear-gradient(to right, #ff6600, #ff8c00); color: white; padding: 15px 25px; }
        .card-header h2 { margin: 0; font-size: 20px; }
        .card-body { padding: 30px; }

        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        
        select.form-control, textarea.form-control {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 15px;
            background-color: #fff;
        }
        
        /* SỬA LỖI NÚT BẤM TẠI ĐÂY */
        .btn-update {
            width: 100%; 
            padding: 14px; 
            background-color: #17a2b8; /* Màu xanh Teal cố định */
            color: white; 
            border: none;
            border-radius: 6px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            transition: 0.2s;
        }
        .btn-update:hover { 
            background-color: #138496; /* Màu đậm hơn khi di chuột */
            opacity: 0.9;
        }
        
        .back-btn { display: inline-block; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
        .back-btn:hover { color: #ff6600; text-decoration: underline; }

        @media (max-width: 768px) { .main-wrapper { flex-direction: column; } }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="menu">
            <a href="dashboard.php">Tổng quan</a>
            <a href="san_pham_admin.php">Sản phẩm</a>
            <a href="danh_muc_admin.php">Hãng SX</a>
            <a href="don_hang_admin.php" style="font-weight:bold; text-decoration:underline;">Đơn hàng</a>
            <a href="tai_khoan_admin.php">Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn">Thoát</a>
    </div>

    <div class="main-wrapper">
        <div class="info-card">
            <h3><i class="fas fa-box-open"></i> Đơn hàng #<?= $order->ma_don_hang ?></h3>
            <ul class="product-list">
                <?php foreach($details as $item): ?>
                <li>
                    <span><?= htmlspecialchars($item->ten_san_pham) ?> <small>(x<?= $item->so_luong ?>)</small></span>
                    <strong><?= number_format($item->thanh_tien, 0, ',', '.') ?> đ</strong>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="total-section">
                Tổng: <?= number_format($order->tong_tien, 0, ',', '.') ?> ₫
            </div>
            <p style="font-size: 13px; color: #777; margin-top: 20px;">
                <i class="far fa-clock"></i> Ngày đặt: <?= date('d/m/Y H:i', strtotime($order->ngay_dat_hang)); ?>
            </p>
        </div>

        <div class="edit-card">
            <div class="card-header">
                <h2><i class="fas fa-pen-to-square"></i> Cập nhật trạng thái</h2>
            </div>
            <div class="card-body">
                <form action="xu_ly_sua_don_hang.php" method="POST">
                    <input type="hidden" name="id" value="<?= $order->id ?>">

                    <div class="form-group">
                        <label>Trạng thái đơn hàng:</label>
                        <select name="trang_thai" class="form-control">
                            <option value="Chờ xử lý" <?= $order->trang_thai == 'Chờ xử lý' ? 'selected' : '' ?>>⏳ Chờ xử lý</option>
                            <option value="Đang giao hàng" <?= $order->trang_thai == 'Đang giao hàng' ? 'selected' : '' ?>>🚚 Đang giao hàng</option>
                            <option value="Hoàn thành" <?= $order->trang_thai == 'Hoàn thành' ? 'selected' : '' ?>>✅ Hoàn thành</option>
                            <option value="Đã hủy" <?= $order->trang_thai == 'Đã hủy' ? 'selected' : '' ?>>❌ Đã hủy</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Thông tin người nhận:</label>
                        <textarea name="thong_tin_nguoi_mua" class="form-control" rows="4"><?= htmlspecialchars($order->thong_tin_nguoi_mua) ?></textarea>
                    </div>

                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Cập nhật ngay
                    </button>
                    
                    <div style="text-align: center;">
                        <a href="don_hang_admin.php" class="back-btn">← Quay lại danh sách</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>