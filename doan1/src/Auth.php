<?php
class Auth {
    private $userRepo;

    public function __construct(User $userRepo) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->userRepo = $userRepo;
    }

    // Xử lý đăng nhập
    public function login($username, $password) {
        $user = $this->userRepo->findByUsername($username);

        if ($user && $this->userRepo->verifyPassword($password, $user->mat_khau)) {
            $lifetime = 24 * 60 * 60; // 1 ngày
            $expires_at = time() + $lifetime;
            
            $_SESSION['email'] = $user->ten_dang_nhap;
            setcookie('lifetime', $expires_at, $expires_at, "/");
            
            return true;
        }
        return false;
    }

    // Đăng xuất
    public function logout() {
        unset($_SESSION['email']);
        if (isset($_COOKIE['lifetime'])) {
            setcookie('lifetime', '', time() - 3600, "/");
        }
    }

    // Kiểm tra xem đã đăng nhập (admin) chưa
    public function isAdmin() {
        return isset($_SESSION['email']);
    }
    
    // Bảo vệ một trang, nếu chưa là admin thì đá về login
    public function protect() {
        if (!$this->isAdmin()) {
            header('Location: login.php');
            exit;
        }
    }
}
?>