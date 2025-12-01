<?php
require_once 'connect.php';
$masanpham = isset($_REQUEST['masanpham']) ? (int)$_REQUEST['masanpham'] : 0;
// Xử lý Cập nhật (nếu form gửi lên)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $masanpham = $_POST['masanpham'];
    $tensanpham = $_POST['tensanpham'];
    $maloai = $_POST['maloai'];
    $giaban = $_POST['giaban'];
    $mota = $_POST['mota'];
    $mamau = $_POST['mamau'];
    $makichthuoc = $_POST['makichthuoc'];
    $hinhanh_cu = $_POST['hinhanh_cu'];
    $hinhanh = $hinhanh_cu; // Mặc định giữ ảnh cũ
    // Xử lý upload ảnh mới (nếu có)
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
    // Câu lệnh UPDATE
    $sql_update = "UPDATE sanpham SET tensanpham=?, maloai=?, giaban=?, mota=?, mamau=?, hinhanh=? WHERE masanpham=?";
                   
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sssssss", $tensanpham, $maloai, $giaban, $mota, $mamau, $hinhanh, $masanpham);

    if ($stmt->execute()) {
        echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location.href='danhsach_sanpham_theoloai.php?maloai=$maloai';</script>";
    } else {
        echo "<script>alert('Lỗi: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
// Lấy dữ liệu sản phẩm hiện tại để hiển thị lên form
$sql_sp = "SELECT * FROM sanpham WHERE masanpham = $masanpham";
$sp = $conn->query($sql_sp)->fetch_assoc();
if (!$sp) {
    die("<p class='text-center text-red-500 mt-10'>Không tìm thấy sản phẩm này!</p>");
}
// Lấy danh sách Loại, Màu, Kích thước để hiển thị trong form
$loai_hang = $conn->query("SELECT * FROM loaihang")->fetch_all(MYSQLI_ASSOC);
$mau_sac = $conn->query("SELECT * FROM mausac")->fetch_all(MYSQLI_ASSOC);
$kich_thuoc = $conn->query("SELECT * FROM kichthuocbo")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sản Phẩm: <?= $sp['tensanpham'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h2 class="text-3xl font-bold text-yellow-700 mb-6 text-center">✏️ Sửa Sản Phẩm</h2>
        
        <form action="admin_suasp.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="masanpham" value="<?= $sp['masanpham'] ?>">
            <input type="hidden" name="hinhanh_cu" value="<?= $sp['hinhanh'] ?>">
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Tên sản phẩm</label>
                <input type="text" name="tensanpham" value="<?= htmlspecialchars($sp['tensanpham']) ?>" required class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Loại hoa</label>
                <select name="maloai" required class="w-full border p-2 rounded">
                    <?php foreach ($loai_hang as $loai): ?>
                        <option value="<?= $loai['maloai'] ?>" <?= $loai['maloai'] == $sp['maloai'] ? 'selected' : '' ?>>
                            <?= $loai['tenloai'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Giá bán (VNĐ)</label>
                <input type="number" name="giaban" value="<?= htmlspecialchars($sp['giaban']) ?>" required min="0" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Mô tả</label>
                <textarea name="mota" rows="4" class="w-full border p-2 rounded"><?= htmlspecialchars($sp['mota']) ?></textarea>
            </div>
            
            <div class="mb-4 flex space-x-4">
                <div class="w-1/2">
                    <label class="block text-gray-700 font-medium mb-2">Màu sắc</label>
                    <select name="mamau" required class="w-full border p-2 rounded">
                        <?php foreach ($mau_sac as $mau): ?>
                            <option value="<?= $mau['mamau'] ?>" <?= $mau['mamau'] == $sp['mamau'] ? 'selected' : '' ?>>
                                <?= $mau['tenmau'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="w-1/2">
                    <label class="block text-gray-700 font-medium mb-2">Kích thước</label>
                    <select name="makichthuoc" required class="w-full border p-2 rounded">
                        <?php foreach ($kich_thuoc as $kt): ?>
                            <option value="<?= $kt['makichthuoc'] ?>" <?= $kt['makichthuoc'] == $sp['makichthuoc'] ? 'selected' : '' ?>>
                                <?= $kt['kichthuoc'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Hình ảnh hiện tại</label>
                <?php if ($sp['hinhanh']): ?>
                    <img src="<?= htmlspecialchars($sp['hinhanh']) ?>" class="w-32 h-32 object-cover rounded mb-2">
                <?php else: ?>
                    <p class="text-gray-500 mb-2">Chưa có ảnh</p>
                <?php endif; ?>
                <label class="block text-gray-700 font-medium mb-2">Chọn ảnh mới (Nếu muốn thay đổi)</label>
                <input type="file" name="hinhanh" accept="image/*" class="w-full border p-2 rounded">
            </div>

            <div class="flex justify-end space-x-4">
                <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-yellow-700">
                    Cập nhật Sản Phẩm
                </button>
                <a href="danhsach_sanpham_theoloai.php?maloai=<?= $sp['maloai'] ?>" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600">
                    Hủy
                </a>
            </div>
        </form>
    </div>
</body>
</html>