<?php
class Database {
    private static $instance = null;
    private $connection;

    // Thông tin kết nối CSDL
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    // Đã đổi tên database tại đây
    private $name = 'csdl_shopdt';

    // Hàm khởi tạo (constructor) là private để ngăn tạo đối tượng mới
    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->name};charset=utf8mb4"; // Thêm charset để hiển thị tiếng Việt tốt hơn
            $this->connection = new PDO($dsn, $this->user, $this->pass);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Phương thức static để lấy thể hiện (instance) duy nhất
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Phương thức public để lấy đối tượng kết nối PDO
    public function getConnection() {
        return $this->connection;
    }
}
?>