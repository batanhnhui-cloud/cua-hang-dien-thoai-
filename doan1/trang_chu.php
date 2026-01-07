<?php
require_once 'bootstrap.php'; 

// MỚI: Lấy danh sách hãng từ Database thay vì mảng cứng
$brands_data = $categoryRepo->getAll();
$brands = [];
foreach($brands_data as $b) {
    $brands[] = $b->ten_danh_muc;
}

$search_term = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';

if (!empty($category_filter)) {
    // Tìm theo hãng
    $list_san_pham = $productRepo->getByBrand($category_filter); 
} elseif (!empty($search_term)) {
    $list_san_pham = $productRepo->search($search_term); 
} else {
    $list_san_pham = $productRepo->getAll(); 
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sun Mobile - Hệ Thống Di Động</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* === SUN MOBILE THEME (CAM - VÀNG) === */
        :root {
            --sun-primary: #ff6600;   /* Cam Sun Mobile */
            --sun-hover: #e65c00;
            --sun-yellow: #ffcc00;    /* Vàng nắng */
            --bg-color: #fefefe;
            --text-color: #333;
            --white: #ffffff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); padding-bottom: 60px; }
        a { text-decoration: none; color: inherit; }

        /* HEADER */
        header {
            background: linear-gradient(90deg, #ff8c00, #ff4500); /* Gradient Cam */
            color: var(--white);
            position: sticky;
            top: 0; z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .header-container {
            max-width: 1200px; margin: 0 auto; padding: 10px 15px;
            display: flex; align-items: center; justify-content: space-between; height: 70px;
        }
        
        /* LOGO SUN MOBILE */
        .logo {
            font-size: 28px; font-weight: 800; color: var(--white);
            display: flex; align-items: center; letter-spacing: -0.5px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        .logo i { margin-right: 10px; color: var(--sun-yellow); font-size: 32px; } /* Icon Mặt trời */
        .logo span { color: var(--sun-yellow); }

        /* Search */
        .search-box { flex: 1; margin: 0 40px; max-width: 500px; }
        .search-box form { display: flex; background: var(--white); border-radius: 30px; padding: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .search-box input { width: 100%; padding: 8px 15px; border: none; outline: none; font-size: 15px; border-radius: 30px; }
        .search-box button { background: var(--sun-primary); color: var(--white); border: none; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; }

        /* Actions */
        .header-actions { display: flex; gap: 25px; font-size: 12px; font-weight: 600; }
        .action-item { display: flex; flex-direction: column; align-items: center; color: var(--white); opacity: 0.95; transition: 0.2s; }
        .action-item:hover { opacity: 1; transform: scale(1.05); }
        .action-icon { font-size: 22px; margin-bottom: 3px; }
        .cart-wrapper { position: relative; }

        /* NAV BAR */
        .nav-bar { background-color: #fff5e6; border-bottom: 2px solid #ffe0b2; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: center; padding: 10px 0; gap: 10px; flex-wrap: wrap; }
        .nav-item { padding: 8px 20px; font-weight: 700; font-size: 14px; color: #d35400; border-radius: 20px; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background-color: var(--sun-primary); color: var(--white); box-shadow: 0 4px 10px rgba(255, 102, 0, 0.3); }

        /* MAIN */
        .main-container { max-width: 1200px; margin: 20px auto; padding: 0 15px; }
        .section-title { font-size: 22px; font-weight: 800; margin-bottom: 25px; text-transform: uppercase; color: #e65100; border-bottom: 2px solid #eee; padding-bottom: 10px; display: inline-block; }
        
        /* Product Grid */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px; }
        .product-card { background: var(--white); border-radius: 12px; padding: 15px; border: 1px solid #eee; transition: 0.3s; position: relative; overflow: hidden; }
        .product-card:hover { box-shadow: 0 10px 25px rgba(255, 100, 0, 0.15); border-color: #ffcc80; transform: translateY(-5px); }
        .card-img-wrap { height: 190px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; }
        .card-img { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.3s; }
        .product-card:hover .card-img { transform: scale(1.1); }
        
        .card-title { font-size: 16px; font-weight: 700; margin-bottom: 10px; height: 44px; overflow: hidden; color: #333; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .card-price { color: #d32f2f; font-size: 18px; font-weight: 800; margin-bottom: 15px; }
        
        .btn-buy-now {
            background: linear-gradient(to right, #ff6600, #ff9900);
            color: white; border: none; padding: 12px; width: 100%; border-radius: 8px;
            font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 14px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 6px rgba(255, 102, 0, 0.2);
        }
        .btn-buy-now:hover { filter: brightness(1.1); }
        
        footer { margin-top: 50px; padding: 40px; background: #333; color: #fff; text-align: center; }
        
        .no-results { grid-column: 1/-1; text-align: center; color: #888; margin-top: 30px; }
        .quantity { display: none; }
    </style>
</head>
<body>

    <header>
        <div class="header-container">
            <a href="trang_chu.php" class="logo">
                <i class="fas fa-sun"></i> Sun<span>Mobile</span>
            </a>

            <div class="search-box">
                <form action="trang_chu.php" method="GET">
                    <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($search_term); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div class="header-actions">
                <a href="tra_cuu_don_hang.php" class="action-item">
                    <span class="action-icon"><i class="fas fa-truck"></i></span>
                    <span>Đơn hàng</span>
                </a>
                <a href="gio_hang.php" class="action-item cart-wrapper">
                    <span class="action-icon"><i class="fas fa-shopping-cart"></i></span>
                    <span>Giỏ hàng</span>
                </a>
                <a href="login.php" class="action-item">
                    <span class="action-icon"><i class="fas fa-user-circle"></i></span>
                    <span>Admin</span>
                </a>
            </div>
        </div>
    </header>

    <div class="nav-bar">
        <div class="nav-container">
            <a href="trang_chu.php" class="nav-item <?= empty($category_filter) ? 'active' : '' ?>">Tất cả</a>
            <?php foreach($brands as $brand): ?>
                <a href="trang_chu.php?category=<?= urlencode($brand) ?>" class="nav-item <?= $category_filter === $brand ? 'active' : '' ?>">
                    <?= htmlspecialchars($brand) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="main-container">
        <div class="section-title">
            <?php 
                if (!empty($search_term)) echo '🔍 Kết quả: "' . htmlspecialchars($search_term) . '"';
                elseif (!empty($category_filter)) echo '📱 Điện thoại ' . htmlspecialchars($category_filter);
                else echo '🔥 Sản phẩm Hot';
            ?>
        </div>

        <div class="product-grid">
            <?php if (count($list_san_pham) > 0): ?>
                <?php foreach($list_san_pham as $san_pham): ?>
                <div class="product-card" data-name="<?= $san_pham->ten_san_pham; ?>" data-price="<?= $san_pham->gia_san_pham; ?>">
                    <div class="card-img-wrap">
                        <img src="Images/<?= $san_pham->anh_san_pham;?>" alt="<?= $san_pham->ten_san_pham; ?>" class="card-img" onerror="this.src='Images/no-image.png'">
                    </div>
                    
                    <div class="card-title"><?= $san_pham->ten_san_pham; ?></div>
                    <div class="card-price"><?= number_format($san_pham->gia_san_pham, 0, ',', '.'); ?> ₫</div>
                    <div class="quantity"><span style="display:none;">1</span></div>
                    
                    <button class="btn-buy-now" onclick="addToCart(this)">
                        <i class="fas fa-cart-plus"></i> Mua Ngay
                    </button>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>Không tìm thấy sản phẩm nào.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Sun Mobile - Uy tín tạo niềm tin.</p>
    </footer>
    <script src="JS/project_demo.js"></script>
</body>
</html>