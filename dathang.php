<?php
session_start();
include("connect.php"); 
$conn->set_charset("utf8");

if (!isset($_SESSION['idkhachhang']) || $_SESSION['idkhachhang'] <= 0) { 
    echo "<script>alert('Bạn cần đăng nhập để đặt hàng!'); window.location='dangnhapkhach.html';</script>";
    exit;
}

$makhachhang = (int)$_SESSION['idkhachhang'];
$tongtien_hang = 0;
$total_quantity = 0;

// Hàm định dạng tiền tệ
function format_currency($amount) {
    if (!is_numeric($amount)) {
        // Trường hợp giá trị truyền vào không phải số (là chuỗi giá có định dạng sẵn)
        return $amount . ' đ';
    }
    // Trường hợp giá trị truyền vào là số (dùng cho tổng tiền đã tính)
    return number_format($amount, 0, ',', '.') . ' đ';
}

// Hàm chuyển đổi chuỗi giá thành số nguyên (ví dụ: "100.000" -> 100000)
function parse_currency_string($currency_string) {
    // Loại bỏ tất cả dấu chấm, phẩy, và khoảng trắng
    $cleaned_string = preg_replace('/[.,\s]/', '', $currency_string);
    return is_numeric($cleaned_string) ? (float)$cleaned_string : 0;
}


// 1. Lấy thông tin khách hàng (giữ nguyên)
$sql_kh = "SELECT hoten, dienthoai, Diachi, Email FROM khachhang WHERE idkhachhang = $makhachhang";
$result_kh = $conn->query($sql_kh);
// ... (Kiểm tra kết quả khách hàng giữ nguyên) ...
if ($result_kh->num_rows == 0) {
    echo "<script>alert('Không tìm thấy thông tin khách hàng!'); window.location='trangchu.php';</script>";
    exit;
}
$khachhang_info = $result_kh->fetch_assoc();

// 2. Lấy ID giỏ hàng đang active (giữ nguyên)
$sql_giohang = "SELECT idgiohang FROM giohang WHERE idkhachhang = $makhachhang AND trangthai = 'active'";
$result_giohang = $conn->query($sql_giohang);
// ... (Kiểm tra kết quả giỏ hàng giữ nguyên) ...
if ($result_giohang->num_rows == 0) {
    echo "<script>alert('Giỏ hàng của bạn đang trống!'); window.location='giohang.php';</script>";
    exit;
}
$giohang_row = $result_giohang->fetch_assoc();
$idgiohang = (int)$giohang_row['idgiohang'];


// 3. Lấy danh sách sản phẩm (chi tiết giỏ hàng) và tính tổng tiền
$sql_cart_items = "SELECT ctg.masanpham, ctg.soluong, ctg.gia, sp.tensanpham 
                   FROM chitietgiohang ctg
                   JOIN sanpham sp ON ctg.masanpham = sp.masanpham
                   WHERE ctg.idgiohang = $idgiohang";
$result_cart_items = $conn->query($sql_cart_items);

$cart_items = [];
if ($result_cart_items->num_rows > 0) {
    while ($row = $result_cart_items->fetch_assoc()) {
        
        // SỬ DỤNG HÀM MỚI ĐỂ ĐẢM BẢO CHUYỂN ĐỔI CHUỖI GIÁ THÀNH SỐ
        $gia_sanpham_num = parse_currency_string($row['gia']); 
        $soluong = (int)$row['soluong'];

        // TÍNH TOÁN THÀNH TIỀN KHẮC PHỤC LỖI HIỂN THỊ
        $thanh_tien_moi = $gia_sanpham_num * $soluong; 
        
        // Gán thành tiền đã tính vào mảng để hiển thị
        $row['thanhtien_calculated'] = $thanh_tien_moi; 
        
        $cart_items[] = $row;
        $tongtien_hang += $thanh_tien_moi; // Cộng dồn tổng tiền hàng
        $total_quantity += $soluong;
    }
} else {
    echo "<script>alert('Giỏ hàng của bạn đang trống!'); window.location='giohang.php';</script>";
    exit;
}

$phivanchuyen = 30000;
$tong_thanh_toan = $tongtien_hang + $phivanchuyen;

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đặt hàng</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-xl">
        <h1 class="text-3xl font-bold mb-6 text-indigo-700 border-b pb-2">Xác nhận và Đặt hàng</h1>
        
        <form action="thanhtoan.php" method="POST">
            <div class="mb-8 p-4 border rounded-lg bg-indigo-50">
                <h2 class="text-xl font-semibold mb-3 text-indigo-800">Thông tin giao hàng</h2>
                <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($khachhang_info['hoten']); ?></p>
                <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($khachhang_info['dienthoai']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($khachhang_info['Email']); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($khachhang_info['Diachi']); ?></p>
                <input type="hidden" name="hoten" value="<?php echo htmlspecialchars($khachhang_info['hoten']); ?>">
                <input type="hidden" name="dienthoai" value="<?php echo htmlspecialchars($khachhang_info['dienthoai']); ?>">
                <input type="hidden" name="diachi" value="<?php echo htmlspecialchars($khachhang_info['Diachi']); ?>">
                <input type="hidden" name="tongtien" value="<?php echo $tong_thanh_toan; ?>">
                </div>

            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h2 class="text-xl font-semibold mb-3 text-indigo-700">Hình thức vận chuyển</h2>
                    <div class="p-4 border rounded-lg bg-white shadow-sm">
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="hinhthucvanchuyen" value="Giao tận nơi" checked class="form-radio text-indigo-600">
                            <span class="text-gray-700">Giao tận nơi (Phí: <?php echo format_currency($phivanchuyen); ?>)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-3 text-indigo-700">Hình thức thanh toán</h2>
                    <div class="p-4 border rounded-lg bg-white shadow-sm">
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="hinhthucthanhtoan" value="Thanh toán khi nhận hàng (COD)" checked class="form-radio text-indigo-600">
                            <span class="text-gray-700">Thanh toán khi nhận hàng (COD)</span>
                        </label>
                        </div>
                </div>
            </div>

            <h2 class="text-xl font-semibold mt-8 mb-3 border-b pb-2 text-indigo-700">Sản phẩm trong giỏ</h2>
            <div class="overflow-x-auto shadow-md rounded-lg mb-8">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-4 py-3">Sản phẩm</th>
                            <th class="px-4 py-3 text-center">SL</th>
                            <th class="px-4 py-3 text-right">Giá bán</th>
                            <th class="px-4 py-3 text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($cart_items as $item): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 font-medium text-gray-900"><?php echo htmlspecialchars($item['tensanpham']); ?></td>
                            <td class="px-4 py-2 text-center text-sm"><?php echo htmlspecialchars($item['soluong']); ?></td>
                            <td class="px-4 py-2 text-right text-sm"><?php echo format_currency($item['gia']); ?></td>
                            <td class="px-4 py-2 text-right font-semibold text-sm"><?php echo format_currency($item['thanhtien_calculated']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <div class="w-full md:w-1/2 p-4 border rounded-lg shadow-lg bg-indigo-50">
                    <p class="flex justify-between mb-1">Tổng tiền hàng: <span class="font-semibold"><?php echo format_currency($tongtien_hang); ?></span></p>
                    <p class="flex justify-between mb-2">Phí vận chuyển: <span class="font-semibold"><?php echo format_currency($phivanchuyen); ?></span></p>
                    <hr class="border-t-2 border-indigo-200">
                    <p class="flex justify-between text-lg font-bold mt-2">Tổng thanh toán: <span class="text-red-600 text-2xl"><?php echo format_currency($tong_thanh_toan); ?></span></p>
                </div>
            </div>
            
            <div class="flex justify-between mt-8">
                <a href="giohang.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 font-bold">
                    Quay lại giỏ hàng
                </a>
                <button type="submit" name="dathang" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-bold text-lg">
                    HOÀN TẤT ĐẶT HÀNG
                </button>
            </div>
        </form>
    </div>

</body>
</html>