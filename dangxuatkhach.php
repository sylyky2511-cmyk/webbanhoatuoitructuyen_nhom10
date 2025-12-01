<?php
session_start();
include("connect.php"); 

// KIỂM TRA VÀ LƯU GIỎ HÀNG VÀO CỘT giohang_khach TRƯỚC KHI ĐĂNG XUẤT
if (isset($_SESSION['idkhachhang']) && !empty($_SESSION['cart'])) {
    $idkhachhang = $_SESSION['idkhachhang'];
    
    // Tạo mảng đơn giản chỉ gồm ID sản phẩm và Số lượng
    $dulieu_giohang = [];
    foreach ($_SESSION['cart'] as $id => $item) {
        $dulieu_giohang[$id] = ['soluong' => (int)$item['soluong']]; 
    }
    
    // Chuyển mảng thành chuỗi JSON và escape
    $chuoigiohang_luu = $conn->real_escape_string(json_encode($dulieu_giohang));
    
    // ✅ FIX LỖI: Cập nhật vào cột giohang_khach với chuỗi JSON đã tạo
    $sql_luu = "UPDATE khachhang SET giohang_khach = '$chuoigiohang_luu' WHERE idkhachhang = '$idkhachhang'";
    $conn->query($sql_luu); 
}

// 2. THỰC HIỆN ĐĂNG XUẤT CHUẨN
session_unset();
session_destroy();

header('Location: trangchu.php');
exit;
?>