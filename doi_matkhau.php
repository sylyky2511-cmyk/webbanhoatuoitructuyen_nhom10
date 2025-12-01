<?php
session_start();
require_once 'connect.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['idkhachhang'])) {
    header("Location: dangnhapkhach.html");
    exit();
}

$id = $_SESSION['idkhachhang'];

// Lấy thông tin khách hàng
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

// Xử lý form đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matkhaucu = $_POST['matkhaucu'];
    $matkhaumoi = $_POST['matkhaumoi'];
    $xacnhan = $_POST['xacnhan'];

    // Kiểm tra mật khẩu cũ
    if ($matkhaucu !== $user['matkhau']) { // Nếu mật khẩu đã hash thì dùng password_verify
        echo "<script>alert('Mật khẩu cũ không đúng!');</script>";
    } elseif ($matkhaumoi !== $xacnhan) {
        echo "<script>alert('Xác nhận mật khẩu mới không khớp!');</script>";
    } else {
        // Cập nhật mật khẩu
        $sql_update = "UPDATE khachhang SET matkhau=? WHERE idkhachhang=?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("si", $matkhaumoi, $id);

        if ($stmt_update->execute()) {
            echo "<script>alert('Đổi mật khẩu thành công!'); window.location='thongtin_khachhang.php';</script>";
            exit();
        } else {
            echo "<script>alert('Có lỗi xảy ra! Vui lòng thử lại.');</script>";
        }

        $stmt_update->close();
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đổi mật khẩu</title>
<style>
body { font-family: Arial,sans-serif; background:#f7f7f7; padding:20px; }
.profile { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2{text-align:center; margin-bottom:20px;}
form { display:flex; flex-direction: column; gap:15px;}
label { font-weight:bold; }
input[type=password] { padding:10px; width:100%; border:1px solid #ccc; border-radius:5px; }
button { padding:10px 20px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#45a049; }
a { text-decoration:none; color:#333; }
</style>
</head>
<body>
<div class="profile">
<h2>Đổi mật khẩu</h2>
<form method="post">
    <label>Mật khẩu cũ:</label>
    <input type="password" name="matkhaucu" required>

    <label>Mật khẩu mới:</label>
    <input type="password" name="matkhaumoi" required>

    <label>Xác nhận mật khẩu mới:</label>
    <input type="password" name="xacnhan" required>

    <button type="submit">Cập nhật</button>
</form>
<div style="text-align:center; margin-top:15px;">
    <a href="thongtin_khachhang.php">⬅ Quay lại thông tin cá nhân</a>
</div>
</div>
</body>
</html>
