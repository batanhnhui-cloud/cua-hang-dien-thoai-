<?php
class Order {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->query('SELECT * FROM don_hang ORDER BY id DESC');
        return $stmt->fetchAll();
    }
    
    // MỚI: Hàm lấy chi tiết sản phẩm của một đơn hàng cụ thể
    public function getOrderDetails($ma_don_hang) {
        $stmt = $this->db->prepare('SELECT * FROM chi_tiet_don_hang WHERE ma_don_hang = ?');
        $stmt->execute([$ma_don_hang]);
        return $stmt->fetchAll();
    }
    
    // MỚI: Hàm tra cứu đơn hàng bằng số điện thoại
    public function getOrdersByPhone($phone) {
        $stmt = $this->db->prepare('SELECT * FROM don_hang WHERE so_dien_thoai = ? ORDER BY id DESC');
        $stmt->execute([$phone]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        // Logic xóa 2 bảng (don_hang và chi_tiet_don_hang)
        $stmt = $this->db->prepare('SELECT ma_don_hang FROM don_hang WHERE id = ?');
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if ($order) {
            $stmtDetail = $this->db->prepare('DELETE FROM chi_tiet_don_hang WHERE ma_don_hang = ?');
            $stmtDetail->execute([$order->ma_don_hang]);

            $stmtMain = $this->db->prepare('DELETE FROM don_hang WHERE id = ?');
            return $stmtMain->execute([$id]);
        }
        return false;
    }

    /**
     * Tạo đơn hàng mới (Đã chuẩn hóa và lưu SĐT vào cột riêng)
     */
    public function create($data, $cart) {
        try {
            $this->db->beginTransaction();

            // 1. Chuẩn bị thông tin chung
            $ma_don_hang = "DH" . date("YmdHis") . rand(100, 999);
            $tong_tien = 0;
            foreach ($cart as $item) {
                $tong_tien += $item['price'] * $item['qty'];
            }

            // Lưu thông tin người mua dạng Text dễ đọc
            $info_nguoi_mua = "Họ tên: " . $data['ho_ten'] . "\n" .
                              "SĐT: " . $data['so_dien_thoai'] . "\n" .
                              "Địa chỉ: " . $data['dia_chi'];
            
            // 2. Insert vào bảng 'don_hang' (Đã thêm cột so_dien_thoai)
            $sql = 'INSERT INTO don_hang(ma_don_hang, so_dien_thoai, thong_tin_don_hang, tong_tien, thong_tin_nguoi_mua) 
                    VALUES(?, ?, ?, ?, ?)';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $ma_don_hang, 
                $data['so_dien_thoai'], // <--- LƯU VÀO CỘT MỚI
                "Xem chi tiết",
                $tong_tien, 
                $info_nguoi_mua
            ]);

            // 3. Insert từng món vào bảng 'chi_tiet_don_hang'
            $sqlDetail = 'INSERT INTO chi_tiet_don_hang(ma_don_hang, ten_san_pham, gia_san_pham, so_luong, thanh_tien) 
                          VALUES(?, ?, ?, ?, ?)';
            $stmtDetail = $this->db->prepare($sqlDetail);

            foreach ($cart as $item) {
                $thanh_tien = $item['price'] * $item['qty'];
                $stmtDetail->execute([
                    $ma_don_hang,
                    $item['name'],
                    $item['price'],
                    $item['qty'],
                    $thanh_tien
                ]);
            }

            $this->db->commit();
            return $ma_don_hang; // Trả về mã đơn hàng để hiển thị
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Lỗi tạo đơn hàng: " . $e->getMessage());
            return false;
        }
    }

public function getById($id) {
    $stmt = $this->db->prepare('SELECT * FROM don_hang WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// MỚI: Cập nhật trạng thái và thông tin người mua
public function update($id, $trang_thai, $nguoi_mua_info) {
    $stmt = $this->db->prepare('UPDATE don_hang SET trang_thai = ?, thong_tin_nguoi_mua = ? WHERE id = ?');
    return $stmt->execute([$trang_thai, $nguoi_mua_info, $id]);
}

// MỚI: Admin tạo đơn hàng thủ công (Đơn giản: 1 sản phẩm)
public function createAdmin($data) {
    // Logic tương tự create nhưng đơn giản hóa cho Admin nhập nhanh
    // Bạn có thể tái sử dụng hàm create() cũ nếu muốn
}

}
?>