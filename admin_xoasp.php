<?php
require_once 'connect.php';

$masanpham = isset($_GET['masanpham']) ? (int)$_GET['masanpham'] : 0;
$maloai = 0; // Biến lưu mã loại để chuyển hướng

if ($masanpham > 0) {
    // 1. Lấy mã loại trước khi xóa
    $sql_loai = "SELECT maloai FROM sanpham WHERE masanpham = $masanpham";
    $result_loai = $conn->query($sql_loai);
    if ($result_loai && $result_loai->num_rows > 0) {
        $maloai = $result_loai->fetch_assoc()['maloai'];
    }

    // 2. Thực hiện lệnh DELETE

    $sql_delete = "DELETE FROM sanpham WHERE masanpham = $masanpham";

    if ($conn->query($sql_delete) === TRUE) {
        echo "<script>alert('Xóa sản phẩm mã $masanpham thành công!');</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa sản phẩm: " . $conn->error . ". Vui lòng kiểm tra ràng buộc CSDL.');</script>";
    }
} else {
    echo "<script>alert('Mã sản phẩm không hợp lệ.');</script>";
}

// Chuyển hướng về trang danh sách sản phẩm
header("Location: danhsach_sanpham_theoloai.php?maloai=$maloai");
exit();
?>