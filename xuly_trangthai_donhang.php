<?php
session_start();
require_once 'connect.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['vaitro']) || $_SESSION['vaitro'] != 'admin') {
    header("Location: dangnhapadmin.html");
    exit();
}

// Xử lý cập nhật trạng thái nếu form submit
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['madonhang']) && isset($_POST['trangthai'])) {
    $madonhang = (int)$_POST['madonhang'];
    $trangthai = trim($_POST['trangthai']);

    $dsTrangThai = ['Chờ duyệt', 'Đang giao', 'Hoàn tất', 'Đã hủy'];
    if (in_array($trangthai, $dsTrangThai)) {
        
        // Cập nhật trạng thái
        $stmt = $conn->prepare("UPDATE donhang SET tinhtrangdonhang = ? WHERE madonhang = ?");
        $stmt->bind_param("si", $trangthai, $madonhang);
        
        if ($stmt->execute()) {
            $msg = "✅ Cập nhật trạng thái thành công cho đơn hàng #$madonhang: $trangthai";
        } else {
            $msg = "⚠ Lỗi khi cập nhật trạng thái! MySQL Error: " . $conn->error;
        }
        $stmt->close();
    } else {
        $msg = "⚠ Trạng thái không hợp lệ!";
    }
    
    // FIX LỖI: CHUYỂN HƯỚNG VỀ TRANG donhang.php SAU KHI XỬ LÝ POST THÀNH CÔNG
    // Đính kèm thông báo lỗi/thành công vào URL
    header("Location: donhang.php?msg=" . urlencode($msg)); 
    exit(); // Dừng việc thực thi code
}

// Hàm gán màu theo trạng thái (chỉ cần nếu file này chứa HTML hiển thị)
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