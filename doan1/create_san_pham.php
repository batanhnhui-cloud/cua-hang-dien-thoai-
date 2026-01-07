<?php
require_once 'bootstrap.php';
$auth->protect(); 

// Lấy danh sách hãng mới nhất từ Database (CategoryRepo)
$brands = $categoryRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Thêm sản phẩm - Sun Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Form đẹp cho Admin */
        .form-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 800px;
            margin: 0 auto;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-control { 
            width: 100%; padding: 12px; 
            border: 1px solid #ddd; border-radius: 6px; 
            font-size: 14px;
        }
        .form-control:focus { border-color: #ff6600; outline: none; }
        
        .btn-save {
            background: #ff6600; color: white; 
            padding: 12px 25px; border: none; border-radius: 30px;
            font-weight: bold; cursor: pointer; font-size: 15px;
            width: 100%; transition: 0.3s;
        }
        .btn-save:hover { background: #e65c00; transform: translateY(-2px); }
        
        .back-link { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
        .back-link:hover { color: #ff6600; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="menu">
            <a href="san_pham_admin.php">Sản phẩm</a>
            <a href="danh_muc_admin.php">Hãng (Danh mục)</a>
            <a href="don_hang_admin.php">Đơn hàng</a>
            <a href="tai_khoan_admin.php">Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn">Thoát</a>
    </div>

    <div class="container">
        <h2><i class="fas fa-plus-circle"></i> Thêm Sản Phẩm Mới</h2>
        
        <div class="form-card">
            <form action="xu_ly_them_san_pham.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Tên sản phẩm:</label>
                    <input type="text" name="ten_san_pham" class="form-control" placeholder="Ví dụ: Black Shark 5 Pro" required>
                </div>

                <div class="form-group">
                    <label>Hãng sản xuất:</label>
                    <select name="hang_san_xuat" class="form-control">
                        <?php foreach($brands as $b): ?>
                            <option value="<?= htmlspecialchars($b->ten_danh_muc) ?>">
                                <?= htmlspecialchars($b->ten_danh_muc) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color: #888; display: block; margin-top: 5px;">
                        * Nếu chưa có hãng mong muốn, vui lòng vào mục "Hãng (Danh mục)" để thêm.
                    </small>
                </div>

                <div class="form-group">
                    <label>Giá bán (VNĐ):</label>
                    <input type="number" name="gia_san_pham" class="form-control" placeholder="Nhập giá tiền..." required>
                </div>

                <div class="form-group">
                    <label>Ảnh sản phẩm:</label>
                    <input type="file" name="anh_san_pham" class="form-control" accept="image/*" required>
                </div>

                <button type="submit" name="submit" class="btn-save">Lưu Sản Phẩm</button>
            </form>

            <a href="san_pham_admin.php" class="back-link">← Quay lại danh sách</a>
        </div>
    </div>
</body>
</html>