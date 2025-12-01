<?php
// Bắt đầu session trước khi có bất kỳ đầu ra HTML nào
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Kết nối Database
// Đảm bảo file connect.php đã định nghĩa $conn
include("connect.php");

// 2. Lấy TẤT CẢ sản phẩm. 
$sql = "SELECT * FROM sanpham";
$result = $conn->query($sql);

// Lấy tất cả dữ liệu vào mảng
$data = $result->fetch_all(MYSQLI_ASSOC);
?>

<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <title>Shop hoa tươi trực tuyến-Trang chủ</title>
        
        <script src="https://cdn.tailwindcss.com"></script>
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'primary': '#0000ff', // Màu Đăng nhập
                            'secondary': '#3cb371', // Màu Đăng ký
                            'success': '#4CAF50', // Màu Thông tin cá nhân
                            'danger': '#e53935', // Màu Đăng xuất/Tiêu đề loại hoa
                            'accent': '#333', // Màu chữ chung
                        }
                    }
                }
            }
        </script>
        
        <style>
            /* Cần cho Map iFrame */
            .map iframe {
                border: 0;
                width: 100%;
                max-width: 400px;
                height: 250px;
            }
            
            /* Cần cho Sidebar */
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                height: 100vh; /* Chiếm toàn bộ chiều cao màn hình */
                overflow-y: hidden; /* Ngăn sidebar cuộn chính nó */
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .overlay {
                display: none;
                background: rgba(0, 0, 0, 0.5);
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 40;
            }
            .overlay.active {
                display: block;
            }
            
            /* Lớp CỐ ĐỊNH CHIỀU CAO VÀ CUỘN CHO DANH MỤC (SỬA LỖI TRÀN VIỀN) */
            .category-scroll {
                overflow-y: auto; 
                padding-right: 10px; 
            }
        </style>
    </head>
    <body>

   <div class="header flex items-center justify-between px-5 md:px-20 py-5 bg-white shadow-md">
    
    <div class="flex items-center lg:w-1/3"> 
        <button class="menu-btn bg-gray-800 text-white p-2 rounded-lg shadow-lg lg:hidden" onclick="openMenu()">☰ Menu</button>
        <span class="text-accent font-semibold hidden lg:block"></span> 
    </div>

    <div class="nav flex items-center gap-5 lg:w-1/3 justify-center">
        <div class="hidden lg:flex items-center gap-5"> 
            <a href="giohang.php" class="text-accent font-semibold hover:text-blue-600">Giỏ hàng</a>
            <a href="lienhe.php" class="text-accent font-semibold hover:text-blue-600">Liên hệ</a>
            
            <a href="timkiem.php" class="text-accent font-semibold hover:text-blue-600 mr-4">Tìm kiếm</a> 
            
            <a href="donhang_khach.php" class="text-accent font-semibold hover:text-blue-600">Đơn hàng</a>
        </div>
        </div>

    <div class="user-actions flex items-center gap-3 lg:w-1/3 justify-end">
        <?php if (isset($_SESSION['hoten'])): ?>
            <span class="welcome-text font-semibold text-accent">Xin chào, 
                <?php echo htmlspecialchars($_SESSION['hoten']); ?>!
            </span>
            <a href="thongtin_khachhang.php" class="bg-success text-white px-3 py-2 rounded-md no-underline font-semibold hover:bg-green-600">Thông tin cá nhân</a>
            <a href="dangxuatkhach.php" class="bg-danger text-white px-3 py-2 rounded-md no-underline font-semibold hover:bg-blue-600">Đăng xuất</a>
        <?php else: ?>
            <a href="dangnhapkhach.html" class="bg-primary text-white px-3 py-2 rounded-md no-underline font-semibold hover:bg-blue-600">Đăng nhập</a>
            <a href="dangkykhach.html" class="bg-secondary text-white px-3 py-2 rounded-md no-underline font-semibold hover:bg-green-500">Đăng ký</a>
        <?php endif; ?>
    </div>
</div>

<div class="home p-10 md:p-20">
    <div class="home-banner p-10 bg-gradient-to-r from-blue-400 to-green-400 text-white rounded-xl shadow-lg text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-3">Chào mừng đến với Shop hoa tươi trực tuyến - FLORA flower</h1>
        <p class="text-lg mb-5">Chúng tôi cung cấp các loại hoa tươi đẹp nhất cho mọi dịp.</p>
        <div class="tick-list text-left inline-block space-y-2">
            <li class="flex items-center"><i class="fa-solid fa-circle-check mr-2 text-yellow-300"></i> Sinh nhật</li>
            <li class="flex items-center"><i class="fa-solid fa-circle-check mr-2 text-yellow-300"></i> Kỷ niệm</li>
            <li class="flex items-center"><i class="fa-solid fa-circle-check mr-2 text-yellow-300"></i> Đám cưới</li>
            <li class="flex items-center"><i class="fa-solid fa-circle-check mr-2 text-yellow-300"></i> Và nhiều hơn thế nữa...</li>
        </div>
    </div>
</div>

<div class="trangchu p-5 md:px-20 lg:px-40">
    <?php 
    $categories = [
        16 => 'Hoa sáp thơm', 17 => 'Hoa khai trương', 18 => 'Hoa chia buồn', 19 => 'Lan hồ điệp',
        20 => 'Hoa tiền', 21 => 'Giỏ hoa', 22 => 'Quà Valentine 14/2', 23 => 'Hoa sinh nhật'
    ];
    
    $box_number = 1;
    foreach ($categories as $maloai_id => $category_name) {
        echo '<div class="product-category-box mb-10 p-5 border border-gray-200 rounded-lg bg-gray-50 shadow-sm">';
        echo '<p class="text-2xl font-bold text-danger mb-4 border-b-2 border-danger pb-2">' . $category_name . '</p>';
        
        // CỐ ĐỊNH LƯỚI SẢN PHẨM (Responsive Grid: 2 -> 3 -> 4 cột)
        echo '<div class="product-grid grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">'; 
        
        $count = 0;
        foreach ($data as $row) {
            if ($row['maloai'] == $maloai_id) {
                echo '<a href="chitiet_sanpham.php?id=' . htmlspecialchars($row['masanpham']) . '" class="product-item block text-center p-3 border border-gray-300 rounded-md hover:shadow-lg transition-shadow duration-300 transform hover:-translate-y-1 bg-white">';
                echo '  <img src="' . htmlspecialchars($row['hinhanh']) . '" alt="' . htmlspecialchars($row['tensanpham']) . '" class="w-full h-48 object-cover rounded-md mb-2">';
                echo '  <p class="product-name font-semibold text-base text-accent">' . htmlspecialchars($row['tensanpham']) . '</p>';
                echo '</a>';
                
                $count++;
            }
        }
        echo '</div>'; 
        echo '</div>'; 
        $box_number++;
    }
    ?>
</div> 

<button class="menu-btn fixed top-5 left-5 z-50 bg-gray-800 text-white p-3 rounded-full shadow-lg" onclick="openMenu()">☰ Menu</button>

<div class="overlay" id="overlay" onclick="closeMenu()"></div>

<div class="sidebar fixed top-0 left-0 w-80 h-full bg-white z-50 shadow-2xl p-5" id="sidebar">
    <button class="close-btn text-xl font-bold absolute top-3 right-3 text-gray-600 hover:text-danger" onclick="closeMenu()">✕</button>

    <div class="category mt-10">
        <h3 class="text-xl font-bold mb-3">Danh mục sản phẩm</h3>
        
        <div class="category-scroll"> 
            <?php 
                require_once 'danhsach_loaihoapublic.php';
            ?>
        </div>
        
    </div>
</div>

<script>
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    function openMenu() {
        sidebar.classList.add("active");
        overlay.classList.add("active");
    }

    function closeMenu() {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    }
</script>

<footer class="footer bg-gray-100 mt-10">
    <div class="footer-info grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-5 p-10 border-b border-gray-300">
        <div class="footer-item text-center">
            <i class="fa-solid fa-map-location-dot text-2xl text-blue-500"></i>
            <h4 class="font-bold mt-1">63 tỉnh thành</h4>
            <p class="text-sm text-gray-600">Freeshiping nội thành</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-face-smile text-2xl text-green-500"></i>
            <h4 class="font-bold mt-1">100%</h4>
            <p class="text-sm text-gray-600">100% guarantee smile</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-headset text-2xl text-blue-500"></i>
            <h4 class="font-bold mt-1">Phục vụ 24/24</h4>
            <p class="text-sm text-gray-600">24/7 Service</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-seedling text-2xl text-lime-500"></i>
            <h4 class="font-bold mt-1">Cam kết hoa tươi 3+ ngày</h4>
            <p class="text-sm text-gray-600">3+ days Fresh warranty</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-receipt text-2xl text-yellow-500"></i>
            <h4 class="font-bold mt-1">Giá đã bao gồm 10% VAT</h4>
            <p class="text-sm text-gray-600">Price include VAT</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-gift text-2xl text-pink-500"></i>
            <h4 class="font-bold mt-1">Tặng thiệp cao cấp</h4>
            <p class="text-sm text-gray-600">Free getting cards</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-truck-fast text-2xl text-orange-500"></i>
            <h4 class="font-bold mt-1">Giao nhanh trong 2h</h4>
            <p class="text-sm text-gray-600">2h quick Delivery</p>
        </div>
        <div class="footer-item text-center">
            <i class="fa-solid fa-tags text-2xl text-purple-500"></i>
            <h4 class="font-bold mt-1">Giảm giá lên đến 10%</h4>
            <p class="text-sm text-gray-600">Receive 5-10% discount</p>
        </div>
    </div>
    
    <div class="footer-container p-10">
        <div class="footer-column max-w-lg mx-auto text-center">
            <h3 class="text-xl font-bold mb-3 text-accent">Hotline liên hệ:</h3>
            <p class="mb-2"><i class="fa-solid fa-phone mr-2 text-danger"></i> <b class="text-lg">0987.xxx.xxx</b><br>(Tất cả các ngày trong tuần)</p>
            <p><i class="fa-solid fa-location-dot mr-2 text-blue-500"></i> CN1: Học viện hàng không CS1</p>
            <p class="mb-5"><i class="fa-solid fa-location-dot mr-2 text-blue-500"></i> CN2: Học viện hàng không CS2</p>
            
            <div class="map w-full flex justify-center mb-5">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.403709643367!2d106.71034217595908!3d10.853821257827934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3175279d3b514c7b%3A0x81670e9d79a31f09!2zSGnhu4dwIELDrG5oIENow6FuaCwgVGjhu6V1IMSQ4bqhaSBN4buZdCBIb8Ogbmc!5e0!3m2!1svi!2s!4v1702168000000!5m2!1svi!2s"
                    title="Bản đồ vị trí cửa hàng"
                ></iframe>
            </div>

            <h4 class="font-bold text-lg mb-3">Kết nối với chúng tôi</h4>
            <div class="social-icons flex justify-center gap-4 text-2xl mb-5">
                <a href="https://www.facebook.com/huynh.thao.518039" class="text-blue-700 hover:text-blue-500"><i class="fa-brands fa-facebook"></i></a>
                <a href="https://www.instagram.com/" class="text-pink-600 hover:text-pink-400"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://mail.google.com/mail/u/0/?pli=1" class="text-blue-600 hover:text-blue-400"><i class="fa-solid fa-envelope"></i></a>
                <a href="https://www.whatsapp.com/?lang=vi" class="text-green-500 hover:text-green-300"><i class="fa-brands fa-whatsapp"></i></a>
            </div>

            <h4 class="font-bold text-lg mb-3">Chứng nhận</h4>
            <img src="https://www.tlptech.vn/image/catalog/blog/bai-viet-admin/bo-cong-thuong/logodangkywwebsite.png" width="140" alt="Chứng nhận Bộ Công Thương" class="mx-auto">
        </div>
    </div>

    <hr class="border-blue-300">
    
    <div class="footer-bottom text-center py-5 bg-blue-200">
        <h4 class="font-extrabold text-xl text-danger mb-1">UY TÍN - CHẤT LƯỢNG - ĐÁNG TIN CẬY</h4>       
        <h2 class="text-blue-700">Shop hoa tươi FLORA flower</h2>
    </div>
</footer>

</body>
</html>