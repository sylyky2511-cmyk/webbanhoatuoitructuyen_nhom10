<?php
// Thiết lập kết nối CSDL (dựa trên thông tin từ file SQL và PHP mẫu)
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");

// Khởi tạo biến cho dữ liệu loại hoa
$loai_hoa = null;
$maloai_can_sua = null;
$error_message = "";

// 1. Lấy Mã loại (maloai) từ URL
if (isset($_GET['maloai']) && is_numeric($_GET['maloai'])) {
    $maloai_can_sua = $_GET['maloai'];

    // 2. Truy vấn CSDL để lấy dữ liệu hiện tại
    $sql_select = "SELECT maloai, tenloai FROM loaihang WHERE maloai = ?";
    
    $stmt = $conn->prepare($sql_select);
    $stmt->bind_param("i", $maloai_can_sua); // 'i' cho integer
    $stmt->execute();
    
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Lấy dữ liệu của loại hoa cần sửa
        $loai_hoa = $result->fetch_assoc();
    } else {
        $error_message = "Không tìm thấy loại hoa với mã " . $maloai_can_sua;
    }
    $stmt->close();
} else {
    $error_message = "Mã loại không hợp lệ hoặc không được cung cấp.";
}

// Kiểm tra nếu có thông báo lỗi từ xuly_sua_loaihoa.php (nếu có lỗi UPDATE)
if (isset($_GET['error'])) {
    $error_message = htmlspecialchars($_GET['error']);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Loại Hoa</title>
</head>
<body>
    <h2>Sửa Loại Hoa</h2>

    <?php if (!empty($error_message)): ?>
        <p style="color: red; font-weight: bold;"><?php echo $error_message; ?></p>
    <?php endif; ?>

    <?php if ($loai_hoa): ?>
        <form action="xuly_sua_loaihoa.php" method="POST">
            
            <p>
                <label for="maloai">Mã loại:</label>
                <input type="hidden" name="maloai" value="<?php echo htmlspecialchars($loai_hoa['maloai']); ?>">
                <span><?php echo htmlspecialchars($loai_hoa['maloai']); ?></span>
            </p>

            <p>
                <label for="tenloai">Tên loại hoa mới:</label>
                <input type="text" id="tenloai" name="tenloai" 
                       value="<?php echo htmlspecialchars($loai_hoa['tenloai']); ?>" required>
            </p>
            
            <button type="submit">Cập nhật Loại Hoa</button>
            <a href="danhsach_loaihoa.php">Quay lại danh sách</a>

        </form>
    <?php endif; ?>

</body>
</html>