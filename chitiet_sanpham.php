<?php
session_start();
include("connect.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT s.*, l.tenloai 
        FROM sanpham s
        JOIN loaihang l ON s.maloai = l.maloai
        WHERE s.masanpham = $id";
$result = $conn->query($sql);
$sp = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết sản phẩm</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    padding: 20px;
}
.container {
    max-width: 800px;
    margin: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    padding: 20px;
    display: flex;
    gap: 20px;
}
img {
    width: 350px;
    height: 350px;
    object-fit: cover;
    border-radius: 8px;
}
.info {
    flex: 1;
}
h2 {
    color: #333;
    margin-bottom: 10px;
}
.price {
    color: #d32f2f;
    font-weight: bold;
    font-size: 20px;
}
.desc {
    color: #555;
    margin: 15px 0;
}
.btn-add {
    display: inline-block;
    background: #28a745;
    color: white;
    padding: 10px 16px;
    border-radius: 5px;
    text-decoration: none;
}
.btn-add:hover {
    background: #218838;
}
.back {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #007BFF;
}
</style>
</head>
<body>

<?php if ($sp): ?>
<div class="container">
    <img src="http://localhost/webbanhoatuoitructuyen/<?= htmlspecialchars($sp['hinhanh']) ?>" alt="<?= htmlspecialchars($sp['tensanpham']) ?>">
    <div class="info">
        <h2><?= htmlspecialchars($sp['tensanpham']) ?></h2>
        <p><b>Loại hoa:</b> <?= htmlspecialchars($sp['tenloai']) ?></p>
        <p><b>Ngày đăng bán:</b> <?= htmlspecialchars($sp['ngaydangban']) ?></p>
        <p class="price">Giá: <?= number_format($sp['giaban'], 0, ',', '.') ?> đ</p>
        
<p class="desc"><?= nl2br(htmlspecialchars($sp['mota'])) ?></p>

<?php 
// Kiểm tra nếu biến SESSION['makhachhang'] đã tồn tại và có giá trị (tức là đã đăng nhập)
if (isset($_SESSION['idkhachhang']) && $_SESSION['idkhachhang'] > 0) : 
?>
    <a href="giohang.php?action=add&id=<?= $sp['masanpham'] ?>" class="btn-add">🛒 Thêm vào giỏ hàng</a>
<?php else : ?>
    <p style="color: red; font-weight: bold; margin-top: 15px;">
        Vui lòng <a href="dangnhapkhach.html" style="color: #007BFF; text-decoration: underline;">Đăng nhập</a> để thêm sản phẩm vào giỏ hàng.
    </p>
<?php endif; ?>

<br>
<a href="javascript:history.back()" class="back">⬅ Quay lại</a>
</div>
<?php else: ?>
    <p>Không tìm thấy sản phẩm.</p>
<?php endif; ?>

</body>
</html>
