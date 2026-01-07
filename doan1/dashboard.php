<?php
require_once 'bootstrap.php';
$auth->protect();

// Lấy số liệu thống kê
$total_products = count($productRepo->getAll());
$total_orders = count($orderRepo->getAll());
$total_brands = count($categoryRepo->getAll());
$total_users = count($userRepo->getAll());

// Lấy danh sách hãng mới nhất để hiển thị
$recent_brands = $categoryRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Tổng quan - Sun Admin</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; border-left: 5px solid #eee; }
        .stat-card.blue { border-color: #3498db; } .stat-card.orange { border-color: #e67e22; }
        .stat-card.green { border-color: #2ecc71; } .stat-card.red { border-color: #e74c3c; }
        .stat-info h3 { margin: 0; font-size: 28px; color: #333; } .stat-info p { margin: 5px 0 0; color: #777; font-size: 14px; font-weight: bold; }
        .stat-icon { font-size: 40px; opacity: 0.2; }
        .quick-actions { display: flex; gap: 30px; } .action-box { flex: 1; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .quick-form { display: flex; gap: 10px; margin-top: 15px; } .quick-form input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .quick-form button { padding: 10px 20px; background: #ff6600; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .recent-list { list-style: none; padding: 0; margin-top: 15px; max-height: 200px; overflow-y: auto; }
        .recent-list li { padding: 8px 0; border-bottom: 1px dashed #eee; display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="menu">
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Tổng quan</a>
            <a href="san_pham_admin.php"><i class="fas fa-mobile-alt"></i> Sản phẩm</a>
            <a href="danh_muc_admin.php"><i class="fas fa-tags"></i> Hãng SX</a>
            <a href="don_hang_admin.php"><i class="fas fa-shopping-cart"></i> Đơn hàng</a>
            <a href="tai_khoan_admin.php"><i class="fas fa-users"></i> Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Thoát</a>
    </div>

    <div class="container">
        <h2><i class="fas fa-home"></i> Bảng điều khiển</h2>
        
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-info"><h3><?= $total_products ?></h3><p>Sản phẩm</p></div>
                <div class="stat-icon" style="color: #3498db;"><i class="fas fa-mobile-alt"></i></div>
            </div>
            <div class="stat-card green">
                <div class="stat-info"><h3><?= $total_orders ?></h3><p>Đơn hàng</p></div>
                <div class="stat-icon" style="color: #2ecc71;"><i class="fas fa-shopping-cart"></i></div>
            </div>
            <div class="stat-card orange">
                <div class="stat-info"><h3><?= $total_brands ?></h3><p>Hãng ĐT</p></div>
                <div class="stat-icon" style="color: #e67e22;"><i class="fas fa-tags"></i></div>
            </div>
            <div class="stat-card red">
                <div class="stat-info"><h3><?= $total_users ?></h3><p>Admin</p></div>
                <div class="stat-icon" style="color: #e74c3c;"><i class="fas fa-user-shield"></i></div>
            </div>
        </div>

        <div class="quick-actions">
            <div class="action-box">
                <h3><i class="fas fa-plus-circle"></i> Thêm Hãng Mới</h3>
                <form action="xu_ly_them_danh_muc.php" method="POST" class="quick-form">
                    <input type="text" name="ten_danh_muc" placeholder="Nhập tên hãng..." required>
                    <input type="hidden" name="from" value="dashboard">
                    <button type="submit">Thêm</button>
                </form>
                <ul class="recent-list">
                    <?php foreach($recent_brands as $b): ?>
                        <li>
                            <span><?= htmlspecialchars($b->ten_danh_muc) ?></span>
                            <a href="delete_danh_muc.php?id=<?= $b->id ?>&from=dashboard" style="color:red; font-size:12px;" onclick="return confirm('Xóa?')">[Xóa]</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="action-box">
                <h3><i class="fas fa-bolt"></i> Thao tác nhanh</h3>
                <div style="display:flex; flex-direction:column; gap:10px; margin-top:15px;">
                    <a href="create_san_pham.php" class="btn-add-new" style="text-align:center; width:100%; box-sizing:border-box; margin:0;">+ Thêm Sản Phẩm</a>
                    <a href="create_don_hang_admin.php" class="btn-add-new" style="text-align:center; width:100%; box-sizing:border-box; margin:0; background:#17a2b8;">+ Tạo Đơn Hàng</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>