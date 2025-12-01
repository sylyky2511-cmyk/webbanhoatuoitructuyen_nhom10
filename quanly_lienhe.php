<?php
session_start();

if (!isset($_SESSION['vaitro']) || $_SESSION['vaitro'] != 'admin') {
    header("Location: dangnhapadmin.html");
    exit();
}

require_once 'dbadmin.php'; 

$db = new dbadmin();
$contact_requests = [];
$status_message = '';

// Xử lý cập nhật trạng thái
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id = $db->conn->real_escape_string($_POST['contact_id']);
    $new_status = $db->conn->real_escape_string($_POST['new_status']);
    
    $sql_update = "UPDATE lienhe SET trangthai = '$new_status' WHERE id = $id";
    
    // SỬ DỤNG HÀM execute() CỦA CLASS dbadmin
    if ($db->execute($sql_update)) {
        $status_message = "<p class='success'>Cập nhật trạng thái thành công!</p>";
    } else {
        $status_message = "<p class='error'>Lỗi cập nhật trạng thái.</p>";
    }
}

// Lấy tất cả yêu cầu liên hệ từ CSDL
$sql_select = "SELECT * FROM lienhe ORDER BY ngaygui DESC";
$result = $db->select($sql_select); // SỬ DỤNG HÀM select() CỦA CLASS dbadmin

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $contact_requests[] = $row;
    }
    $result->free(); 
}

$db->close(); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>ADMIN - Quản lý Liên hệ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Poppins', 'Arial', sans-serif; background-color: #f5f9fc; }
        .sidebar { background-color: #ffffff; border-right: 2px solid #e0e7ef; }
        .header { background-color: #0080ff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #e0e7ef; padding: 12px; text-align: left; }
        th { background-color: #0080ff; color: white; font-weight: 600; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .status-btn { padding: 5px 10px; border-radius: 4px; font-weight: 500; }
        .status-chua-xem { background-color: #ffa500; color: white; } 
        .status-da-phan-hoi { background-color: #3cb371; color: white; }
        .update-btn { background-color: #0080ff; color: white; border: none; cursor: pointer; transition: background-color 0.2s; }
        .update-btn:hover { background-color: #0066cc; }
        .success, .error { padding: 10px; border-radius: 4px; text-align: center; margin-bottom: 20px; font-weight: 600; }
        .success { color: green; background-color: #e6ffe6; border: 1px solid green; }
        .error { color: red; background-color: #ffe6e6; border: 1px solid red; }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <div class="sidebar w-64 p-5">
             <h3 class="text-xl font-bold mb-6 text-blue-700">ADMIN MENU</h3>
             <a href="admin.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-100">Trang chủ</a>
             <a href="quanly_lienhe.php" class="block py-2.5 px-4 rounded transition duration-200 bg-blue-100 text-blue-700">Quản lý Liên hệ</a>
             </div>
        
        <div class="flex-1 p-10">
            <h2 class="text-3xl font-bold text-blue-700 mb-8">Quản lý Yêu cầu Liên hệ</h2>
            
            <?php echo $status_message; ?>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <?php if (empty($contact_requests)): ?>
                    <p class="text-center text-gray-500">Không có yêu cầu liên hệ nào mới.</p>
                <?php else: ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">Ngày gửi</th>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">Họ tên</th>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">Email/SĐT</th>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">Nội dung (tóm tắt)</th>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">Trạng thái</th>
                                <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($contact_requests as $request): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap"><?php echo $request['id']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('H:i d/m/Y', strtotime($request['ngaygui'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?php echo htmlspecialchars($request['hoten']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        Email: <?php echo htmlspecialchars($request['email']); ?><br>
                                        SĐT: <?php echo htmlspecialchars($request['sodienthoai']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        <?php echo nl2br(htmlspecialchars(mb_substr($request['noidung'], 0, 80)) . '...'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="status-btn 
                                            <?php echo ($request['trangthai'] == 'Chưa xem') ? 'status-chua-xem' : 'status-da-phan-hoi'; ?>">
                                            <?php echo $request['trangthai']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <?php if ($request['trangthai'] == 'Chưa xem'): ?>
                                            <form method="POST" style="margin: 0;">
                                                <input type="hidden" name="contact_id" value="<?php echo $request['id']; ?>">
                                                <input type="hidden" name="new_status" value="Đã phản hồi">
                                                <button type="submit" name="update_status" class="update-btn py-1 px-3 rounded text-sm">
                                                    Đánh dấu Đã phản hồi
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>