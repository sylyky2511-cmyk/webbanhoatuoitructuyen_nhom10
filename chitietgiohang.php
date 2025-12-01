<?php
session_start();
$conn = new mysqli("localhost", "root", "", "webbanhoatuoitructuyen");
$conn->set_charset("utf8");

if (!isset($_SESSION['idkhachhang'])) {
    echo "<script>alert('Bạn cần đăng nhập!'); window.location='dangnhapkhach.html';</script>";
    exit;
}

$idkhachhang = $_SESSION['idkhachhang'];

$sql = "
SELECT gh.idgiohang, sp.tensanpham, sp.hinhanh, ct.*
FROM giohang gh
JOIN chitietgiohang ct ON gh.idgiohang = ct.idgiohang
JOIN sanpham sp ON sp.masanpham = ct.masanpham
WHERE gh.idkhachhang = $idkhachhang
";

$result = $conn->query($sql);
?>

<h2>Giỏ hàng của bạn</h2>

<table border="1" cellspacing="0" cellpadding="10">
    <tr>
        <th>Hình</th>
        <th>Sản phẩm</th>
        <th>Số lượng</th>
        <th>Giá</th>
        <th>Thành tiền</th>
    </tr>

<?php 
$tong = 0;
while ($row = $result->fetch_assoc()): 
    $tong += $row['thanhtien'];
?>
    <tr>
        <td><img src="uploads/<?php echo $row['hinhanh']; ?>" width="80"></td>
        <td><?php echo $row['tensanpham']; ?></td>
        <td><?php echo $row['soluong']; ?></td>
        <td><?php echo number_format($row['gia']); ?>đ</td>
        <td><?php echo number_format($row['thanhtien']); ?>đ</td>
    </tr>
<?php endwhile; ?>

</table>

<h3>Tổng: <?php echo number_format($tong); ?>đ</h3>
