<?php
require_once 'connect.php';

// Tìm kiếm khách hàng
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$sql = "SELECT * FROM khachhang 
        WHERE hoten LIKE '%$keyword%' 
           OR Email LIKE '%$keyword%' 
           OR dienthoai LIKE '%$keyword%' 
        ORDER BY idkhachhang DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý khách hàng</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">👥 Quản lý khách hàng</h1>

  <!-- Form tìm kiếm -->
  <form method="get" class="mb-4 flex gap-2">
    <input type="text" name="keyword" placeholder="Nhập tên, email hoặc SĐT..." 
           value="<?= htmlspecialchars($keyword) ?>" 
           class="border p-2 rounded w-1/3">
    <button class="bg-blue-500 text-white px-4 py-2 rounded">🔍 Tìm kiếm</button>
  </form>

  <!-- Bảng danh sách khách hàng -->
  <table class="min-w-full bg-white border shadow">
    <thead>
      <tr class="bg-gray-200 text-center">
        <th class="p-2 border">Mã KH</th>
        <th class="p-2 border">Họ tên</th>
        <th class="p-2 border">Email</th>
        <th class="p-2 border">Điện thoại</th>
        <th class="p-2 border">Vai trò</th>
        <th class="p-2 border">Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr class="hover:bg-gray-50 text-center">
        <td class="p-2 border"><?= $row['idkhachhang'] ?></td>
        <td class="p-2 border"><?= htmlspecialchars($row['hoten']) ?></td>
        <td class="p-2 border"><?= htmlspecialchars($row['Email']) ?></td>
        <td class="p-2 border"><?= htmlspecialchars($row['dienthoai']) ?></td>
        <td class="p-2 border"><?= $row['vaitro'] == 'admin' ? '👑 Admin' : '🧍 User' ?></td>
        <td class="p-2 border">
          <a href="chitiet_khachhang.php?id=<?= $row['idkhachhang'] ?>" class="text-blue-600">🧾 Chi tiết</a> |
          <a href="sua_khachhang.php?id=<?= $row['idkhachhang'] ?>" class="text-green-600">✏️ Sửa</a> |
          <a href="xoa_khachhang.php?id=<?= $row['idkhachhang'] ?>" class="text-red-600" onclick="return confirm('Bạn có chắc muốn xóa khách hàng này không?')">🗑️ Xóa</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<a href="admin.php" class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded">⬅ Quay lại</a>
</body>
</html>
