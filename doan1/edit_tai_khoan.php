<?php
require_once 'bootstrap.php';
$auth->protect(); // Bảo vệ trang

// Lấy ID từ URL
$id = $_GET['id'] ?? null;
// Gọi hàm getById mới thêm vào User.php
$user = $userRepo->getById($id); 

if (!$user) {
    die("Không tìm thấy tài khoản!");
}
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Sửa Tài khoản - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/styles_admin.css">
    <style>
        /* CSS RIÊNG CHO FORM ADMIN */
        body { background-color: #f0f2f5; }
        .edit-card {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .card-header {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
        }
        .card-header h2 { margin: 0; font-size: 22px; }
        .card-body { padding: 30px; }

        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 72, 189, 0.1);
        }
        .help-text {
            font-size: 13px;
            color: #777;
            margin-top: 5px;
            font-style: italic;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--success-color);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: var(--success-hover); }
        
        .btn-back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-back-link:hover { color: var(--primary-color); text-decoration: underline; }
    </style>
</head>
<body>
    
    <div class="edit-card">
        <div class="card-header">
            <h2><i class="fas fa-user-edit"></i> Sửa Tài khoản Admin</h2>
        </div>
        <div class="card-body">
            <form action="xu_ly_sua_tai_khoan.php" method="POST">
                <input type="hidden" name="id" value="<?= $user->id ?>">
                
                <div class="form-group">
                    <label>Tên đăng nhập:</label>
                    <input type="text" name="ten_dang_nhap" class="form-control" 
                           value="<?= htmlspecialchars($user->ten_dang_nhap) ?>" required>
                </div>

                <div class="form-group">
                    <label>Đổi Mật khẩu:</label>
                    <input type="password" name="mat_khau" class="form-control" 
                           placeholder="Nhập mật khẩu mới...">
                    <div class="help-text"><i class="fas fa-info-circle"></i> Để trống nếu bạn không muốn thay đổi mật khẩu hiện tại.</div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Lưu Thay Đổi
                </button>
            </form>
            
            <a href="tai_khoan_admin.php" class="btn-back-link">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách tài khoản
            </a>
        </div>
    </div>

</body>
</html>