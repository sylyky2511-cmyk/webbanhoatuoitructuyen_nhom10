<?php
session_start();
require_once 'connect.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['idkhachhang'])) {
    header("Location: dangnhapkhach.html");
    exit();
}

$id = $_SESSION['idkhachhang'];

// Lấy thông tin hiện tại của khách hàng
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

// Xử lý khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoten = $_POST['hoten'];
    $email = $_POST['email'];
    $dienthoai = $_POST['dienthoai'];
    $diachi = $_POST['diachi'];
    $ngaysinh = $_POST['ngaysinh'];

    $sql_update = "UPDATE khachhang SET hoten=?, Email=?, dienthoai=?, Diachi=?, Ngaysinh=? WHERE idkhachhang=?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sssssi", $hoten, $email, $dienthoai, $diachi, $ngaysinh, $id);

    if ($stmt_update->execute()) {
        echo "<script>alert('Cập nhật thông tin thành công!'); window.location='thongtin_khachhang.php';</script>";
        exit();
    } else {
        echo "<script>alert('Có lỗi xảy ra! Vui lòng thử lại.');</script>";
    }

    $stmt_update->close();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa thông tin cá nhân</title>
<style>
body { font-family: Arial,sans-serif; background:#f7f7f7; padding:20px; }
.profile { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2{text-align:center; margin-bottom:20px;}
form { display:flex; flex-direction: column; gap:15px;}
label { font-weight:bold; }
input[type=text], input[type=email], input[type=date] { padding:10px; width:100%; border:1px solid #ccc; border-radius:5px; }
button { padding:10px 20px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#45a049; }
a { text-decoration:none; color:#333; }
</style>
</head>
<body>
<div class="profile">
<h2>Sửa thông tin cá nhân</h2>
<form method="post">
    <label>Họ tên:</label>
    <input type="text" name="hoten" value="<?= htmlspecialchars($user['hoten']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['Email']) ?>" required>

    <label>Điện thoại:</label>
    <input type="text" name="dienthoai" value="<?= htmlspecialchars($user['dienthoai']) ?>">

    <label>Địa chỉ:</label>
    <input type="text" name="diachi" value="<?= htmlspecialchars($user['Diachi']) ?>">

    <label>Ngày sinh:</label>
    <input type="date" name="ngaysinh" value="<?= htmlspecialchars($user['Ngaysinh']) ?>">

    <button type="submit">Cập nhật</button>
</form>
<div style="text-align:center; margin-top:15px;">
    <a href="thongtin_khachhang.php">⬅ Quay lại thông tin cá nhân</a>
</div>
</div>
</body>
</html>
