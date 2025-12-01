<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tendangnhap = trim($_POST['username']);
    $matkhau = trim($_POST['password']);

    // Kiểm tra tài khoản khách hàng và lấy cột giohang_khach
    $sql = "SELECT * FROM khachhang 
            WHERE (Email='$tendangnhap' OR tendangnhap='$tendangnhap') 
            AND matkhau='$matkhau' 
            AND vaitro='user'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $nguoi_dung = $result->fetch_assoc();

        // Lưu session đăng nhập khách hàng
        $_SESSION['username'] = $nguoi_dung['tendangnhap'];
        $_SESSION['hoten'] = $nguoi_dung['hoten'];
        $_SESSION['vaitro'] = $nguoi_dung['vaitro'];
        $_SESSION['idkhachhang'] = $nguoi_dung['idkhachhang'];
        $_SESSION['makhachhang'] = $nguoi_dung['idkhachhang'];

        // Khôi phục giỏ hàng từ database
        $chuoi_gio_hang_db = $nguoi_dung['giohang_khach']; 
        
        // Khởi tạo giỏ hàng rỗng trước khi khôi phục
        $_SESSION['cart'] = []; 
        
        if (!empty($chuoi_gio_hang_db)) {
            $du_lieu_gio_hang = json_decode($chuoi_gio_hang_db, true);

            if (is_array($du_lieu_gio_hang) && !empty($du_lieu_gio_hang)) {
                
                // Lấy danh sách ID sản phẩm
                $danh_sach_ma_sp = implode(",", array_keys($du_lieu_gio_hang));

                // Truy vấn CSDL để tải thông tin chi tiết 
                $cau_truy_van_lay_sp = "SELECT masanpham, tensanpham, giaban, hinhanh FROM sanpham WHERE masanpham IN ($danh_sach_ma_sp)";
                $ket_qua_sp = $conn->query($cau_truy_van_lay_sp);

                if ($ket_qua_sp && $ket_qua_sp->num_rows > 0) {
                    while ($thong_tin_sp = $ket_qua_sp->fetch_assoc()) {
                        $ma_san_pham = $thong_tin_sp['masanpham'];
                        
                        // Khôi phục giỏ hàng vào Session
                        $_SESSION['cart'][$ma_san_pham] = [
                            'masanpham' => $thong_tin_sp['masanpham'], // Thêm masanpham
                            'tensanpham' => $thong_tin_sp['tensanpham'],
                            'giaban' => $thong_tin_sp['giaban'],
                            'hinhanh' => $thong_tin_sp['hinhanh'],
                            'soluong' => $du_lieu_gio_hang[$ma_san_pham]['soluong'] 
                        ];
                    }
                }
            }
        }
        header("Location: trangchu.php");
        exit();
    } else {
        echo "<script>alert('Sai thông tin đăng nhập!'); window.location.href='dangnhapkhach.html';</script>";
    }
} else {
    header("Location: dangnhapkhach.html");
    exit();
}
?>