<?php
include("connect.php"); 
$masp = isset($_GET['masanpham']) ? $_GET['masanpham'] : '';

if (empty($masp)) {
    die("<p style='text-align:center; color:blue; margin-top:30px;'>Lỗi: Không tìm thấy mã sản phẩm để xem chi tiết.</p>");
}
$sql =
    "SELECT 
        s.masanpham, s.tensanpham, s.giaban, s.mota, s.hinhanh, s.ngaydangban,
        l.tenloai,
        k.kichthuoc,
        m.tenmau
    FROM sanpham s
    JOIN loaihang l ON s.maloai = l.maloai
    JOIN kichthuocbo k ON s.makichthuoc = k.makichthuoc
    JOIN mausac m ON s.mamau = m.mamau
    WHERE s.masanpham = '$masp'";

$result = $conn->query($sql);

if ($result === false) {
    die("Lỗi truy vấn SQL: " . $conn->error);
}
$product = $result->fetch_assoc();
if ($product === null) {
    die("<p style='text-align:center; color:red; margin-top:30px;'>Không tìm thấy sản phẩm có mã: " . htmlspecialchars($masp) . "</p>");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm (Admin)</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .product-detail { max-width: 600px; margin: 30px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .product-detail p { text-align: left; padding: 5px 0; border-bottom: 1px dotted #eee; }
        .product-detail strong { display: inline-block; width: 120px; color: #555; }
        .header a { text-decoration: none; color: #007bff; font-weight: bold; margin-right: 15px; }
        .header { padding: 10px 20px; background-color: #f8f9fa; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>

<div class="header">
    <a href="javascript:history.back()"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
</div>

<div class="product-detail">
    <h2>CHI TIẾT SẢN PHẨM: <?php echo htmlspecialchars($product['tensanpham']); ?></h2>
    
    <img src="images/<?php echo htmlspecialchars($product['hinhanh']); ?>" 
         alt="<?php echo htmlspecialchars($product['tensanpham']); ?>" 
         style="width:300px; height:auto; border-radius:10px; margin: 15px 0;">

    <p><strong>Mã sản phẩm:</strong> <?php echo htmlspecialchars($product['masanpham']); ?></p>
    <p><strong>Loại hoa:</strong> <?php echo htmlspecialchars($product['tenloai']); ?></p>
    <p><strong>Kích thước:</strong> <?php echo htmlspecialchars($product['kichthuoc']); ?></p>
    <p><strong>Màu sắc:</strong> <?php echo htmlspecialchars($product['tenmau']); ?></p>
    <p><strong>Giá bán:</strong> 
        <span style="color:red; font-size:20px; font-weight: bold;">
            <?php echo number_format($product['giaban'], 0, ',', '.'); ?>đ
        </span>
    </p>
    <p><strong>Ngày đăng bán:</strong> <?php echo htmlspecialchars($product['ngaydangban']); ?></p>
    <p style="border-bottom: none;"><strong>Mô tả:</strong> <br><?php echo nl2br(htmlspecialchars($product['mota'])); ?></p>
    
</div>

</body>
</html>