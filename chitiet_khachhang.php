<?php
require_once 'connect.php';
// Lấy ID khách hàng từ URL, ép kiểu sang số nguyên
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Lấy thông tin khách hàng
$sql_kh = "SELECT * FROM khachhang WHERE idkhachhang = $id";
$kh_result = $conn->query($sql_kh);
if ($kh_result && $kh_result->num_rows > 0) {
    $kh = $kh_result->fetch_assoc();
} else {
    die("Khách hàng không tồn tại!");
}
// Lấy đơn hàng của khách
$sql_dh = "SELECT * FROM donhang WHERE idkhachhang = $id ORDER BY ngaydathang DESC";
$donhang = $conn->query($sql_dh);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Chi tiết khách hàng</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="bg-white p-6 rounded shadow max-w-3xl mx-auto">
    <h2 class="text-xl font-bold mb-4">🧾 Chi tiết khách hàng</h2>
    <p><b>Họ tên:</b> <?= htmlspecialchars($kh['hoten']) ?></p>
    <p><b>Tên đăng nhập:</b> <?= htmlspecialchars($kh['tendangnhap']) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($kh['Email']) ?></p>
    <p><b>Điện thoại:</b> <?= htmlspecialchars($kh['dienthoai']) ?></p>
    <p><b>Địa chỉ:</b> <?= htmlspecialchars($kh['Diachi']) ?></p>
    <p><b>Ngày sinh:</b> <?= htmlspecialchars($kh['Ngaysinh']) ?></p>
    <p><b>Vai trò:</b> <?= htmlspecialchars($kh['vaitro']) ?></p>
    <h3 class="text-lg font-semibold mt-6 mb-2">📦 Danh sách đơn hàng</h3>
    <table class="w-full border">
      <tr class="bg-gray-200 text-center">
        <th class="p-2 border">Mã ĐH</th>
        <th class="p-2 border">Ngày đặt</th>
        <th class="p-2 border">Tình trạng</th>
        <th class="p-2 border">Thanh toán</th>
        <th class="p-2 border">Hóa đơn</th>
      </tr>
      <?php if ($donhang && $donhang->num_rows > 0): ?>
        <?php while($dh = $donhang->fetch_assoc()): ?>
          <?php
            // Lấy thông tin hóa đơn tương ứng với đơn hàng
            $sql_hd = "SELECT tongtien FROM hoadon WHERE madonhang = " . intval($dh['madonhang']);
            $hd_result = $conn->query($sql_hd);
            $hd = $hd_result ? $hd_result->fetch_assoc() : null;
          ?>
          <tr class="text-center">
            <td class="p-2 border"><?= htmlspecialchars($dh['madonhang']) ?></td>
            <td class="p-2 border"><?= htmlspecialchars($dh['ngaydathang']) ?></td>
            <td class="p-2 border"><?= htmlspecialchars($dh['tinhtrangdonhang']) ?></td>
            <td class="p-2 border"><?= htmlspecialchars($dh['hinhthucthanhtoan']) ?></td>
            <td class="p-2 border">
              <?= isset($hd['tongtien']) ? number_format($hd['tongtien']) . ' đ' : '—' ?>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="5" class="text-center p-4 text-gray-500">Khách hàng chưa có đơn hàng nào</td>
        </tr>
      <?php endif; ?>
    </table>
    <a href="admin_khach.php" class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded">⬅ Quay lại</a>
  </div>
</body>
</html>
