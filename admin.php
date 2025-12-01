<?php
session_start();
// Kiểm tra quyền admin
if (!isset($_SESSION['vaitro']) || $_SESSION['vaitro'] != 'admin') {
    header("Location: dangnhapadmin.html");
    exit();
}
// Cấu hình DB
$db_host = "localhost";
$db_user = "root";
$db_pass = ""; 
$db_name = "webbanhoatuoitructuyen"; 

// Kết nối DB
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
$conn->set_charset("utf8");

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Lỗi kết nối Database! Vui lòng kiểm tra lại XAMPP/WAMPP: " . $conn->connect_error);
}

// Lấy danh sách Loại hàng (Categories) từ DB
$categories = [];
// Lệnh SQL đơn giản
$sql_cat = "SELECT maloai, tenloai FROM loaihang ORDER BY maloai";
$result_cat = $conn->query($sql_cat);
if ($result_cat) {
    // Dùng lệnh lặp đơn giản
    while ($row = $result_cat->fetch_assoc()) {
        $categories[] = $row;
    }
} else {
    error_log("Lỗi SQL lấy danh mục: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang Quản Trị - FLORA FLOWER</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', 'Arial', sans-serif;
      background-color: #f5f9fc;
    }
    .header {
      background-color: #0080ff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .sidebar {
      background-color: #ffffff;
      border-right: 2px solid #e0e7ef;
    }
    .sidebar a {
      color: #4a4a4a;
      transition: 0.2s;
    }
    .sidebar a:hover {
      background-color: #E3F2FD;
      color: #1E3A8A;
      font-weight: 500;
    }
    .submenu-item a:hover {
        background-color: #F0F8FF;
    }
    .submenu {
        /* Bắt đầu ẩn submenu */
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-in-out;
        /* THÊM THANH CUỘN KHI CẦN */
        overflow-y: auto; 
    }
    .submenu.active {
        /* Hiện submenu khi có class active và giới hạn chiều cao để cuộn */
        max-height: 300px; 
    }
    .card {
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }
    
  </style>
</head>

<body>

  <div class="header text-white py-4 px-8 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-white tracking-wide">🌸 FLORA FLOWER ADMIN</h1>
    <div>
      <span class="mr-4 text-white">Xin chào, <b><?php echo $_SESSION['username']; ?></b> 👋</span>
      <a href="dangxuatadmin.php" 
         class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-blue-50 shadow">
         <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
      </a>
    </div>
  </div>

  <div class="flex">

    <div class="sidebar w-1/5 h-screen p-6">
      <h2 class="text-xl font-semibold mb-4 text-blue-800">Danh mục</h2>
      <ul class="space-y-2">
        
        <li>
          <a href="#" id="toggle-sanpham" 
             class="block py-2 px-3 rounded font-semibold text-blue-800 bg-blue-100 hover:bg-blue-200" 
             onclick="toggleSubmenu(event, 'submenu-sanpham')">
            <i class="fa-solid fa-tags mr-2 text-blue-600"></i> Quản lý Sản phẩm
            <i class="fa-solid fa-chevron-down ml-2 transition-transform duration-300" id="icon-sanpham"></i>
          </a>
          
          <ul id="submenu-sanpham" class="submenu pl-4 mt-1 space-y-1 border-l-2 border-blue-200">
             <?php
             if (count($categories) > 0) {
                 foreach ($categories as $c) {
                     echo '<li class="submenu-item">';
                     // Link lọc sản phẩm theo maloai
                     echo '<a href="danhsach_sanpham_theoloai.php?maloai=' . intval($c['maloai']) . '" class="block py-2 px-3 rounded">';
                     echo '<i class="fa-solid fa-leaf mr-2 text-green-600"></i> ' . htmlspecialchars($c['tenloai'], ENT_QUOTES, 'UTF-8');
                     echo '</a>';
                     echo '</li>';
                 }
             } else {
                 echo '<li class="text-xs text-gray-500 p-2">Không có loại hoa trong DB.</li>';
             }
             ?>
          </ul>
        </li>
        <li>
          <a href="danhsach_loaihoa.php" class="block py-2 px-3 rounded">
            <i class="fa-solid fa-box mr-2 text-blue-600"></i> Quản lý loại hoa
          </a>
        </li>
        <li>
          <a href="donhang.php" class="block py-2 px-3 rounded">
            <i class="fa-solid fa-cart-shopping mr-2 text-green-600"></i> Quản lý đơn hàng
          </a>
        </li>
        <li>
          <a href="admin_khach.php" class="block py-2 px-3 rounded">
            <i class="fa-solid fa-user mr-2 text-purple-600"></i> Quản lý khách hàng
          </a>
        </li>
        <li><a href="thongke.php" class="block py-2 px-3 rounded hover:bg-blue-100">
        <i class="fa-solid fa-chart-line mr-2 text-pink-600"></i> Thống kê doanh thu</a></li>
        <li>
          <a href="quanly_lienhe.php" class="block py-2 px-3 rounded">
            <i class="fa-solid fa-envelope mr-2 text-red-600"></i> Yêu cầu Liên hệ
          </a>
        </li>
    </ul>
      </ul>
    </div>
</div>
    </div> </div> <script>
    // Hàm bật/tắt submenu (Dùng lệnh đơn giản: toggle class)
    function toggleSubmenu(event, submenuId) {
        event.preventDefault(); 
        const submenu = document.getElementById(submenuId);
        const icon = document.getElementById('icon-sanpham');
        
        submenu.classList.toggle('active');
        
        // Xoay icon (mũi tên)
        if (submenu.classList.contains('active')) {
            icon.style.transform = 'rotate(180deg)';
        } else {
            icon.style.transform = 'rotate(0deg)';
        }
    }
    
    // Tự động mở menu sản phẩm khi trang tải lên
    document.addEventListener('DOMContentLoaded', () => {
        const submenu = document.getElementById('submenu-sanpham');
        const icon = document.getElementById('icon-sanpham');
        submenu.classList.add('active');
        icon.style.transform = 'rotate(180deg)';
    });
  </script>

</body>
</html>