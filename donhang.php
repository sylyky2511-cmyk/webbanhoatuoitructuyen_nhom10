<?php
session_start();
if (!isset($_SESSION['vaitro']) || $_SESSION['vaitro'] != 'admin') {
    header("Location: dangnhapadmin.html");
    exit();
}

require_once 'connect.php';
$conn->set_charset("utf8");

// Lọc / tìm kiếm
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_safe = $conn->real_escape_string($search);

// Thông báo từ xuly_trangthai_donhang.php
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

// Query danh sách đơn hàng
$sql = "SELECT dh.madonhang, kh.hoten AS tenkhachhang, kh.dienthoai, kh.Diachi, kh.Email,
               dh.ngaydathang, dh.soluongdat, dh.tinhtrangdonhang
        FROM donhang dh
        JOIN khachhang kh ON dh.idkhachhang = kh.idkhachhang  /* <--- ĐÃ SỬA THÀNH idkhachhang */
        WHERE kh.hoten LIKE '%$search_safe%' 
           OR dh.tinhtrangdonhang LIKE '%$search_safe%'
           OR dh.ngaydathang LIKE '%$search_safe%'
        ORDER BY dh.ngaydathang DESC";

$result = $conn->query($sql);

// Hàm gán màu theo trạng thái
function colorStatus($status) {
    return match($status) {
        'Chờ duyệt' => 'bg-yellow-200',
        'Đang giao' => 'bg-blue-200',
        'Hoàn tất' => 'bg-green-200',
        'Đã hủy' => 'bg-red-200',
        default => ''
    };
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý đơn hàng - FLORA FLOWER ADMIN</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-50 font-[Poppins]">

<!-- Header -->
<div class="bg-blue-600 text-white px-8 py-4 flex justify-between items-center">
  <h1 class="text-2xl font-bold">🌸 FLORA FLOWER ADMIN</h1>
  <div>
    <span class="mr-4">Xin chào, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></span>
    <a href="dangxuatadmin.php" class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 shadow">
      <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
    </a>
  </div>
</div>

<div class="flex">
  <!-- Sidebar -->
  <div class="w-1/5 bg-white border-r h-screen p-6">
    <h2 class="text-xl font-semibold mb-4 text-blue-800">Danh mục</h2>
    <ul class="space-y-2">
      <li><a href="danhsach_loaihoa.php" class="block py-2 px-3 rounded hover:bg-blue-100">
        <i class="fa-solid fa-box mr-2 text-blue-600"></i> Quản lý loại hoa</a></li>
      <li><a href="donhang.php" class="block py-2 px-3 rounded bg-blue-100 font-semibold">
        <i class="fa-solid fa-cart-shopping mr-2 text-green-600"></i> Quản lý đơn hàng</a></li>
      <li><a href="admin_khach.php" class="block py-2 px-3 rounded hover:bg-blue-100">
        <i class="fa-solid fa-user mr-2 text-purple-600"></i> Quản lý khách hàng</a></li>
      <li><a href="thongke.php" class="block py-2 px-3 rounded hover:bg-blue-100">
        <i class="fa-solid fa-chart-line mr-2 text-pink-600"></i> Thống kê doanh thu</a></li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="w-4/5 p-10">
    <h2 class="text-3xl font-semibold text-blue-700 mb-6">📦 Danh sách đơn hàng</h2>
<a href="admin.php" class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded">⬅ Quay lại</a>
    <?php if ($msg): ?>
      <p class="mb-4 text-green-600 font-semibold"><?php echo htmlspecialchars($msg); ?></p>
    <?php endif; ?>

    <!-- Tìm kiếm -->
    <form method="get" class="mb-6 flex">
      <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
             placeholder="Tìm theo tên khách, trạng thái, ngày đặt..."
             class="border p-2 rounded-l w-1/3 focus:outline-none">
      <button type="submit" class="bg-blue-600 text-white px-4 rounded-r hover:bg-blue-700">
        <i class="fa fa-search"></i>
      </button>
    </form>

    <!-- Bảng đơn hàng -->
    <div class="overflow-x-auto bg-white rounded-xl shadow">
      <table class="min-w-full text-sm text-left border-collapse">
        <thead class="bg-blue-100 text-blue-900">
          <tr>
            <th class="px-6 py-3 border-b">Mã đơn</th>
            <th class="px-6 py-3 border-b">Khách hàng</th>
            <th class="px-6 py-3 border-b">Ngày đặt</th>
            <th class="px-6 py-3 border-b">Số lượng</th>
            <th class="px-6 py-3 border-b">Trạng thái</th>
            <th class="px-6 py-3 border-b text-center">Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50 <?php echo colorStatus($row['tinhtrangdonhang']); ?>">
                <td class="px-6 py-3 border-b"><?php echo htmlspecialchars($row['madonhang']); ?></td>
                <td class="px-6 py-3 border-b">
                  <?php echo htmlspecialchars($row['tenkhachhang']); ?><br>
                  <span class="text-gray-500 text-xs">
                    <?php echo htmlspecialchars($row['dienthoai']); ?> | <?php echo htmlspecialchars($row['Email']); ?><br>
                    <?php echo htmlspecialchars($row['Diachi']); ?>
                  </span>
                </td>
                <td class="px-6 py-3 border-b"><?php echo htmlspecialchars($row['ngaydathang']); ?></td>
                <td class="px-6 py-3 border-b text-right"><?php echo htmlspecialchars($row['soluongdat']); ?></td>
                <td class="px-6 py-3 border-b">
                  <form action="xuly_trangthai_donhang.php" method="POST" class="flex items-center space-x-2">
                    <input type="hidden" name="madonhang" value="<?php echo htmlspecialchars($row['madonhang']); ?>">
                    <select name="trangthai" class="border rounded p-1 text-sm">
                      <?php foreach(['Chờ duyệt','Đang giao','Hoàn tất','Đã hủy'] as $tt): ?>
                        <option value="<?php echo $tt; ?>" <?php if($row['tinhtrangdonhang']==$tt) echo 'selected'; ?>>
                          <?php echo $tt; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600 text-xs">
                      Cập nhật
                    </button>
                  </form>
                </td>
                <td class="px-6 py-3 border-b text-center">
                  <a href="chitiet_donhang.php?madonhang=<?php echo urlencode($row['madonhang']); ?>" 
                     class="text-blue-600 hover:underline mr-2"><i class="fa fa-eye"></i> Xem</a>
                  <a href="xuly_xoa_donhang.php?madonhang=<?php echo urlencode($row['madonhang']); ?>" 
                     onclick="return confirm('Bạn có chắc muốn xóa đơn này không?')" 
                     class="text-red-600 hover:underline"><i class="fa fa-trash"></i> Xóa</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center py-6 text-gray-500">Không có đơn hàng nào</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
