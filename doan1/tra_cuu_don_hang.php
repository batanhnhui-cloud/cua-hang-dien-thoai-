<?php require_once 'bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tra Cứu Đơn - Sun Mobile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #fffbf0; color: #333; }
        .header { background: #ff6600; padding: 15px; text-align: center; color: white; font-weight: bold; font-size: 20px; }
        .container { max-width: 600px; margin: 40px auto; padding: 20px; }
        
        .search-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 102, 0, 0.1); text-align: center; }
        .search-title { font-size: 24px; margin-bottom: 30px; color: #e65100; }
        
        .input-wrap { position: relative; margin-bottom: 20px; }
        .input-wrap input { width: 100%; padding: 15px 50px 15px 20px; border: 2px solid #ffe0b2; border-radius: 50px; font-size: 16px; outline: none; box-sizing: border-box; transition: 0.3s; }
        .input-wrap input:focus { border-color: #ff6600; box-shadow: 0 0 15px rgba(255, 102, 0, 0.1); }
        .input-wrap button { position: absolute; right: 5px; top: 5px; height: 44px; width: 44px; background: #ff6600; color: white; border: none; border-radius: 50%; cursor: pointer; font-size: 18px; transition: 0.3s; }
        .input-wrap button:hover { transform: scale(1.1); background: #e65100; }

        .order-item { background: white; border: 1px solid #ffe0b2; border-radius: 12px; padding: 20px; margin-top: 20px; }
        .order-head { display: flex; justify-content: space-between; border-bottom: 1px dashed #ddd; padding-bottom: 10px; margin-bottom: 10px; font-weight: bold; }
        .status { padding: 4px 10px; border-radius: 10px; font-size: 12px; color: white; }
        .status.wait { background: #f1c40f; }
        .status.ship { background: #3498db; }
        
        .prod-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 5px; }
        .total { text-align: right; font-size: 18px; font-weight: bold; color: #d32f2f; margin-top: 15px; border-top: 2px solid #eee; padding-top: 10px; }
        
        .home-link { display: block; text-align: center; margin-top: 30px; color: #e65100; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="header"><i class="fas fa-sun"></i> Sun Mobile - Tra Cứu</div>
    
    <div class="container">
        <div class="search-card">
            <div class="search-title">Kiểm tra tình trạng đơn hàng</div>
            <form action="tra_cuu_don_hang.php" method="GET">
                <div class="input-wrap">
                    <input type="text" name="phone" placeholder="Nhập số điện thoại mua hàng..." value="<?= htmlspecialchars($_GET['phone'] ?? ''); ?>" required>
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>
        </div>

        <?php if (isset($_GET['phone'])): 
            $orders = $orderRepo->getOrdersByPhone($_GET['phone']);
            if (!empty($orders)): foreach ($orders as $order):
                $details = $orderRepo->getOrderDetails($order->ma_don_hang);
        ?>
            <div class="order-item">
                <div class="order-head">
                    <span>#<?= $order->ma_don_hang ?></span>
                    <span class="status wait"><?= $order->trang_thai ?? 'Đang xử lý' ?></span>
                </div>
                <?php foreach($details as $d): ?>
                    <div class="prod-row">
                        <span><?= $d->ten_san_pham ?> (x<?= $d->so_luong ?>)</span>
                        <span><?= number_format($d->thanh_tien, 0, ',', '.') ?>đ</span>
                    </div>
                <?php endforeach; ?>
                <div class="total">
                    <?= number_format($order->tong_tien, 0, ',', '.') ?> ₫
                </div>
            </div>
        <?php endforeach; else: ?>
            <p style="text-align: center; margin-top: 20px; color: #888;">Không tìm thấy đơn hàng nào!</p>
        <?php endif; endif; ?>
        
        <a href="trang_chu.php" class="home-link">← Quay lại trang chủ</a>
    </div>
</body>
</html>