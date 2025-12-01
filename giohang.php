<?php
session_start();
include("connect.php"); 
$conn->set_charset("utf8");

// --- KIỂM TRA ĐĂNG NHẬP ---
if (!isset($_SESSION['idkhachhang']) || $_SESSION['idkhachhang'] <= 0) {
    // Nếu chưa đăng nhập, chuyển hướng về trang đăng nhập
    header("Location: dangnhapkhach.html");
    exit();
}

$idkhachhang = (int)$_SESSION['idkhachhang'];
$action = isset($_GET['action']) ? $_GET['action'] : '';
$masanpham = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Lấy số lượng từ GET (thường dùng khi thêm sản phẩm)
$soluong_add = isset($_GET['soluong']) ? (int)$_GET['soluong'] : 1; 

// --- 1. LẤY HOẶC TẠO ID GIỎ HÀNG CHO KHÁCH HÀNG ---
// Đảm bảo chỉ lấy giỏ 'active' (đang chờ đặt hàng)
$sql_check_cart = "SELECT idgiohang FROM giohang WHERE idkhachhang = $idkhachhang AND trangthai = 'active'";
$result_check_cart = $conn->query($sql_check_cart);

if ($result_check_cart->num_rows > 0) {
    $row_cart = $result_check_cart->fetch_assoc();
    $idgiohang = (int)$row_cart['idgiohang'];
} else {
    // Tạo giỏ hàng mới nếu chưa có giỏ hàng đang active
    $ngaytao = date("Y-m-d H:i:s");
    $sql_insert_cart = "INSERT INTO giohang (idkhachhang, ngaytao, trangthai) VALUES ($idkhachhang, '$ngaytao', 'active')";
    if ($conn->query($sql_insert_cart) === TRUE) {
        $idgiohang = $conn->insert_id;
    } else {
        // Xử lý lỗi fatal
        echo "Lỗi Fatal: Không thể tạo giỏ hàng mới: " . $conn->error;
        exit();
    }
}


// --- 2. XỬ LÝ CÁC HÀNH ĐỘNG CỦA GIỎ HÀNG (ADD, REMOVE, UPDATE) ---

// a) Xử lý THÊM sản phẩm vào giỏ hàng (action=add)
if ($action === 'add' && $masanpham > 0 && $soluong_add > 0) {
    // 2.1. Lấy giá sản phẩm để lưu vào chi tiết giỏ hàng (giá tại thời điểm mua)
    $sql_get_price = "SELECT giaban FROM sanpham WHERE masanpham = $masanpham";
    $result_price = $conn->query($sql_get_price);
    
    if ($result_price->num_rows > 0) {
        $row_price = $result_price->fetch_assoc();
        // Giả sử cột giaban là Varchar hoặc String đã được định dạng (vd: "100.000")
        $gia_sp = $conn->real_escape_string($row_price['giaban']); 
        
        // 2.2. Kiểm tra xem sản phẩm đã có trong chi tiết giỏ hàng chưa
        $sql_check_item = "SELECT soluong, gia FROM chitietgiohang WHERE idgiohang = $idgiohang AND masanpham = $masanpham";
        $result_check_item = $conn->query($sql_check_item);

        if ($result_check_item->num_rows > 0) {
            // Sản phẩm đã có: Cập nhật số lượng
            $row_item = $result_check_item->fetch_assoc();
            $soluong_moi = (int)$row_item['soluong'] + $soluong_add;
            $sql_update_item = "UPDATE chitietgiohang SET soluong = $soluong_moi WHERE idgiohang = $idgiohang AND masanpham = $masanpham";
            $conn->query($sql_update_item);
        } else {
            // Sản phẩm chưa có: Thêm mới
            $sql_insert_item = "INSERT INTO chitietgiohang (idgiohang, masanpham, soluong, gia) 
                                 VALUES ($idgiohang, $masanpham, $soluong_add, '$gia_sp')";
            $conn->query($sql_insert_item);
        }
    }
    // Chuyển hướng về trang giỏ hàng (loại bỏ tham số action=add)
    header('Location: giohang.php');
    exit();
}

// b) Xử lý xóa sản phẩm (action=remove)
if ($action === 'remove' && $masanpham > 0) {
    $sql_delete_item = "DELETE FROM chitietgiohang WHERE idgiohang = $idgiohang AND masanpham = $masanpham";
    $conn->query($sql_delete_item);
    // Chuyển hướng về trang giỏ hàng (loại bỏ tham số action=remove)
    header('Location: giohang.php');
    exit();
}

// c) Xử lý cập nhật giỏ hàng (update_cart)
if (isset($_POST['update_cart']) && isset($_POST['soluong_sp'])) {
    $soluong_sp = $_POST['soluong_sp'];
    
    foreach ($soluong_sp as $sp_id => $sl) {
        $sp_id = (int)$sp_id;
        $sl = (int)$sl;

        if ($sl > 0) {
            // Cập nhật số lượng
            $sql_update = "UPDATE chitietgiohang SET soluong = $sl WHERE idgiohang = $idgiohang AND masanpham = $sp_id";
            $conn->query($sql_update);
        } else {
            // Nếu số lượng là 0 hoặc âm, xóa sản phẩm khỏi giỏ hàng
            $sql_delete = "DELETE FROM chitietgiohang WHERE idgiohang = $idgiohang AND masanpham = $sp_id";
            $conn->query($sql_delete);
        }
    }
    // Chuyển hướng về trang giỏ hàng (để tránh resubmit form)
    header('Location: giohang.php');
    exit();
}

// --- 3. HIỂN THỊ CHI TIẾT GIỎ HÀNG (SỬ DỤNG $idgiohang ĐÃ LẤY TỪ DB) ---
// Lấy chi tiết sản phẩm trong giỏ hàng
$sql_cart_items = "SELECT ctg.masanpham, ctg.soluong, sp.tensanpham, sp.hinhanh, ctg.gia AS giaban_luutru
                   FROM chitietgiohang ctg
                   JOIN sanpham sp ON ctg.masanpham = sp.masanpham
                   WHERE ctg.idgiohang = $idgiohang";
$result_cart_items = $conn->query($sql_cart_items);

$tong_tien = 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng của bạn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .quantity-input { width: 60px; text-align: center; border: 1px solid #ccc; padding: 5px; border-radius: 4px; }
        .table th, .table td { padding: 10px; vertical-align: middle; } /* Thêm vertical-align */
        .btn-update { background-color: #f97316; color: white; padding: 10px 20px; border-radius: 6px; font-weight: bold; }
        .btn-checkout { background-color: #10b981; color: white; padding: 10px 20px; border-radius: 6px; font-weight: bold; }
        .btn-remove { color: #ef4444; }
        /* CSS CHỈNH KÍCH THƯỚC ẢNH */
        .product-img { 
            width: 80px; 
            height: 80px; 
            object-fit: cover; 
            border-radius: 4px; 
            display: block; 
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
<a href="trangchu.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 font-bold">
                    Trang chủ
                </a>
<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-xl">
    <h1 class="text-3xl font-bold mb-6 text-green-600 border-b pb-2">🛒 Giỏ hàng của bạn</h1>
    <form method="POST" action="giohang.php" class="cart-form">
        <?php if ($result_cart_items->num_rows > 0): ?>
            
            <div class="overflow-x-auto mb-6 border rounded-lg shadow-md">
                <table class="min-w-full divide-y divide-gray-200 table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ảnh</th> <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Giá</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Số lượng</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Thành tiền</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Xóa</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php while ($item = $result_cart_items->fetch_assoc()): 
                            // Lấy số lượng từ CSDL
                            $item_soluong = (int)$item['soluong'];
                            // Lấy giá lưu trữ (tại thời điểm thêm vào giỏ)
                            $gia_luutru_str = $item['giaban_luutru']; 
                            // Chuyển chuỗi tiền tệ (ví dụ: "100.000") thành số để tính toán
                            // (Loại bỏ dấu phân cách hàng nghìn)
                            $gia_luutru = (float)str_replace(['.', ','], '', $gia_luutru_str); 
                            
                            $thanh_tien_item = $gia_luutru * $item_soluong;
                            $tong_tien += $thanh_tien_item;
                        ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap"> <img src="http://localhost/webbanhoatuoitructuyen/<?= htmlspecialchars($item['hinhanh']) ?>" 
                                     alt="<?= htmlspecialchars($item['tensanpham']) ?>" 
                                     class="product-img"> </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?= htmlspecialchars($item['tensanpham']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <?= number_format($gia_luutru, 0, ',', '.') ?> đ
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <input type="number" 
                                    name="soluong_sp[<?= $item['masanpham'] ?>]" 
                                    value="<?= $item_soluong ?>" 
                                    min="0" 
                                    class="quantity-input"> 
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-semibold text-sm price">
                                <?= number_format($thanh_tien_item, 0, ',', '.') ?> đ
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="giohang.php?action=remove&id=<?= $item['masanpham'] ?>" 
                                    class="btn-remove"
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');"><i class="fa fa-trash"></i> Xóa</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="total-section flex justify-end items-center space-x-4">
                <h3 class="text-xl font-bold">Tổng cộng: <span class="text-red-600 ml-2"><?= number_format($tong_tien, 0, ',', '.') ?> đ</span></h3>
            </div>
            
            <div class="flex justify-between mt-6 border-t pt-4">
                <button type="submit" name="update_cart" class="btn-update hover:bg-orange-600">
                    <i class="fa fa-sync-alt"></i> Cập nhật giỏ hàng
                </button>
                <a href="dathang.php" class="btn-checkout hover:bg-emerald-600">
                    <i class="fa fa-shipping-fast"></i> Đặt hàng
                </a>
            </div>

        <?php else: ?>
            <p class="text-lg text-center py-10 text-gray-500">Giỏ hàng của bạn đang trống. Hãy thêm sản phẩm vào giỏ nhé!</p>
            <div class="text-center">
                <a href="trangchu.php" class="text-indigo-600 hover:underline font-semibold"><i class="fa fa-arrow-left"></i> Tiếp tục mua sắm</a>
            </div>
        <?php endif; ?>
    </form>
</div>

</body>
</html>