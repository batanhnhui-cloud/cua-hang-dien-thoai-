<?php
class Product {
    private $db;
    private $uploader;

    public function __construct(PDO $db, ImageUploader $uploader) {
        $this->db = $db;
        $this->uploader = $uploader;
    }

    public function getAll() {
        $stmt = $this->db->query('SELECT * FROM san_pham ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // MỚI: Lấy sản phẩm theo Hãng
    public function getByBrand($brand) {
        $stmt = $this->db->prepare('SELECT * FROM san_pham WHERE hang_san_xuat = ? ORDER BY id DESC');
        $stmt->execute([$brand]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare('SELECT * FROM san_pham WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function search($term) {
        $stmt = $this->db->prepare('SELECT * FROM san_pham WHERE ten_san_pham LIKE ? OR hang_san_xuat LIKE ?');
        $term = "%$term%";
        $stmt->execute([$term, $term]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM san_pham WHERE id = ?');
        return $stmt->execute([$id]);
    }

    // CẬP NHẬT: Thêm hang_san_xuat vào lệnh INSERT
    public function create($data, $file) {
        $filename = $this->uploader->upload($file);
        if ($filename === null) {
            die("Lỗi: Bạn chưa chọn ảnh.");
        }
        $ma_san_pham = "SP" . date("YmdHis") . rand(100, 999);

        $sql = 'INSERT INTO san_pham(ma_san_pham, ten_san_pham, hang_san_xuat, gia_san_pham, anh_san_pham) 
                VALUES(?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $ma_san_pham,
            $data['ten_san_pham'],
            $data['hang_san_xuat'], // Lưu hãng
            $data['gia_san_pham'],
            $filename
        ]);
    }

    // CẬP NHẬT: Thêm hang_san_xuat vào lệnh UPDATE
    public function update($data, $file) {
        $filename = $this->uploader->upload($file);

        if ($filename === null) {
            $anh_san_pham = $data['anh_san_pham_old'];
        } else {
            $anh_san_pham = $filename;
        }

        $sql = 'UPDATE san_pham SET 
                ten_san_pham = ?, 
                hang_san_xuat = ?, 
                gia_san_pham = ?, 
                anh_san_pham = ? 
                WHERE id = ?';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['ten_san_pham'],
            $data['hang_san_xuat'], // Cập nhật hãng
            $data['gia_san_pham'],
            $anh_san_pham,
            $data['id_san_pham']
        ]);
    }
}
?>