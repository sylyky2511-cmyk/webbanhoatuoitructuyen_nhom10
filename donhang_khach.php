<?php
session_start();
// Chắc chắn rằng file connect.php chứa kết nối $conn
include("connect.php"); 

// Kiểm tra đăng nhập
if (!isset($_SESSION['idkhachhang']) || $_SESSION['idkhachhang'] <= 0) {
    header("Location: dangnhapkhach.html");
    exit();
}

// FIX: Ép kiểu ID khách hàng sang số nguyên (int)
$idkhachhang = (int)$_SESSION['idkhachhang']; 
$conn->set_charset("utf8");

// Khởi tạo biến $result
$result = false;
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

// SỬ DỤNG PREPARED STATEMENTS: Giải quyết triệt để lỗi kiểu dữ liệu
$sql = "SELECT madonhang, ngaydathang, soluongdat, tinhtrangdonhang 
        FROM donhang 
        WHERE idkhachhang = ?
        ORDER BY ngaydathang DESC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    // 'i' nghĩa là idkhachhang sẽ được truyền vào dưới dạng số nguyên (integer)
    $stmt->bind_param("i", $idkhachhang); 
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $msg = "⚠ Lỗi chuẩn bị truy vấn: " . $conn->error;
}


// Hàm gán màu trạng thái
function colorStatus($status) {
    return match($status) {
        'Chờ duyệt' => 'bg-yellow-100 text-yellow-800',
        'Đang giao' => 'bg-blue-100 text-blue-800',
        'Hoàn tất' => 'bg-green-100 text-green-800',
        'Đã hủy' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng của tôi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6 text-indigo-700">🛒 Đơn hàng của tôi</h1>

    <?php if ($msg): ?>
        <div class="p-3 mb-4 rounded-lg 
            <?php echo strpos($msg, 'thành công') !== false ? 'bg-green-100 text-green-700 border border-green-400' : 'bg-red-100 text-red-700 border border-red-400'; ?>">
            <?php echo htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mã ĐH</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày đặt</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Số lượng SP</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                **<?php echo htmlspecialchars($row['madonhang']); ?>**
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('d/m/Y H:i', strtotime($row['ngaydathang'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($row['soluongdat']); ?>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap text-sm font-medium">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                    <?php echo colorStatus($row['tinhtrangdonhang']); ?>">
                                    <?php echo htmlspecialchars($row['tinhtrangdonhang']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap text-sm">
                                <?php if ($row['tinhtrangdonhang'] == 'Chờ duyệt'): ?>
                                    <a href="xuly_huydon.php?madonhang=<?php echo urlencode($row['madonhang']); ?>" 
                                       onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng #<?php echo $row['madonhang']; ?>? Hành động này không thể hoàn tác.');" 
                                       class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs font-bold">
                                        <i class="fa fa-times-circle"></i> Hủy đơn
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-500 text-xs">Không thể hủy</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-6 text-gray-500">Không tìm thấy đơn hàng nào cho tài khoản này.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><a href="trangchu.php" class="text-indigo-600 hover:underline"><i class="fa fa-home"></i> Quay lại trang chủ</a></div>
</div>

</body>
</html>