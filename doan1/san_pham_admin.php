<?php
require_once 'bootstrap.php';
$auth->protect();
$list_san_pham = $productRepo->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Sản phẩm - Sun Admin</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS ĐỂ ẢNH BẰNG NHAU */
        .img-thumbnail {
            width: 60px;         /* Cố định chiều rộng */
            height: 60px;        /* Cố định chiều cao */
            object-fit: cover;   /* Cắt ảnh để vừa khung mà không bị méo */
            border-radius: 6px;  /* Bo góc nhẹ cho đẹp */
            border: 1px solid #ddd;
            display: block;      /* Tránh khoảng trắng thừa */
        }

        /* Các CSS khác giữ nguyên theo Sun Mobile Style */
        .btn-action-group {
            display: flex;
            gap: 5px;
        }
        .status-label {
            background: #eee;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="menu">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Tổng quan</a>
            <a href="san_pham_admin.php" class="active"><i class="fas fa-mobile-alt"></i> Sản phẩm</a>
            <a href="danh_muc_admin.php"><i class="fas fa-tags"></i> Hãng SX</a>
            <a href="don_hang_admin.php"><i class="fas fa-shopping-cart"></i> Đơn hàng</a>
            <a href="tai_khoan_admin.php"><i class="fas fa-users"></i> Tài khoản</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Thoát</a>
    </div>

    <div class="container">
        <h2><i class="fas fa-boxes"></i> Danh sách Sản phẩm</h2>
        <a href="create_san_pham.php" class="btn-add-new">+ Thêm sản phẩm mới</a>

        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th style="width: 15%;">Hãng</th>
                    <th style="width: 15%;">Giá bán</th>
                    <th style="width: 150px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($list_san_pham as $sp): ?>
                <tr>
                    <td>
                        <img src="Images/<?= $sp->anh_san_pham; ?>" 
                             class="img-thumbnail" 
                             alt="<?= htmlspecialchars($sp->ten_san_pham); ?>"
                             onerror="this.src='Images/no-image.png'">
                    </td>
                    
                    <td>
                        <strong><?= htmlspecialchars($sp->ten_san_pham); ?></strong>
                        <br>
                        <small style="color: #777;">Mã: <?= $sp->ma_san_pham; ?></small>
                    </td>
                    
                    <td>
                        <span class="status-label"><?= htmlspecialchars($sp->hang_san_xuat); ?></span>
                    </td>
                    
                    <td style="color:#d35400; font-weight:bold;">
                        <?= number_format($sp->gia_san_pham, 0, ',', '.'); ?> ₫
                    </td>
                    
                    <td>
                        <div class="btn-action-group">
                            <a href="edit_san_pham.php?id=<?= $sp->id ?>" class="btn btn-info" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a onclick="return confirm('CẢNH BÁO: Bạn có chắc muốn xóa sản phẩm này?')" 
                               href="delete_san_pham.php?id=<?= $sp->id ?>" 
                               class='btn btn-danger' title="Xóa">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>