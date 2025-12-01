<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// --- 1. KIỂM TRA ĐĂNG NHẬP VÀ DỮ LIỆU POST ---
// Giả định ID khách hàng là $_SESSION['idkhachhang']
if (!isset($_SESSION['idkhachhang']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Truy cập không hợp lệ.";
    header("Location: trangchu.php?page=giohang");
    exit;
}

$user_id = (int)$_SESSION['idkhachhang'];

// Lấy thông tin người nhận và thanh toán từ form
// Sử dụng mysqli_real_escape_string để bảo mật
$ho_ten = $conn->real_escape_string($_POST['ho_ten_nhan'] ?? '');
$dia_chi = $conn->real_escape_string($_POST['dia_chi_nhan'] ?? '');
$dien_thoai = $conn->real_escape_string($_POST['dien_thoai_nhan'] ?? '');
$hinh_thuc_tt = $conn->real_escape_string($_POST['hinh_thuc_tt'] ?? 'COD');
$hinh_thuc_vc = $conn->real_escape_string($_POST['hinh_thuc_vc'] ?? 'Giao tận nơi');

$ngay_dat = date("Y-m-d H:i:s");
$tinh_trang = "Chờ xác nhận";
$phi_van_chuyen = ($hinh_thuc_vc == 'Giao tận nơi') ? 30000 : 0;
$tong_tien_hang = 0;
$cart_items = [];

// --- 2. LẤY DỮ LIỆU GIỎ HÀNG ---
$sql_cart = "SELECT idgiohang FROM giohang WHERE idkhachhang = $user_id";
$result_cart = $conn->query($sql_cart);
$cart = $result_cart->fetch_assoc();

if (!$cart) {
    $_SESSION['error'] = "Không tìm thấy giỏ hàng đang hoạt động.";
    header("Location: trangchu.php?page=thanhtoan");
    exit;
}
$cart_id = (int)$cart['idgiohang'];

// Lấy chi tiết giỏ hàng và giá bán hiện tại
$sql_items = "SELECT 
                ctgh.*, 
                sp.giaban, 
                sp.tensanpham,
                ms.tenmau,
                kt.kichthuoc
              FROM chitietgiohang ctgh
              JOIN sanpham sp ON ctgh.masanpham = sp.masanpham
              JOIN mausac ms ON ctgh.mamau = ms.mamau
              JOIN kichthuocbo kt ON ctgh.makichthuoc = kt.makichthuoc
              WHERE ctgh.idgiohang = $cart_id";
$result_items = $conn->query($sql_items);

if ($result_items && $result_items->num_rows > 0) {
    while ($item = $result_items->fetch_assoc()) {
        $tong_tien_hang += (int)$item['giaban'] * (int)$item['soluong'];
        $cart_items[] = $item;
    }
} else {
    $_SESSION['error'] = "Giỏ hàng đang trống hoặc lỗi dữ liệu sản phẩm.";
    header("Location: trangchu.php?page=thanhtoan");
    exit;
}

$tong_thanh_toan = $tong_tien_hang + $phi_van_chuyen;


// --- 3. BẮT ĐẦU GIAO DỊCH (TRANSACTION) SỬ DỤNG MYSQLI ---
$conn->begin_transaction();
$dat_hang_thanh_cong = false;

try {
    // 3a. INSERT VÀO BẢNG DONHANG
    // Chú ý: Cần đảm bảo các cột hoten_nhan, diachi_nhan, dienthoai_nhan tồn tại trong bảng donhang
    $sql_insert_order = "INSERT INTO donhang (idkhachhang, ngaydat, tongtien, hinhthucthanhtoan, hinhthucvanchuyen, tinhtrang, hoten_nhan, diachi_nhan, dienthoai_nhan) 
                         VALUES ('$user_id', '$ngay_dat', '$tong_thanh_toan', '$hinh_thuc_tt', '$hinh_thuc_vc', '$tinh_trang', '$ho_ten', '$dia_chi', '$dien_thoai')";
    
    if (!$conn->query($sql_insert_order)) {
        throw new Exception("Lỗi tạo đơn hàng: " . $conn->error);
    }

    $order_id = $conn->insert_id; // Lấy ID của đơn hàng vừa tạo

    // 3b. INSERT VÀO BẢNG CHITIETDONHANG
    // Chú ý: Cần đảm bảo các cột mamau, makichthuoc tồn tại trong bảng chitietdonhang
    foreach ($cart_items as $item) {
        $masanpham = (int)$item['masanpham'];
        $soluongdat = (int)$item['soluong'];
        $giaban_current = (int)$item['giaban'];
        $mamau = (int)$item['mamau']; 
        $makichthuoc = (int)$item['makichthuoc'];

        $sql_insert_detail = "INSERT INTO chitietdonhang (madonhang, masanpham, soluongdat, giaban, mamau, makichthuoc) 
                              VALUES ('$order_id', '$masanpham', '$soluongdat', '$giaban_current', '$mamau', '$makichthuoc')";
        
        if (!$conn->query($sql_insert_detail)) {
            throw new Exception("Lỗi tạo chi tiết đơn hàng: " . $conn->error);
        }
    }

    // 3c. XÓA GIỎ HÀNG VÀ CHI TIẾT GIỎ HÀNG
    $sql_delete_items = "DELETE FROM chitietgiohang WHERE idgiohang = $cart_id";
    if (!$conn->query($sql_delete_items)) {
        throw new Exception("Lỗi xóa chi tiết giỏ hàng: " . $conn->error);
    }
    
    $sql_delete_cart = "DELETE FROM giohang WHERE idgiohang = $cart_id";
    if (!$conn->query($sql_delete_cart)) {
        throw new Exception("Lỗi xóa giỏ hàng: " . $conn->error);
    }

    // --- 4. HOÀN TẤT VÀ CHUYỂN HƯỚNG ---
    $conn->commit();
    $dat_hang_thanh_cong = true;

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "LỖI ĐẶT HÀNG: " . $e->getMessage();
}

if ($dat_hang_thanh_cong) {
    header("Location: trangchu.php?page=dat_hang_thanh_cong&order_id=$order_id");
    exit();
} else {
    // Quay lại trang thanh toán nếu có lỗi
    header("Location: trangchu.php?page=thanhtoan");
    exit();
}