<?php
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");

$sql = "SELECT maloai, tenloai FROM loaihang";
$result = $conn->query($sql);

$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : "";
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : "";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DANH SÁCH LOẠI HOA</title>

    <style>
    /* Định dạng cho tiêu đề */
    .table-title1 {
        text-align: center;
        margin-top: 50px;
        color: #333;
        font-weight: bold;
    }
    
    /* Định dạng cho thông báo */
    .success-message { color: green; font-weight: bold; border: 1px solid green; padding: 10px; width: 80%; margin: 15px auto; }
    .error-message { color: red; font-weight: bold; border: 1px solid red; padding: 10px; width: 80%; margin: 15px auto; }

    /* Định dạng riêng cho bảng danh sách hoa */
    .flower_list {
        width: 70%;
        margin: 20px auto;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    .flower_list th {
        background-color: #0718b0ff; /*màu xanh dương*/
        color: white;
        padding: 12px 15px;
        text-align: center; 
        border: 1px solid #ddd;
        font-size: 17px;
    }

    .flower_list td {
        padding: 10px 15px;
        border: 1px solid #000000ff;
        color: #333;
        text-align: center; 
    }

    /* Riêng cột Tên loại hoa (Cột thứ 2) căn lề trái */
    .flower_list td:nth-child(2) {
        text-align: left;
    }

    /* Hover */
    .flower_list tbody tr:hover {
        background-color: #d5d6ceff; 
        cursor: pointer;
    }

    /* Định dạng cột Thao tác */
    .flower_list td:last-child a {
        text-decoration: none;
        font-weight: bold;
        margin: 0 5px;
        font-size: 14px;
        color: #dc3535;
    }

    .flower_list td a:hover {
        text-decoration: underline;
    }

    /* Định dạng nút thêm */
    .them_loaihoa {
        width: 70%; 
        margin: 15px auto 10px auto; 
        text-align: left; 
        padding-left: 0; 
    }

    .button_them { 
        color: #0718b0;
        text-decoration: underline;
        font-weight: bold;
        font-size: 16px;
        transition: color 0.3s;
    }

    .button_them:hover {
        color: #000;
    }

    /* Nút quay lại */
    .quay_lai {
        text-align: center;
        margin-top: 25px;
    }

    .quay_lai a {
        text-decoration: none;
        color: #0718b0;
        font-weight: bold;
        font-size: 16px;
    }

    .quay_lai a:hover {
        text-decoration: underline;
    }

    </style>
</head>
<body>
    <?php if (!empty($message)): ?>
        <p class="success-message">Thông báo: <?php echo $message; ?></p>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
        <p class="error-message">Lỗi: <?php echo $error; ?></p>
    <?php endif; ?>

    <h3 class="table-title1">🌸 DANH SÁCH LOẠI HOA 🌸</h3>
    
    <table class="flower_list">
        <thead>
            <tr>
                <th>Mã loại</th>
                <th>Tên loại hoa</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) { 
        ?>
            <tr>
                <td><?php echo $row["maloai"]; ?></td>
               <td>
 
     <?php echo $row["tenloai"]; ?>
  </a>
</td>
                
                <td>
                    <a href="sua_loaihoa.php?maloai=<?php echo $row["maloai"]; ?>">Sửa</a> 
                    <a href="xuly_xoa_loaihoa.php?maloai=<?php echo $row["maloai"]; ?>" 
                       onclick="return confirm('Bạn có chắc chắn muốn xóa loại hoa [<?php echo $row["tenloai"]; ?>] không?');">Xóa</a>
                </td> 
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='4' style='text-align:center; color:gray;'>Chưa có dữ liệu loại hoa</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <div class="them_loaihoa">
        <a href="them_loaihoa.php" class="button_them">+ Thêm Loại Hoa Mới</a>
    </div>

    <div class="quay_lai">
        <a href="admin.php">⬅️ Quay lại trang quản trị</a>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
