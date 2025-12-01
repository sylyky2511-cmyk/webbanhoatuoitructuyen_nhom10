<?php
session_start();
require_once 'connect.php'; 

$tukhoa = isset($_GET['tukhoa']) ? $_GET['tukhoa'] : '';
$maloai = isset($_GET['maloai']) ? (int)$_GET['maloai'] : 0;
$pham_vi_gia = isset($_GET['gia']) ? $_GET['gia'] : '';

$dieu_kien_where = [];

// Lọc theo Tên sản phẩm
if (!empty($tukhoa)) {
    $dieu_kien_where[] = "sp.tensanpham LIKE '%$tukhoa%'";
}

// Lọc theo mã loại
if ($maloai > 0) {
    $dieu_kien_where[] = "sp.maloai = $maloai";
}
// Lọc theo giá
if (!empty($pham_vi_gia)) {
    switch ($pham_vi_gia) {
        case 'duoi-300': $dieu_kien_where[] = "sp.giaban < 300000"; break;
        case '300-800': $dieu_kien_where[] = "sp.giaban >= 300000 AND sp.giaban <= 800000"; break;
        case 'tren-800': $dieu_kien_where[] = "sp.giaban > 800000"; break;
    }
}

$sql_coso = "
    SELECT 
        sp.masanpham, sp.tensanpham, sp.giaban, sp.hinhanh, l.tenloai, ms.tenmau
    FROM sanpham sp
    LEFT JOIN loaihang l ON sp.maloai = l.maloai
    LEFT JOIN mausac ms ON sp.mamau = ms.mamau
";

$sql_dieukien = '';
if (count($dieu_kien_where) > 0) {
    $sql_dieukien = " WHERE " . implode(" AND ", $dieu_kien_where);
}

$sql_timkiem = $sql_coso . $sql_dieukien . " ORDER BY sp.tensanpham";
$kq = $conn->query($sql_timkiem);

// Lấy danh sách Loại hoa 
$sql_dsloai = "SELECT maloai, tenloai FROM loaihang ORDER BY tenloai";
$kq_loai = $conn->query($sql_dsloai);

// Hàm giữ lại giá trị đã chọn
function da_chon($giatri, $giatrihientai) {
    return $giatri == $giatrihientai ? 'selected' : '';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Tìm kiếm Sản phẩm</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">
    
    <p class="mb-4">
        <a href="trangchu.php" class="text-blue-600 hover:text-blue-800 font-medium text-lg flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Trở lại Trang chủ
        </a>
    </p>
  <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">🔍 Tìm Kiếm Sản phẩm</h2>

    <form action="timkiem.php" method="GET" class="mb-8 bg-gray-50 p-4 rounded-lg border border-gray-200">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        
        <div class="md:col-span-2">
          <label for="tukhoa" class="block text-sm font-medium text-gray-700">Tìm kiếm theo Tên </label>
          <input type="text" name="tukhoa" id="tukhoa" 
                 value="<?= $tukhoa ?>" 
                 class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" 
                 placeholder="Nhập tên hoa, bó hoa,..."
          >
        </div>

        <div>
          <label for="maloai" class="block text-sm font-medium text-gray-700">Loại hoa</label>
          <select name="maloai" id="maloai" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            <option value="0">Tất cả loại hoa</option>
            <?php while($loaihoa = $kq_loai->fetch_assoc()): ?>
                <option value="<?= $loaihoa['maloai'] ?>" <?= da_chon($loaihoa['maloai'], $maloai) ?>>
                    <?= $loaihoa['tenloai'] ?>
                </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div>
          <label for="gia" class="block text-sm font-medium text-gray-700">Giá bán</label>
          <select name="gia" id="gia" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            <option value="">Tất cả mức giá</option>
            <option value="duoi-300" <?= da_chon('duoi-300', $pham_vi_gia) ?>>Dưới 300.000 đ</option>
            <option value="300-800" <?= da_chon('300-800', $pham_vi_gia) ?>>300.000 đ - 800.000 đ</option>
            <option value="tren-800" <?= da_chon('tren-800', $pham_vi_gia) ?>>Trên 800.000 đ</option>
          </select>
        </div>
      </div>
      
      <div class="mt-4 text-center">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
          Tìm kiếm
        </button>
      </div>
    </form>
    
    <h3 class="text-xl font-semibold text-gray-700 mb-4">
        Kết quả tìm kiếm (<?= $kq->num_rows ?> sản phẩm)
    </h3>
    
    <?php if ($kq->num_rows > 0): ?>
      <table class="w-full border border-gray-300 text-center">
        <thead class="bg-blue-200">
          <tr>
            <th class="p-2 border">Hình ảnh</th>
            <th class="p-2 border">Tên sản phẩm</th>
            <th class="p-2 border">Loại</th>
            <th class="p-2 border">Giá bán</th>
            <th class="p-2 border">Màu sắc</th>
          </tr>
        </thead>
        <tbody>
          <?php while($sp = $kq->fetch_assoc()): ?>
          <tr class="hover:bg-gray-50">
            <td class="p-2 border">
              <?php if ($sp['hinhanh']): ?>
                <img src="http://localhost/webbanhoatuoitructuyen/<?= $sp['hinhanh'] ?>" 
                     class="w-16 h-16 object-cover mx-auto rounded"
                     alt="<?= $sp['tensanpham'] ?>"
                >
              <?php endif; ?>
            </td>
            <td class="p-2 border text-left font-medium text-blue-700">
                <a href="chitiet_sanpham.php?id=<?= $sp['masanpham'] ?>">
                    <?= $sp['tensanpham'] ?>
                </a>
            </td>
            <td class="p-2 border"><?= $sp['tenloai'] ?></td>
            <td class="p-2 border text-right font-semibold text-red-600">
                <?= number_format($sp['giaban'], 0, ',', '.') ?> đ
            </td>
            <td class="p-2 border"><?= $sp['tenmau'] ?></td>
            <td class="p-2 border">
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-center text-gray-500 mt-6">Không tìm thấy sản phẩm nào phù hợp với tiêu chí tìm kiếm/lọc.</p>
    <?php endif; ?>

  </div>

</body>
</html>