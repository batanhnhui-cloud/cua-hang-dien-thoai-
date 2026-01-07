<?php
class Category {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Lấy tất cả danh mục
    public function getAll() {
        $stmt = $this->db->query('SELECT * FROM danh_muc ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    // Thêm danh mục mới
    public function create($name) {
        $stmt = $this->db->prepare('INSERT INTO danh_muc (ten_danh_muc) VALUES (?)');
        return $stmt->execute([$name]);
    }

    // Xóa danh mục
    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM danh_muc WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
?>