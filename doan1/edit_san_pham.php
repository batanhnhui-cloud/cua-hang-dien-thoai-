<?php
require_once 'bootstrap.php';
$auth->protect();

$id = $_GET['id'] ?? null;
$san_pham = $productRepo->getById($id);

if (!$san_pham) die("Không tìm thấy sản phẩm!");

// Lấy danh sách hãng từ Database
$brands = $categoryRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Sửa sản phẩm</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .btn-save { background: #ff6600; color: white; padding: 12px 25px; border: none; border-radius: 30px; font-weight: bold; cursor: pointer; width: 100%; }
        .preview img { max-width: 150px; border-radius: 5px; margin-top: 10px; border: 1px solid #eee; }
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
        <h2><i class="fas fa-edit"></i> Sửa sản phẩm: <?= htmlspecialchars($san_pham->ma_san_pham); ?></h2>
        
        <div class="form-card">
            <form action="xu_ly_sua_san_pham.php" method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="ten_san_pham" class="form-control" value="<?= htmlspecialchars($san_pham->ten_san_pham); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Hãng sản xuất:</label>
                    <select name="hang_san_xuat" class="form-control">
                        <?php foreach($brands as $b): ?>
                            <option value="<?= htmlspecialchars($b->ten_danh_muc) ?>" 
                                <?= ($san_pham->hang_san_xuat == $b->ten_danh_muc) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b->ten_danh_muc) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Giá sản phẩm</label>
                    <input type="number" name="gia_san_pham" class="form-control" value="<?= $san_pham->gia_san_pham; ?>" required>
                </div>

                <div class="form-group">
                    <label>Ảnh sản phẩm</label>
                    <input type="file" name="anh_san_pham" class="form-control" accept="image/*">
                    <input type="hidden" name="anh_san_pham_old" value="<?= $san_pham->anh_san_pham; ?>">
                    
                    <div class="preview">
                        <img src="Images/<?= $san_pham->anh_san_pham; ?>" alt="Ảnh hiện tại">
                    </div>
                </div>

                <input type="hidden" name="id_san_pham" value="<?= $id; ?>">
                <button type="submit" class="btn-save">Lưu Thay Đổi</button>
            </form>
            <a href="san_pham_admin.php" class="back-link" style="display:block; text-align:center; margin-top:15px;">← Quay lại</a>
        </div>
    </div>
</body>
</html>