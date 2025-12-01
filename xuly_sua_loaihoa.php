<?php
// Thiết lập kết nối CSDL
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");

// 1. Kiểm tra request: Đảm bảo dữ liệu được gửi bằng phương thức POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu
    $maloai = $_POST["maloai"];             // Mã loại, dùng trong WHERE (integer)
    $tenloai_moi = $_POST["tenloai"];       // Tên loại mới (string)


    //  Xây dựng câu truy vấn UPDATE MỚI (Thêm cột ngaydangban)
    // Sửa cột: tenloai 
    $sql = "UPDATE loaihang SET tenloai = ? WHERE maloai = ?";
    
    $stmt = $conn->prepare($sql);
    
    //  Ràng buộc tham số: Thêm tham số 's' cho $ngaydangban_moi
    // 'si': (string cho tenloai), (string cho ngaydangban), (integer cho maloai)
    $stmt->bind_param("si", $tenloai_moi, $maloai); 

    //  Thực thi truy vấn và nhận kết quả TRUE/FALSE
    if ($stmt->execute()) {
        $ket_qua = "Sửa loại hoa thành công!";
        header("Location: danhsach_loaihoa.php?message=" . urlencode($ket_qua));
        exit();
    } else {
        $ket_qua = "Lỗi khi sửa loại hoa: " . $conn->error;
        header("Location: sua_loaihoa.php?maloai=" . $maloai . "&error=" . urlencode($ket_qua));
        exit();
    }
    
    $stmt->close();
}
$conn->close();
?>