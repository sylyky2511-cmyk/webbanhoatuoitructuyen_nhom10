<?php
session_start();
include("connect.php");
$conn->set_charset("utf8");

// Hàm format tiền tệ
function format_currency($amount) {
    // Ép kiểu chuỗi tiền tệ (ví dụ: "100.000") thành số nguyên/float
    $amount = (float)str_replace(['.', ','], '', $amount);
    return number_format($amount, 0, ',', '.') . ' đ';
}

// --- PHẦN 1: XỬ LÝ TẠO ĐƠN HÀNG (Khi form từ dathang.php POST sang) ---
if (!isset($_SESSION['idkhachhang']) || !isset($_POST['dathang'])) { 
    // Nếu chưa đăng nhập hoặc truy cập trực tiếp mà không qua nút Đặt hàng
    // Nếu có tham số madonhang thì vẫn cho phép hiển thị hóa đơn (Phần 2)
    if (!isset($_GET['madonhang'])) {
        header("Location: dangnhapkhach.html");
        exit;
    }
}

if (isset($_POST['dathang'])) {
    $makhachhang = (int)$_SESSION['idkhachhang'];
    $ngaydat = date('Y-m-d H:i:s');
    // Lấy thông tin thanh toán/vận chuyển từ POST
    $hinhthucthanhtoan = $conn->real_escape_string($_POST['hinhthucthanhtoan'] ?? 'N/A');
    $hinhthucvanchuyen = $conn->real_escape_string($_POST['hinhthucvanchuyen'] ?? 'N/A');
    $tinhtrangdonhang = 'Chờ duyệt'; 

    try {
        // Bắt đầu transaction để đảm bảo dữ liệu nhất quán
        $conn->begin_transaction();

        // 1. Tìm ID giỏ hàng đang active
        $sql_giohang = "SELECT idgiohang FROM giohang WHERE idkhachhang = $makhachhang AND trangthai = 'active'";
        $result_giohang = $conn->query($sql_giohang);

        if ($result_giohang->num_rows == 0) {
            throw new Exception("Giỏ hàng không tồn tại hoặc đã được đặt.");
        }

        $giohang_row = $result_giohang->fetch_assoc();
        $idgiohang = (int)$giohang_row['idgiohang'];

        // 2. Lấy chi tiết giỏ hàng và tính tổng số lượng
        $sql_cart_items = "SELECT masanpham, soluong, gia FROM chitietgiohang WHERE idgiohang = $idgiohang";
        $result_cart_items = $conn->query($sql_cart_items);
        
        if ($result_cart_items->num_rows == 0) {
            throw new Exception("Chi tiết giỏ hàng trống.");
        }

        $cart_items = [];
        $total_quantity = 0;
        
        while ($row = $result_cart_items->fetch_assoc()) {
            $cart_items[] = [
                'masanpham' => (int)$row['masanpham'],
                'soluong' => (int)$row['soluong'],
                'gia_luu_db' => $row['gia'] 
            ];
            $total_quantity += (int)$row['soluong'];
        }

        // 3. TẠO ĐƠN HÀNG (INSERT vào donhang)
        $sql_donhang = "INSERT INTO donhang (idkhachhang, ngaydathang, soluongdat, hinhthucthanhtoan, hinhthucvanchuyen, tinhtrangdonhang)
                VALUES ($makhachhang, '$ngaydat', $total_quantity, '$hinhthucthanhtoan', '$hinhthucvanchuyen', '$tinhtrangdonhang')";
        
        if ($conn->query($sql_donhang) !== TRUE) {
            throw new Exception("Lỗi tạo đơn hàng: " . $conn->error);
        }
        $madonhang = $conn->insert_id;

        // 4. Lưu chi tiết đơn hàng (INSERT vào chitietdonhang)
        foreach ($cart_items as $item) {
            $masp = $item['masanpham'];
            $soluong = $item['soluong'];
            $gia_luu_db = $item['gia_luu_db']; 
            
            $sql_ct = "INSERT INTO chitietdonhang (madonhang, masanpham, soluongdat, giaban)
                       VALUES ($madonhang, $masp, $soluong, '$gia_luu_db')";

            if ($conn->query($sql_ct) !== TRUE) {
                throw new Exception("Lỗi tạo chi tiết đơn hàng: " . $conn->error);
            }
        }

        // 5. Cập nhật trạng thái giỏ hàng thành 'ordered' và xóa chi tiết giỏ hàng
        $conn->query("UPDATE giohang SET trangthai = 'ordered' WHERE idgiohang = $idgiohang");
        $conn->query("DELETE FROM chitietgiohang WHERE idgiohang = $idgiohang"); // Dọn dẹp giỏ hàng

        // 6. Hoàn tất transaction
        $conn->commit();
        
        // Chuyển hướng để hiển thị hóa đơn (Sử dụng GET để tránh resubmit form)
        header("Location: thanhtoan.php?madonhang=$madonhang");
        exit;

    } catch (Exception $e) {
        // Rollback nếu có bất kỳ lỗi nào xảy ra
        $conn->rollback();
        echo "<script>alert('Đặt hàng thất bại: " . $e->getMessage() . "'); window.location='giohang.php';</script>";
        exit;
    }
}
// --- KẾT THÚC XỬ LÝ TẠO ĐƠN HÀNG ---


// --- PHẦN 2: HIỂN THỊ HÓA ĐƠN (Khi có tham số madonhang trên URL) ---

$madonhang_view = isset($_GET['madonhang']) ? $conn->real_escape_string($_GET['madonhang']) : '';

if (empty($madonhang_view) || !isset($_SESSION['idkhachhang'])) {
    // Nếu không có mã đơn hàng hoặc chưa đăng nhập, chuyển về trang chủ/đăng nhập
    header("Location: trangchu.php");
    exit;
}

$makhachhang = (int)$_SESSION['idkhachhang'];

// Lấy thông tin đơn hàng và chi tiết sản phẩm
$sql = "SELECT ctdh.soluongdat, ctdh.giaban, 
               dh.ngaydathang, dh.hinhthucthanhtoan, dh.hinhthucvanchuyen, dh.tinhtrangdonhang, 
               kh.hoten, kh.dienthoai, kh.Diachi, kh.Email, 
               sp.tensanpham
        FROM chitietdonhang ctdh
        JOIN donhang dh ON ctdh.madonhang = dh.madonhang
        JOIN khachhang kh ON dh.idkhachhang = kh.idkhachhang
        JOIN sanpham sp ON ctdh.masanpham = sp.masanpham
        WHERE dh.madonhang = '$madonhang_view' AND dh.idkhachhang = $makhachhang"; // Thêm điều kiện idkhachhang để bảo mật

$result = $conn->query($sql);

$thongtindonhang = [];
$tong_tien_hang = 0;
$phivanchuyen = 30000; // Giả định phí vận chuyển cố định
$info = null;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()){
        $thongtindonhang[] = $row;
        // Chuyển đổi giá trị giaban (varchar) sang số để tính toán
        $gia_num = (float)str_replace(['.', ','], '', $row['giaban']); 
        $tong_tien_hang += $gia_num * (int)$row['soluongdat'];
    }
    // Lấy thông tin chung từ dòng đầu tiên
    $info = $thongtindonhang[0];
} else {
    // Có thể đơn hàng đã bị hủy hoặc không thuộc về khách hàng này
    echo "<script>alert('Không tìm thấy đơn hàng hoặc bạn không có quyền xem!'); window.location='trangchu.php';</script>";
    exit;
}

$tong_thanh_toan = $tong_tien_hang + $phivanchuyen;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Hóa đơn #<?php echo htmlspecialchars($madonhang_view); ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-xl">
    <h1 class="text-3xl font-bold mb-4 text-green-600">✅ ĐẶT HÀNG THÀNH CÔNG!</h1>
    <h2 class="text-2xl font-semibold mb-6 border-b pb-2">Thông tin Đơn hàng #<?php echo htmlspecialchars($madonhang_view); ?></h2>

    <div class="grid md:grid-cols-2 gap-6 mb-8 text-gray-700">
        <div>
            <h3 class="font-bold text-lg mb-2 text-indigo-700">Thông tin Khách hàng</h3>
            <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($info['hoten']); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($info['dienthoai']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($info['Email']); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($info['Diachi']); ?></p>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-2 text-indigo-700">Trạng thái & Hình thức</h3>
            <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i:s', strtotime($info['ngaydathang'])); ?></p>
            <p><strong>Tình trạng:</strong> <span class="font-bold text-blue-600"><?php echo htmlspecialchars($info['tinhtrangdonhang']); ?></span></p>
            <p><strong>Thanh toán:</strong> <?php echo htmlspecialchars($info['hinhthucthanhtoan']); ?></p>
            <p><strong>Vận chuyển:</strong> <?php echo htmlspecialchars($info['hinhthucvanchuyen']); ?></p>
        </div>
    </div>
    
    <h2 class="text-xl font-semibold mt-8 mb-3 border-b pb-2 text-indigo-700">Chi tiết sản phẩm</h2>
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
                <?php foreach ($thongtindonhang as $row): 
                    $gia_num = (float)str_replace(['.', ','], '', $row['giaban']);
                    $thanh_tien = $gia_num * (int)$row['soluongdat'];
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 font-medium text-gray-900"><?php echo htmlspecialchars($row['tensanpham']); ?></td>
                    <td class="px-4 py-2 text-center text-sm"><?php echo htmlspecialchars($row['soluongdat']); ?></td>
                    <td class="px-4 py-2 text-right text-sm"><?php echo format_currency($gia_num); ?></td>
                    <td class="px-4 py-2 text-right font-semibold text-sm"><?php echo format_currency($thanh_tien); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="flex justify-end">
        <div class="w-full md:w-1/2 p-4 border rounded-lg shadow-lg bg-yellow-50">
            <p class="flex justify-between mb-1">Tổng tiền hàng: <span class="font-semibold"><?php echo format_currency($tong_tien_hang); ?></span></p>
            <p class="flex justify-between mb-2">Phí vận chuyển: <span class="font-semibold"><?php echo format_currency($phivanchuyen); ?></span></p>
            <hr class="border-t-2 border-yellow-200">
            <p class="flex justify-between text-xl font-bold mt-2">Tổng thanh toán: <span class="text-red-600"><?php echo format_currency($tong_thanh_toan); ?></span></p>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="donhang_khach.php" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
            <i class="fa fa-list-alt mr-2"></i> Xem các đơn hàng đã đặt
        </a>
    </div>
</div>

</body>
</html>