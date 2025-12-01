<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Kiểm tra tài khoản admin
    $sql = "SELECT * FROM khachhang 
            WHERE (Email='$username' OR tendangnhap='$username') 
            AND matkhau='$password' 
            AND vaitro='admin'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // Lưu session đăng nhập
        $_SESSION['username'] = $admin['tendangnhap'];
        $_SESSION['vaitro'] = $admin['vaitro'];
        $_SESSION['idkhachhang'] = $admin['idkhachhang'];

        // Chuyển hướng đến trang admin
        header("Location: admin.php");
        exit();
    } else {
        echo "<script>alert('Sai thông tin đăng nhập quản trị!'); window.location.href='dangnhapadmin.html';</script>";
    }
} else {
    header("Location: dangnhapadmin.html");
    exit();
}
?>
