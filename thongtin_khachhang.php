<?php
session_start();
require_once 'connect.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['idkhachhang'])) {
    header("Location: dangnhapkhach.html");
    exit();
}

// Lấy ID khách hàng từ session
$id = $_SESSION['idkhachhang'];

// Lấy thông tin khách hàng từ database
$sql = "SELECT * FROM khachhang WHERE idkhachhang = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Không tìm thấy thông tin khách hàng!";
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thông tin cá nhân</title>
<style>
body { font-family: Arial,sans-serif; background:#f7f7f7; padding:20px; }
.profile { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2{text-align:center; margin-bottom:20px;}
table { width:100%; border-collapse: collapse;}
td { padding:10px; vertical-align:top;}
td.label{ font-weight:bold; width:150px;}
.buttons { margin-top:20px; text-align:center; }
.buttons a { text-decoration:none; background:#4CAF50; color:#fff; padding:10px 20px; margin:0 5px; border-radius:5px; }
.buttons a:hover { background:#45a049; }
</style>
</head>
<body>
<div class="profile">
<h2>Thông tin cá nhân</h2>
<table>
<tr><td class="label">Họ tên:</td><td><?= htmlspecialchars($user['hoten']) ?></td></tr>
<tr><td class="label">Tên đăng nhập:</td><td><?= htmlspecialchars($user['tendangnhap']) ?></td></tr>
<tr><td class="label">Email:</td><td><?= htmlspecialchars($user['Email']) ?></td></tr>
<tr><td class="label">Điện thoại:</td><td><?= htmlspecialchars($user['dienthoai']) ?></td></tr>
<tr><td class="label">Địa chỉ:</td><td><?= htmlspecialchars($user['Diachi']) ?></td></tr>
<tr><td class="label">Ngày sinh:</td><td><?= htmlspecialchars($user['Ngaysinh']) ?></td></tr>
<tr><td class="label">Vai trò:</td><td><?= htmlspecialchars($user['vaitro']) ?></td></tr>
</table>

<div class="buttons">
<a href="sua_thongtin.php">Sửa thông tin</a>
<a href="doi_matkhau.php">Đổi mật khẩu</a>
<a href="trangchu.php">Quay về trang chủ</a>
</div>
</div>
</body>
</html>
