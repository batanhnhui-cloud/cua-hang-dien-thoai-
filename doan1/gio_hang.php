<?php require_once 'bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng - Sun Mobile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sun-primary: #ff6600; --bg-light: #f9f9f9; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--bg-light); color: #333; }
        
        /* Header */
        header { background: linear-gradient(90deg, #ff6600, #ff8c00); padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header-inner { max-width: 1100px; margin: 0 auto; padding: 0 15px; display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 24px; font-weight: 800; color: white; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .back-btn { color: white; text-decoration: none; font-weight: 600; font-size: 14px; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }

        /* Layout */
        .wrapper { max-width: 1100px; margin: 30px auto; display: flex; gap: 30px; padding: 0 15px; }
        .cart-col { flex: 1.8; }
        .pay-col { flex: 1; }

        /* Card Style */
        .card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #ff6600; border-bottom: 2px solid #ffe0b2; padding-bottom: 10px; display: inline-block; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; color: #888; font-size: 13px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        td { padding: 15px 0; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
        .item-flex { display: flex; align-items: center; gap: 15px; }
        .item-img { width: 60px; height: 60px; object-fit: contain; border: 1px solid #eee; border-radius: 8px; }
        .qty-box { display: flex; border: 1px solid #ddd; border-radius: 5px; width: fit-content; }
        .qty-btn { background: white; border: none; width: 25px; cursor: pointer; font-weight: bold; color: #555; }
        .qty-num { padding: 5px 10px; border-left: 1px solid #ddd; border-right: 1px solid #ddd; font-size: 14px; }
        .del-btn { color: #bbb; cursor: pointer; background: none; border: none; font-size: 16px; transition: 0.2s; }
        .del-btn:hover { color: #dc3545; }

        /* Form */
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 5px; }
        .form-input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; transition: 0.3s; }
        .form-input:focus { border-color: #ff6600; box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.1); }
        
        .total-box { display: flex; justify-content: space-between; align-items: center; margin: 20px 0; font-size: 18px; font-weight: bold; color: #d32f2f; }
        .submit-btn { width: 100%; background: linear-gradient(90deg, #ff6600, #ff8c00); color: white; border: none; padding: 15px; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer; text-transform: uppercase; box-shadow: 0 4px 10px rgba(255, 102, 0, 0.3); transition: 0.3s; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(255, 102, 0, 0.4); }

        @media(max-width: 768px) { .wrapper { flex-direction: column; } }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="trang_chu.php" class="logo"><i class="fas fa-sun" style="color: #ffcc00;"></i> Sun Mobile</a>
            <a href="trang_chu.php" class="back-btn"><i class="fas fa-arrow-left"></i> Mua thêm</a>
        </div>
    </header>

    <div class="wrapper">
        <div class="cart-col">
            <div class="card">
                <h2><i class="fas fa-shopping-bag"></i> Giỏ hàng của bạn</h2>
                <table>
                    <thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr></thead>
                    <tbody id="cart-items-body"></tbody>
                </table>
                <div id="empty-msg" style="display:none; text-align:center; padding:40px; color:#999;">
                    <i class="fas fa-shopping-basket" style="font-size:40px; margin-bottom:10px;"></i><br>Giỏ hàng trống
                </div>
            </div>
        </div>

        <div class="pay-col">
            <div class="card">
                <h2><i class="fas fa-user-check"></i> Thông tin thanh toán</h2>
                <form action="xu_ly_don_hang.php" method="post" onsubmit="return prepareCheckout()">
                    <div class="form-group">
                        <label class="form-label">Họ tên người nhận</label>
                        <input type="text" name="ho_ten" class="form-input" placeholder="Nhập họ tên..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" class="form-input" placeholder="09xx..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Địa chỉ giao hàng</label>
                        <textarea name="dia_chi" class="form-input" rows="3" placeholder="Số nhà, phường, quận..." required></textarea>
                    </div>

                    <input type="hidden" name="cart_json" id="cart_json">

                    <div class="total-box">
                        <span>Tổng tiền:</span>
                        <span id="cart-total-display">0 ₫</span>
                    </div>

                    <button type="submit" class="submit-btn">Đặt Hàng Ngay</button>
                </form>
            </div>
        </div>
    </div>

    <script src="JS/project_demo.js"></script>
    <script>
        function prepareCheckout() {
            if (!cart || cart.length === 0) { alert("Giỏ hàng trống!"); return false; }
            return sendCart();
        }
    </script>
</body>
</html>