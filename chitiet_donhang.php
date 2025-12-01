<?php
session_start();
require_once 'connect.php';
$conn->set_charset("utf8");

// --- 1. KIỂM TRA QUYỀN VÀ LẤY ID ĐƠN HÀNG ---
if (!isset($_SESSION['vaitro']) || $_SESSION['vaitro'] != 'admin') {
    header("Location: dangnhapadmin.html");
    exit();
}

$madonhang = isset($_GET['madonhang']) ? (int)$_GET['madonhang'] : 0;
if ($madonhang <= 0) {
    echo "<h1 style='color: red;'>Không có đơn hàng nào được chọn hoặc ID không hợp lệ!</h1>";
    exit();
}

// Hàm format tiền tệ
function format_currency($amount) {
    // Đảm bảo xử lý đầu vào là số
    $amount = (float)str_replace(['.', ','], '', $amount);
    return number_format($amount, 0, ',', '.') . ' đ';
}

// --- 2. TRUY VẤN THÔNG TIN ĐƠN HÀNG & KHÁCH HÀNG (ĐÃ FIX LỖI CSDL) ---
$sql_donhang = "SELECT dh.madonhang, dh.ngaydathang, dh.tinhtrangdonhang,
                       kh.hoten AS tenkhachhang, kh.dienthoai, kh.Diachi, kh.Email
                FROM donhang dh
                JOIN khachhang kh ON dh.idkhachhang = kh.idkhachhang
                WHERE dh.madonhang = $madonhang"; 

$result_donhang = $conn->query($sql_donhang);

if ($result_donhang === FALSE) { 
    echo "<h1 style='color: red;'>Lỗi truy vấn CSDL (Thông tin đơn hàng)!</h1>";
    exit();
}

if ($result_donhang->num_rows == 0) {
    echo "<h1 style='color: red;'>Không tìm thấy đơn hàng #$madonhang</h1>";
    exit();
}

$donhang_info = $result_donhang->fetch_assoc(); // Đổi tên biến thành $donhang_info

// --- 3. TRUY VẤN CHI TIẾT SẢN PHẨM VÀ TÍNH TỔNG TIỀN ---
$sql_chitiet = "SELECT ctdh.soluongdat, ctdh.giaban, sp.tensanpham
                FROM chitietdonhang ctdh
                JOIN sanpham sp ON ctdh.masanpham = sp.masanpham
                WHERE ctdh.madonhang = $madonhang";

$result_chitiet = $conn->query($sql_chitiet);
$chitiet_sanpham = [];
$tong_tien_hang = 0;
$phi_van_chuyen = 30000; // Giả định phí vận chuyển cố định

if ($result_chitiet === FALSE) {
    echo "<h1 style='color: red;'>Lỗi truy vấn chi tiết sản phẩm!</h1>";
    exit();
}

if ($result_chitiet->num_rows > 0) {
    while ($row = $result_chitiet->fetch_assoc()) {
        // Tính thành tiền và cộng vào tổng tiền
        $giaban_num = (float)str_replace(['.', ','], '', $row['giaban']);
        $thanh_tien = $row['soluongdat'] * $giaban_num;
        $tong_tien_hang += $thanh_tien;
        
        $chitiet_sanpham[] = $row;
    }
}
$tong_thanh_toan = $tong_tien_hang + $phi_van_chuyen;
// Khai báo lại biến $hoadon để phần HTML không lỗi, sử dụng các giá trị tính toán được
$hoadon = [
    'madonhang' => $donhang_info['madonhang'],
    'ngaydathang' => $donhang_info['ngaydathang'],
    'tinhtrangdonhang' => $donhang_info['tinhtrangdonhang'],
    'tenkhachhang' => $donhang_info['tenkhachhang'],
    'dienthoai' => $donhang_info['dienthoai'],
    'Email' => $donhang_info['Email'],
    'Diachi' => $donhang_info['Diachi'],
    'tongtienhang' => $tong_tien_hang,
    'phivanchuyen' => $phi_van_chuyen,
    'tongthanhtoan' => $tong_thanh_toan,
    'hinhthucthanhtoan' => 'N/A', // Không có cột này trong CSDL, gán tạm
    'hinhthucvanchuyen' => 'N/A', // Không có cột này trong CSDL, gán tạm
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết đơn hàng #<?php echo $madonhang; ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
</style>
</head>
<body class="p-10 bg-gray-100">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-xl">
    <h1 class="text-3xl font-bold mb-6 text-indigo-700">Chi tiết đơn hàng #<?php echo $hoadon['madonhang']; ?></h1>
    <p class="text-sm text-gray-500 mb-6">Ngày đặt: <?php echo date('d/m/Y H:i:s', strtotime($hoadon['ngaydathang'])); ?></p>

    <div class="mb-6 p-3 rounded-lg 
    <?php 
    $status_class = '';
    switch ($hoadon['tinhtrangdonhang']) {
        case 'Chờ duyệt': $status_class = 'bg-yellow-100 text-yellow-800'; break;
        case 'Đang giao': $status_class = 'bg-blue-100 text-blue-800'; break;
        case 'Hoàn tất': $status_class = 'bg-green-100 text-green-800'; break;
        case 'Đã hủy': $status_class = 'bg-red-100 text-red-800'; break;
        default: $status_class = 'bg-gray-100 text-gray-800'; break;
    }
    echo $status_class;
    ?>">
        <i class="fa fa-info-circle mr-2"></i>
        Trạng thái đơn hàng: <span class="font-bold"><?php echo htmlspecialchars($hoadon['tinhtrangdonhang']); ?></span>
    </div>

    <h2 class="text-xl font-semibold mb-3 border-b pb-2 text-indigo-600">Thông tin khách hàng & Giao nhận</h2>
    <div class="info-grid text-gray-700">
        <div>
            <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($hoadon['tenkhachhang'] ?? 'N/A'); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($hoadon['dienthoai'] ?? 'N/A'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($hoadon['Email'] ?? 'N/A'); ?></p>
        </div>
        <div>
            <p><strong>Địa chỉ giao:</strong> <?php echo htmlspecialchars($hoadon['Diachi'] ?? 'N/A'); ?></p>
            <p><strong>Thanh toán:</strong> <?php echo htmlspecialchars($hoadon['hinhthucthanhtoan'] ?? 'N/A'); ?></p>
            <p><strong>Vận chuyển:</strong> <?php echo htmlspecialchars($hoadon['hinhthucvanchuyen'] ?? 'N/A'); ?></p>
        </div>
    </div>
    
    <h2 class="text-xl font-semibold mt-8 mb-3 border-b pb-2 text-indigo-600">Danh sách sản phẩm</h2>
    <div class="overflow-x-auto shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <th class="px-4 py-3">Sản phẩm</th>
                    <th class="px-4 py-3 text-center">Số lượng</th>
                    <th class="px-4 py-3 text-right">Giá bán</th>
                    <th class="px-4 py-3 text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (!empty($chitiet_sanpham)): ?>
                    <?php 
                    foreach ($chitiet_sanpham as $item): 
                        $giaban_num = (float)str_replace(['.', ','], '', $item['giaban']);
                        $thanh_tien = $item['soluongdat'] * $giaban_num;
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-medium text-gray-900"><?php echo htmlspecialchars($item['tensanpham']); ?></td>
                        <td class="px-4 py-2 text-center text-sm"><?php echo htmlspecialchars($item['soluongdat']); ?></td>
                        <td class="px-4 py-2 text-right text-sm"><?php echo format_currency($giaban_num); ?></td>
                        <td class="px-4 py-2 text-right font-semibold text-sm"><?php echo format_currency($thanh_tien); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">Không có chi tiết sản phẩm nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h2 class="text-xl font-semibold mt-8 mb-3 border-b pb-2 text-indigo-600">Tổng kết</h2>
    <div class="flex justify-end">
        <div class="w-full md:w-1/2 p-4 border rounded-lg shadow-sm">
            <p class="flex justify-between mb-1">Tổng tiền hàng: <span class="font-semibold"><?php echo format_currency($hoadon['tongtienhang'] ?? 0); ?></span></p>
            <p class="flex justify-between mb-2">Phí vận chuyển: <span class="font-semibold"><?php echo format_currency($hoadon['phivanchuyen'] ?? 0); ?></span></p>
            <hr class="border-t-2 border-indigo-200">
            <p class="flex justify-between text-lg font-bold mt-2">Tổng thanh toán: <span class="text-red-600"><?php echo format_currency($hoadon['tongthanhtoan'] ?? 0); ?></span></p>
        </div>
    </div>
    
    <div class="mt-8">
        <a href="donhang.php" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
            <i class="fa fa-arrow-left mr-2"></i> Quay lại danh sách đơn hàng
        </a>
    </div>
</div>

</body>
</html>