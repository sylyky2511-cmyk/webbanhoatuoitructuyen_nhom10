<?php
require_once 'connect.php';
$id = $_GET['id'];

// Kiểm tra xem khách hàng có đơn hàng không
$check = $conn->query("SELECT * FROM donhang WHERE makhachhang = $id");

if ($check->num_rows > 0) {
  echo "<script>alert('Không thể xóa vì khách hàng này có đơn hàng!'); window.location='admin_khach.php';</script>";
} else {
  $delete = "DELETE FROM khachhang WHERE idkhachhang = $id";
  if ($conn->query($delete)) {
    echo "<script>alert('Đã xóa khách hàng thành công!'); window.location='admin_khach.php';</script>";
  } else {
    echo "<script>alert('Lỗi khi xóa khách hàng!'); window.location='admin_khach.php';</script>";
  }
}
?>
