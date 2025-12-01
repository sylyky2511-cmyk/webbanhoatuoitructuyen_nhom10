<?php
session_start();
require_once 'dbadmin.php'; 

$db = new dbadmin(); 
$message_status = "";
$name = $email = $phone = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy và làm sạch dữ liệu
    $name = $db->conn->real_escape_string(trim($_POST['hoten']));
    $email = $db->conn->real_escape_string(trim($_POST['email']));
    $phone = $db->conn->real_escape_string(trim($_POST['sodienthoai']));
    $message = $db->conn->real_escape_string(trim($_POST['noidung']));

    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        $message_status = "<p class='error'>Vui lòng điền đầy đủ tất cả các trường có dấu (*).</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_status = "<p class='error'>Địa chỉ Email không hợp lệ.</p>";
    } else {
        $sql = "INSERT INTO lienhe (hoten, email, sodienthoai, noidung, ngaygui, trangthai) 
                VALUES ('$name', '$email', '$phone', '$message', NOW(), 'Chưa xem')";
        
        // SỬ DỤNG HÀM execute() CỦA CLASS dbadmin
        if ($db->execute($sql)) {
            $message_status = "<p class='success'>Cảm ơn bạn! Yêu cầu của bạn đã được gửi thành công. Quản trị viên sẽ phản hồi trong thời gian sớm nhất.</p>";
            $name = $email = $phone = $message = ""; 
        } else {
            $message_status = "<p class='error'>Lỗi hệ thống: Không thể gửi yêu cầu. Vui lòng thử lại sau.</p>";
        }
    }
}
$db->close(); 
?>
<!doctype html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <title>Shop hoa tươi trực tuyến - Liên hệ</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .contact-container {
                max-width: 800px; margin: 40px auto; padding: 20px 40px; background: #f9f9f9;
                border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            }
            .contact-container h2 { text-align: center; color: #333; margin-bottom: 20px; font-size: 2em; }
            .form-group { margin-bottom: 20px; }
            .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
            .form-group input[type="text"], .form-group input[type="email"], 
            .form-group input[type="tel"], .form-group textarea {
                width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px;
                box-sizing: border-box; font-size: 16px; transition: border-color 0.3s;
            }
            .form-group input:focus, .form-group textarea:focus { border-color: #ff6347; outline: none; }
            .form-group textarea { resize: vertical; min-height: 150px; }
            .form-group button {
                background: #ff6347; color: white; padding: 12px 20px; border: none; border-radius: 4px;
                cursor: pointer; font-size: 18px; font-weight: 600; width: 100%; transition: background 0.3s ease;
            }
            .form-group button:hover { background: #e55347; }
            .success, .error {
                padding: 10px; border-radius: 4px; text-align: center; margin-bottom: 20px; font-weight: 600;
            }
            .success { color: green; background-color: #e6ffe6; border: 1px solid green; }
            .error { color: red; background-color: #ffe6e6; border: 1px solid red; }
            .header {
                display: flex; align-items: center; justify-content: space-between; 
                padding: 20px 200px; background: #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .nav { display: flex; gap: 20px; }
            .user-actions { display: flex; align-items: center; gap: 10px; }
            .welcome-text { font-weight: 600; color: #333; }
            .header-btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; color: #fff; }
        </style>
    </head>
    <body>

    <div class="header">
        <div class="nav">
            <a href="trangchu.php" style="text-decoration:none; color:#333; font-weight:600;">Trang chủ</a>
            <a href="giohang.php" style="text-decoration:none; color:#333; font-weight:600;">Giỏ hàng</a>
            <a href="lienhe.php" style="text-decoration:none; color:#ff6347; font-weight:600;">Liên hệ</a>
        </div>
        <div class="user-actions">
            <?php if (isset($_SESSION['hoten'])): ?>
                <span class="welcome-text">Xin chào, 
                    <?php echo htmlspecialchars($_SESSION['hoten']); ?>!
                </span>
                <a href="dangxuatkhach.php" class="header-btn" style="background:#e53935;">Đăng xuất</a>
            <?php else: ?>
                <a href="dangnhapkhach.html" class="header-btn" style="background:#0000ff;">Đăng nhập</a>
                <a href="dangkykhach.html" class="header-btn" style="background:#3cb371;">Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="contact-container">
        <h2>LIÊN HỆ VỚI CHÚNG TÔI</h2>
        <?php echo $message_status; ?>
        <p style="text-align: center; margin-bottom: 30px; color: #666;">
            Bạn có thắc mắc, yêu cầu hỗ trợ? Vui lòng điền vào biểu mẫu dưới đây.
        </p>
        
        <form action="lienhe.php" method="POST">
            <div class="form-group">
                <label for="hoten">Họ tên của bạn (*)</label>
                <input type="text" id="hoten" name="hoten" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email (*)</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
                <label for="sodienthoai">Số điện thoại (*)</label>
                <input type="tel" id="sodienthoai" name="sodienthoai" value="<?php echo htmlspecialchars($phone); ?>" required>
            </div>
            <div class="form-group">
                <label for="noidung">Nội dung cần liên hệ (*)</label>
                <textarea id="noidung" name="noidung" required><?php echo htmlspecialchars($message); ?></textarea>
            </div>
            <div class="form-group">
                <button type="submit">Gửi liên hệ</button>
            </div>
        </form>
    </div>

    </body>
</html>