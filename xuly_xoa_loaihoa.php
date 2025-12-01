<?php
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");
$ket_qua = "";

// 2. Kiểm tra request: Đảm bảo Mã loại đã được cung cấp và là số hợp lệ
if (isset($_GET['maloai']) && is_numeric($_GET['maloai'])) {
    
    $maloai_can_xoa = $_GET["maloai"]; 

    // A. BƯỚC 1: KIỂM TRA RÀNG BUỘC KHÓA NGOẠI
    // Kiểm tra xem có sản phẩm nào đang sử dụng maloai này không
    $sql_check = "SELECT COUNT(*) AS total FROM sanpham WHERE maloai = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $maloai_can_xoa);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $row_check = $result_check->fetch_assoc();
    $total_products = $row_check['total'];  
    $stmt_check->close();

    // Nếu có sản phẩm liên quan (total_products > 0), KHÔNG được phép xóa
    if ($total_products > 0) {
        $ket_qua = "Lỗi: Không thể xóa loại hoa này (Mã loại " . $maloai_can_xoa . "). Vẫn còn " . $total_products . " sản phẩm đang sử dụng loại này. Vui lòng xóa các sản phẩm liên quan trước.";
        // Chuyển hướng về trang danh sách với thông báo lỗi
        header("Location: danhsach_loaihoa.php?error=" . urlencode($ket_qua));
        exit();

    } else {
        // B. BƯỚC 2: THỰC HIỆN TRUY VẤN DELETE (Nếu không có sản phẩm liên quan)
        
        $sql_delete = "DELETE FROM loaihang WHERE maloai = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $maloai_can_xoa);

        if ($stmt_delete->execute()) {
            // Trường hợp 1: Xóa thành công (TRUE)
            $ket_qua = "Xóa loại hoa có Mã loại " . $maloai_can_xoa . " thành công!";
            header("Location: danhsach_loaihoa.php?message=" . urlencode($ket_qua));
            exit();
        } else {
            // Trường hợp 2: Xóa thất bại (Lỗi CSDL khác, ví dụ: lỗi kết nối, lỗi cú pháp)
            $ket_qua = "Lỗi khi xóa loại hoa: " . $conn->error;
            header("Location: danhsach_loaihoa.php?error=" . urlencode($ket_qua));
            exit();
        }
        
        $stmt_delete->close();
    }
} else {
    // Trường hợp 3: Mã loại không hợp lệ/không được cung cấp
    $ket_qua = "Mã loại không hợp lệ hoặc không được cung cấp.";
    header("Location: danhsach_loaihoa.php?error=" . urlencode($ket_qua));
    exit();
}
$conn->close();
?>