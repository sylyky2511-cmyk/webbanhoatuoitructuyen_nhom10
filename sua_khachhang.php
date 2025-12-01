<?php
require_once 'connect.php';

$id = $_GET['id'];

// Lấy dữ liệu khách hàng theo id
$sql = "SELECT * FROM khachhang WHERE idkhachhang = $id";
$result = $conn->query($sql);
$kh = $result->fetch_assoc();

// Khi nhấn nút Lưu
if (isset($_POST['luu'])) {
  $hoten = $_POST['hoten'];
  $email = $_POST['Email'];
  $dienthoai = $_POST['dienthoai'];
  $diachi = $_POST['Diachi'];
  $ngaysinh = $_POST['Ngaysinh'];
  $vaitro = $_POST['vaitro'];

  $update = "UPDATE khachhang 
             SET hoten='$hoten', Email='$email', dienthoai='$dienthoai', 
                 Diachi='$diachi', Ngaysinh='$ngaysinh', vaitro='$vaitro'
             WHERE idkhachhang = $id";

  if ($conn->query($update)) {
    echo "<script>alert('Cập nhật thông tin thành công!'); window.location='admin_khach.php';</script>";
  } else {
    echo "<script>alert('Lỗi khi cập nhật!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa khách hàng</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="bg-white p-6 rounded shadow max-w-lg mx-auto">
    <h2 class="text-xl font-bold mb-4">✏️ Sửa thông tin khách hàng</h2>

    <form method="post" class="space-y-3">
      <label class="block">
        <span class="font-semibold">Họ tên:</span>
        <input type="text" name="hoten" value="<?= htmlspecialchars($kh['hoten']) ?>" class="w-full border p-2 rounded">
      </label>

      <label class="block">
        <span class="font-semibold">Email:</span>
        <input type="email" name="Email" value="<?= htmlspecialchars($kh['Email']) ?>" class="w-full border p-2 rounded">
      </label>

      <label class="block">
        <span class="font-semibold">Điện thoại:</span>
        <input type="text" name="dienthoai" value="<?= htmlspecialchars($kh['dienthoai']) ?>" class="w-full border p-2 rounded">
      </label>

      <label class="block">
        <span class="font-semibold">Địa chỉ:</span>
        <input type="text" name="Diachi" value="<?= htmlspecialchars($kh['Diachi']) ?>" class="w-full border p-2 rounded">
      </label>

      <label class="block">
        <span class="font-semibold">Ngày sinh:</span>
        <input type="text" name="Ngaysinh" value="<?= htmlspecialchars($kh['Ngaysinh']) ?>" class="w-full border p-2 rounded">
      </label>

      <label class="block">
        <span class="font-semibold">Vai trò:</span>
        <select name="vaitro" class="w-full border p-2 rounded">
          <option value="user" <?= $kh['vaitro'] == 'user' ? 'selected' : '' ?>>User</option>
          <option value="admin" <?= $kh['vaitro'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
      </label>

      <div class="flex justify-between mt-4">
        <a href="admin_khach.php" class="bg-gray-400 text-white px-4 py-2 rounded">⬅ Quay lại</a>
        <button type="submit" name="luu" class="bg-blue-600 text-white px-4 py-2 rounded">💾 Lưu</button>
      </div>
    </form>
  </div>
</body>
</html>
