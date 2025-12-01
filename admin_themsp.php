<?php
require_once 'connect.php';

// Khởi tạo các biến nếu có form gửi lên
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tensanpham = $_POST['tensanpham'];
    $maloai = $_POST['maloai'];
    $giaban = $_POST['giaban'];
    $mota = $_POST['mota'];
    $mamau = $_POST['mamau'];
    $ngaydangban = date('Y-m-d'); // Lấy ngày hiện tại

    $hinhanh = ''; // Biến lưu tên file ảnh

    // Xử lý upload ảnh
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] == 0) {
        $target_dir = ""; // Thư mục lưu ảnh
        $file_name = basename($_FILES["hinhanh"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["hinhanh"]["tmp_name"], $target_file)) {
            $hinhanh = $target_dir_.$file_name; // Lưu tên file vào CSDL
        } else {
            echo "<script>alert('Lỗi khi upload ảnh.');</script>";
        }
    }

    // Câu lệnh INSERT
    $sql_insert = "INSERT INTO sanpham (tensanpham, maloai, giaban, mota, mamau, hinhanh, ngaydangban)
                   VALUES (?, ?, ?, ?, ?, ?, ?)";
                   
    // Sử dụng Prepared Statement để tránh SQL Injection
    $stmt = $conn->prepare($sql_insert);
   $stmt->bind_param("sssssss", $tensanpham, $maloai, $giaban, $mota, $mamau, $hinhanh, $ngaydangban);
    if ($stmt->execute()) {
        echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='danhsach_sanpham_theoloai.php?maloai=$maloai';</script>";
    } else {
        echo "<script>alert('Lỗi: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

// Lấy danh sách Loại, Màu, Kích thước để hiển thị trong form
$maloai_default = isset($_GET['maloai']) ? (int)$_GET['maloai'] : 0;
$loai_hang = $conn->query("SELECT * FROM loaihang")->fetch_all(MYSQLI_ASSOC);
$mau_sac = $conn->query("SELECT * FROM mausac")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm Mới</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h2 class="text-3xl font-bold text-green-700 mb-6 text-center">➕ Thêm Sản Phẩm Mới</h2>
        
        <form action="admin_themsp.php" method="POST" enctype="multipart/form-data">
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Tên sản phẩm</label>
                <input type="text" name="tensanpham" required class="w-full border p-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Loại hoa</label>
                <select name="maloai" required class="w-full border p-2 rounded">
                    <?php foreach ($loai_hang as $loai): ?>
                        <option value="<?= $loai['maloai'] ?>" <?= $loai['maloai'] == $maloai_default ? 'selected' : '' ?>>
                            <?= $loai['tenloai'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Giá bán (VNĐ)</label>
                <input type="number" name="giaban" required min="0" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Mô tả</label>
                <textarea name="mota" rows="4" class="w-full border p-2 rounded"></textarea>
            </div>
            
            <div class="mb-4 flex space-x-4">
                <div class="w-1/2">
                    <label class="block text-gray-700 font-medium mb-2">Màu sắc</label>
                    <select name="mamau" required class="w-full border p-2 rounded">
                        <?php foreach ($mau_sac as $mau): ?>
                            <option value="<?= $mau['mamau'] ?>"><?= $mau['tenmau'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Hình ảnh</label>
                <input type="file" name="hinhanh" accept="image/*" class="w-full border p-2 rounded">
            </div>
            <div class="flex justify-end space-x-4">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700">
                    Lưu Sản Phẩm
                </button>
                <a href="danhsach_sanpham_theoloai.php?maloai=<?= $maloai_default ?>" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</body>
</html>