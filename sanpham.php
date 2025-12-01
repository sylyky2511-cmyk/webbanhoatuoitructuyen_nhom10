<?php
include("connect.php");

// Lấy mã sản phẩm từ URL
$masp = isset($_GET['masp']) ? $_GET['masp'] : '';

$sql = "SELECT s.*, l.tenloai 
        FROM sanpham s
        JOIN loaihang l ON s.maloai = l.maloai
        WHERE s.masanpham = '$masp'";

$result = $conn->query($sql);
$product = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Thanh menu -->
<div class="header">
    <a href="trangchu.php"><i class="fa-solid fa-house"></i> Trang chủ</a> |
    <a href="giohang.php"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng</a>
</div>

<!-- Hiển thị thông tin sản phẩm -->
<?php if ($product): ?>
    <div class="product-detail" style="text-align:center; margin-top:30px;">
        <h2><?php echo htmlspecialchars($product['tensanpham']); ?></h2>
        <img src="images/<?php echo htmlspecialchars($product['hinhanh']); ?>" 
             alt="<?php echo htmlspecialchars($product['tensanpham']); ?>" 
             style="width:300px; height:auto; border-radius:10px;">

        <p><strong>Loại hoa:</strong> <?php echo htmlspecialchars($product['tenloai']); ?></p>
        <p><strong>Mô tả:</strong> <?php echo nl2br(htmlspecialchars($product['mota'])); ?></p>
        <p><strong>Giá bán:</strong> 
            <span style="color:red; font-size:20px;">
                <?php echo number_format($product['giaban'], 0, ',', '.'); ?>đ
            </span>
        </p>
        <button style="padding:10px 20px; background:#ff6699; color:white; border:none; border-radius:5px; cursor:pointer;">
            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
        </button>
    </div>
<?php else: ?>
    <p style="text-align:center; color:red; margin-top:30px;">Không tìm thấy sản phẩm này.</p>
<?php endif; ?>

</body>
</html>
