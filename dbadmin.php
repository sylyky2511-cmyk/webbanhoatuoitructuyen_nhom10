<?php
class dbadmin {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "webbanhoatuoitructuyen";
    public $conn;

    // Hàm khởi tạo – tự động kết nối
    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Kết nối thất bại: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8");
    }

    // Hàm truy vấn dữ liệu (SELECT)
    public function select($sql) {
        $result = $this->conn->query($sql);
        return $result;
    }

    // Hàm thực thi các câu lệnh thêm, sửa, xóa (INSERT, UPDATE, DELETE)
    public function execute($sql) {
        return $this->conn->query($sql);
    }

    // Hàm ngắt kết nối
   // Hàm ngắt kết nối
public function close() {
    if ($this->conn instanceof mysqli) {
        // Kiểm tra trạng thái trước khi đóng
        if (@$this->conn->thread_id) {
            @$this->conn->close();
        }
        $this->conn = null; // Giải phóng tài nguyên
    }
}
}
?>
