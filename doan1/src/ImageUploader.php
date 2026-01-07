<?php
class ImageUploader {
    private $uploadDir;
    private $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp'
    ];

    public function __construct($uploadDir) {
        $this->uploadDir = rtrim($uploadDir, '/') . '/';
    }

    // $file là một phần tử từ mảng $_FILES
    public function upload($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null; // Không có file mới hoặc có lỗi
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!array_key_exists($mime, $this->allowedTypes)) {
            die('Lỗi: Sai định dạng ảnh!');
        }

        $ext = $this->allowedTypes[$mime];
        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $target = $this->uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return $filename; // Trả về tên file mới
        }

        die('Lỗi: Không lưu được file ảnh!');
    }
}
?>