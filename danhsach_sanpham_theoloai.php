<?php
require_once 'connect.php';

$maloai = isset($_GET['maloai']) ? (int)$_GET['maloai'] : 0;

// Lấy thông tin loại hoa
$sql_loai = "SELECT tenloai FROM loaihang WHERE maloai = $maloai";
$loai_result = $conn->query($sql_loai);
$loai = $loai_result ? $loai_result->fetch_assoc() : ['tenloai' => 'Không xác định']; // Thêm kiểm tra lỗi cho loai

// Lấy sản phẩm theo loại (sử dụng JOIN bắt buộc để dễ debug)
$sql_sp = "SELECT 
            sp.masanpham, sp.tensanpham, sp.giaban, sp.hinhanh, sp.mota, 
            ms.tenmau, 
            kt.kichthuoc
          FROM sanpham sp
          JOIN loaihang lh ON sp.maloai = lh.maloai  /* Bắt buộc phải join để lấy sản phẩm có loại hoa hợp lệ */
          LEFT JOIN mausac ms ON sp.mamau = ms.mamau
          LEFT JOIN kichthuocbo kt ON sp.makichthuoc = kt.makichthuoc
          WHERE sp.maloai = $maloai";
           
$result = $conn->query($sql_sp);

if ($result === false) {
    die("<div style='max-width: 800px; margin: 50px auto; padding: 20px; background: #fdd; border: 1px solid #f00; border-radius: 5px; color: #a00;'>
        <h3 style='color:red;'>🚨 LỖI TRUY VẤN CƠ SỞ DỮ LIỆU</h3>
        <p>Vui lòng kiểm tra lại tên bảng, tên cột trong CSDL của bạn!</p>
        <p><b>Chi tiết lỗi MySQL:</b> " . $conn->error . "</p>
        <p><b>Câu lệnh SQL:</b> <code>" . htmlspecialchars($sql_sp) . "</code></p>
    </div>");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sản phẩm theo loại hoa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

  <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-blue-700 mb-4">
      🌷 Danh sách sản phẩm thuộc loại: 
      <span class="text-pink-600"><?= htmlspecialchars($loai['tenloai']) ?></span>
    </h2>

    <?php 
    // SỬA LỖI: Kiểm tra $result có tồn tại TRƯỚC khi đọc num_rows
    if ($result && $result->num_rows > 0): 
    ?>
      <table class="w-full border border-gray-300 text-center">
        <thead class="bg-blue-200">
          <tr>
            <th class="p-2 border">Mã SP</th>
            <th class="p-2 border">Tên sản phẩm</th>
            <th class="p-2 border">Mô tả</th>
            <th class="p-2 border">Giá bán</th>
            <th class="p-2 border">Màu</th>
            <th class="p-2 border">Kích thước</th>
            <th class="p-2 border">Hình ảnh</th>
            <th class="p-2 border">Hành động</th> 
          </tr>
        </thead>
        <tbody>
          <?php while($sp = $result->fetch_assoc()): ?>
          <tr class="hover:bg-gray-50">
            <td class="p-2 border"><?= $sp['masanpham'] ?></td>
            <td class="p-2 border text-left font-medium text-blue-700"><?= htmlspecialchars($sp['tensanpham']) ?></td>
            <td class="p-2 border text-left text-sm text-gray-700"><?= nl2br(htmlspecialchars($sp['mota'])) ?></td>
            <td class="p-2 border text-right"><?= number_format($sp['giaban']) ?> đ</td>
            <td class="p-2 border"><?= htmlspecialchars($sp['tenmau']) ?></td>
            <td class="p-2 border"><?= htmlspecialchars($sp['kichthuoc']) ?></td>
            <td class="p-2 border">
              <?php if ($sp['hinhanh']): ?>
                <img src="<?= htmlspecialchars($sp['hinhanh']) ?>" class="w-16 h-16 object-cover mx-auto rounded">
              <?php else: ?>
                <span class="text-gray-400">Chưa có</span>
              <?php endif; ?>
            </td>
            <td class="p-2 border whitespace-nowrap">
                <a href="admin_suasp.php?masanpham=<?= $sp['masanpham'] ?>" 
                   class="text-yellow-600 hover:text-yellow-800 font-medium mr-2">
                   ✏️ Sửa
                </a>
                <span class="text-gray-300">|</span>
                <a href="admin_xoasp.php?masanpham=<?= $sp['masanpham'] ?>" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm mã <?= $sp['masanpham'] ?> không?');" 
                   class="text-red-600 hover:text-red-800 font-medium ml-2">
                   🗑️ Xóa
                </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-center text-gray-500 mt-6">Không có sản phẩm nào thuộc loại này.</p>
    <?php endif; ?>

    <div class="mt-6 text-center flex justify-center space-x-4">
        <a href="admin_themsp.php?maloai=<?= $maloai ?>" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-medium">
            + Thêm sản phẩm mới
        </a>
      <a href="admin.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
        ⬅ Quay lại trang quản trị
      </a>
    </div>
  </div>

</body>
</html>