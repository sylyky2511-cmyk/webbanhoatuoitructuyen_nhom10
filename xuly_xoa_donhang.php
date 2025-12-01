<?php
session_start();
require_once 'connect.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['vaitro']) || $_SESSION['vaitro'] != 'admin') {
    header("Location: dangnhapadmin.html");
    exit();
}

if (isset($_GET['madonhang'])) {
    $madonhang = (int)$_GET['madonhang'];

    // 1. Xóa chi tiết đơn hàng
    $stmt1 = $conn->prepare("DELETE FROM chitietdonhang WHERE madonhang = ?");
    $stmt1->bind_param("i", $madonhang);
    $stmt1->execute();
    $stmt1->close();

    // 3. Xóa đơn hàng
    $stmt3 = $conn->prepare("DELETE FROM donhang WHERE madonhang = ?");
    $stmt3->bind_param("i", $madonhang);
    if ($stmt3->execute()) {
        $stmt3->close();
        header("Location: donhang.php?msg=" . urlencode("Đã xóa đơn hàng #$madonhang"));
        exit();
    } else {
        echo "Lỗi khi xóa đơn hàng!";
    }
} else {
    header("Location: donhang.php");
    exit();
}
?>
