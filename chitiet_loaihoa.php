<?php
session_start();
include("connect.php");

// Lấy mã loại hoa từ URL (?maloai=1)
$maloai = isset($_GET['maloai']) ? $_GET['maloai'] : '';

$sql = "SELECT s.*, l.tenloai 
        FROM sanpham s
        JOIN loaihang l ON s.maloai = l.maloai
        WHERE s.maloai = '$maloai'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 20px;
        }

        .header {
            margin-bottom: 20px;
        }

        .header a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
            margin-right: 10px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .product-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .product-item {
            width: 260px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            margin: 15px;
            padding: 15px;
            text-align: center;
            transition: transform 0.2s;
        }

        .product-item:hover {
            transform: scale(1.02);
        }

        .product-item img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .product-item h3 a {
            text-decoration: none;
            color: #333;
        }

        .product-item h3 a:hover {
            color: #007BFF;
        }

        .product-item p {
            margin: 5px 0;
            color: #555;
        }

        .price {
            color: #d32f2f;
            font-weight: bold;
            font-size: 16px;
        }

        .desc {
            font-size: 14px;
            color: #777;
        }

        .btn-add {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
            transition: background 0.2s;
        }

        .btn-add:hover {
            background: #218838;
        }
    </style>
</head>
<body>
<div class="header">
    <a href="trangchu.php">Trang chủ</a> |
</div>

<h2>Danh sách sản phẩm</h2>

<div class="product-list">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="product-item">';
        echo '<a href="chitiet_sanpham.php?id=' . $row['masanpham'] . '">';
        echo '<img src="http://localhost/webbanhoatuoitructuyen/' . $row['hinhanh'] . '" alt="' . htmlspecialchars($row['tensanpham']) . '">';
        echo '</a>';
        echo '<h3><a href="chitiet_sanpham.php?id=' . $row['masanpham'] . '">' . htmlspecialchars($row['tensanpham']) . '</a></h3>';
        echo '<p class="price">Giá: ' . number_format($row['giaban'], 0, ',', '.') . 'đ</p>';
        echo '<p>Loại: ' . htmlspecialchars($row['tenloai']) . '</p>';
        echo '<p>Ngày đăng bán: ' . htmlspecialchars($row['ngaydangban']) . '</p>';
        echo '<p class="desc">' . nl2br(htmlspecialchars($row['mota'])) . '</p>';
        echo '</div>';
    }
} else {
    echo '<p>Không có sản phẩm nào trong loại này.</p>';
}
?>
</div>
</body>
</html>
