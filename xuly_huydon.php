<?php
session_start();
include("connect.php");

// Kiểm tra đăng nhập
if (!isset($_SESSION['idkhachhang']) || $_SESSION['idkhachhang'] <= 0) {
    header("Location: dangnhapkhach.html");
    exit();
}

$idkhachhang = (int)$_SESSION['idkhachhang'];
$msg = '';

if (isset($_GET['madonhang'])) {
    $madonhang = (int)$_GET['madonhang'];

    // 1. Kiểm tra đơn hàng: phải thuộc về khách hàng này VÀ đang ở trạng thái 'Chờ duyệt'
    $sql_check = "SELECT tinhtrangdonhang FROM donhang WHERE madonhang = ? AND idkhachhang = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $madonhang, $idkhachhang);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows > 0) {
        $row = $result_check->fetch_assoc();
        
        if ($row['tinhtrangdonhang'] == 'Chờ duyệt') {
            // 2. Tiến hành hủy đơn (Cập nhật trạng thái)
            $sql_update = "UPDATE donhang SET tinhtrangdonhang = 'Đã hủy' WHERE madonhang = ? AND idkhachhang = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ii", $madonhang, $idkhachhang);
            
            if ($stmt_update->execute()) {
                $msg = "✅ Hủy đơn hàng #$madonhang thành công.";
            } else {
                $msg = "⚠ Lỗi: Không thể cập nhật trạng thái hủy đơn. Vui lòng thử lại.";
            }
            $stmt_update->close();
            
        } else {
            $msg = "⚠ Đơn hàng #$madonhang đang ở trạng thái '{$row['tinhtrangdonhang']}', không thể hủy.";
        }
        
    } else {
        $msg = "⚠ Đơn hàng không tồn tại hoặc không thuộc về bạn.";
    }
    $stmt_check->close();
} else {
    $msg = "⚠ Thiếu thông tin mã đơn hàng.";
}

// Chuyển hướng về trang hiển thị đơn hàng
header("Location: donhang_khach.php?msg=" . urlencode($msg));
exit();
?>