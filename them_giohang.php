<?php
session_start();
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Lỗi kết nối: " . $conn->connect_error);
}

if (!isset($_SESSION['idkhachhang'])) {
    echo "<script>alert('Bạn cần đăng nhập trước!'); window.location='dangnhapkhach.html';</script>";
    exit;
}

$idkhachhang = $_SESSION['idkhachhang'];
$masanpham = $_GET['masanpham'];
$soluong = isset($_GET['soluong']) ? intval($_GET['soluong']) : 1;

// --------------------------------------------
// 1. Kiểm tra khách hàng đã có giỏ hay chưa
// --------------------------------------------
$sql_gio = "SELECT idgiohang FROM giohang WHERE idkhachhang = $idkhachhang LIMIT 1";
$result = $conn->query($sql_gio);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $idgiohang = $row['idgiohang'];
} else {
    // Tạo giỏ mới
    $ngay = date("Y-m-d H:i:s");
    $sql_them_gio = "INSERT INTO giohang (idkhachhang, ngaytao, trangthai)
                     VALUES ($idkhachhang, '$ngay', 'dang_sudung')";
    $conn->query($sql_them_gio);
    $idgiohang = $conn->insert_id;
}

// --------------------------------------------
// 2. Kiểm tra sản phẩm đã có trong giỏ hay chưa
// --------------------------------------------
$sql_check_ct = "SELECT idchitietgiohang, soluong FROM chitietgiohang 
                 WHERE idgiohang = $idgiohang AND masanpham = $masanpham LIMIT 1";
$result_ct = $conn->query($sql_check_ct);

// Lấy giá sản phẩm
$sql_sp = "SELECT giaban FROM sanpham WHERE masanpham = $masanpham";
$sp = $conn->query($sql_sp)->fetch_assoc();
$gia = intval($sp['giaban']);

if ($result_ct->num_rows > 0) {
    // Đã có, cập nhật số lượng
    $row_ct = $result_ct->fetch_assoc();
    $soluong_moi = $row_ct['soluong'] + $soluong;
    $thanhtien = $soluong_moi * $gia;

    $sql_update = "UPDATE chitietgiohang 
                   SET soluong = $soluong_moi, thanhtien = '$thanhtien'
                   WHERE idchitietgiohang = " . $row_ct['idchitietgiohang'];

    $conn->query($sql_update);

} else {
    // Chưa có, thêm mới
    $thanhtien = $soluong * $gia;

    $sql_insert = "INSERT INTO chitietgiohang (idgiohang, masanpham, soluong, gia, thanhtien)
                   VALUES ($idgiohang, $masanpham, $soluong, '$gia', '$thanhtien')";
    $conn->query($sql_insert);
}

// --------------------------------------------
// 3. Chuyển về trang giỏ
// --------------------------------------------
echo "<script>alert('Đã thêm vào giỏ hàng!'); window.location='chitietgiohang.php';</script>";
?>
