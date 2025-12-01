<?php
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tenloai = $_POST["tenloai"];

    $sql = "INSERT INTO loaihang (tenloai)
            VALUES ('$tenloai')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thêm loại hoa thành công!'); 
        window.location='danhsach_loaihoa.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi thêm loại hoa: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm loại hoa</title>
</head>
<body>
    <h3>Thêm loại hoa mới</h3>
    <form action="" method="POST">
        <label>Tên loại hoa:</label><br>
        <input type="text" name="tenloai" required><br><br>

        <input type="submit" value="Thêm mới">
    </form>
</body>
</html>
