<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hoten = trim($_POST['hoten']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $dienthoai = trim($_POST['dienthoai']);
    $diachi = trim($_POST['diachi']);
    $ngaysinh = trim($_POST['ngaysinh']);

    // Kiểm tra tài khoản trùng
    $check = $conn->query("SELECT * FROM khachhang WHERE Email='$email' OR tendangnhap='$username'");
    if ($check && $check->num_rows > 0) {
        echo "<script>alert('Tên đăng nhập hoặc Email đã tồn tại!'); window.location='dangkykhach.html';</script>";
    } else {
        // Thêm tài khoản mới
        $sql = "INSERT INTO khachhang (tendangnhap, matkhau, hoten, Ngaysinh, Diachi, Email, dienthoai, vaitro)
                VALUES ('$username', '$password', '$hoten', '$ngaysinh', '$diachi', '$email', '$dienthoai', 'user')";
        if ($conn->query($sql)) {
            echo "<script>alert('Đăng ký thành công! Mời bạn đăng nhập.'); window.location='dangnhapkhach.html';</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra khi đăng ký!'); window.location='dangkykhach.html';</script>";
        }
    }
} else {
    header("Location: dangkykhach.php");
    exit();
}
?>
