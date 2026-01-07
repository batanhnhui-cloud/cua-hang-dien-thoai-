<?php
class User {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Tìm người dùng bằng tên đăng nhập
    public function findByUsername($username) {
        $stmt = $this->db->prepare('SELECT * FROM user WHERE ten_dang_nhap = ?');
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    // Xác thực mật khẩu
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    // Tạo người dùng mới
    public function create($username, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO user (ten_dang_nhap, mat_khau) VALUES (?, ?)');
        return $stmt->execute([$username, $hash]);
    }
    public function getAll() {
        $stmt = $this->db->query('SELECT id, ten_dang_nhap FROM user');
        return $stmt->fetchAll();
    }

    /**
     * MỚI: Xóa người dùng bằng ID
     */
    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM user WHERE id = ?');
        return $stmt->execute([$id]);
    }

public function getById($id) {
    $stmt = $this->db->prepare('SELECT * FROM user WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// MỚI: Cập nhật tài khoản
public function update($id, $username, $password = null) {
    if (!empty($password)) {
        // Nếu có nhập mật khẩu mới thì hash và cập nhật
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE user SET ten_dang_nhap = ?, mat_khau = ? WHERE id = ?');
        return $stmt->execute([$username, $hash, $id]);
    } else {
        // Nếu không nhập mật khẩu thì chỉ sửa tên đăng nhập
        $stmt = $this->db->prepare('UPDATE user SET ten_dang_nhap = ? WHERE id = ?');
        return $stmt->execute([$username, $id]);
    }
}

}
?>