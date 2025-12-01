
  
<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name ="webbanhoatuoitructuyen";
$port = 3306;

// kết nối
$conn = new mysqli($servername, $username, $password,$db_name,$port);



// Check 
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
/*
echo "Connected successfully";
*/

$sql= "SELECT ctdh.* , dh.ngaydathang FROM chitietdonhang ctdh
JOIN donhang dh ON ctdh.madonhang = dh.madonhang";
$result = $conn ->query ($sql);


 $data =[0,0,0,0,0,0,0,0,0,0,0,0] ; // đại diện cho từ tháng 1 đến tháng 12

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $soluong = (int)$row['soluongdat'];
        
        // Làm sạch giá bán: Loại bỏ tất cả ký tự không phải số (như dấu phẩy, dấu chấm) 
        // để đảm bảo chuyển đổi sang số nguyên là chính xác.
        $giaban_clean = preg_replace('/[^\d]/', '', $row['giaban']);
        $giaban = (int)$giaban_clean;

        // Tính tổng tiền cho chi tiết đơn hàng
        $tongtien = $soluong * $giaban;
        
        // Lấy tháng từ ngày đặt hàng (1-12)
        $month = (int)date('m', strtotime($row['ngaydathang']));
        
        // tháng nào + doanh thu tháng đấy (gán tháng + doanh thu)
        if ($month >= 1 && $month <= 12) {
            $data[$month - 1] += $tongtien;
        }
    }
}
 else {
  echo "0 results";
} /*
var_dump ($data);// echo mảng
*/
 $text = " ";
 for($i = 0; $i < count ($data);$i++){
  $text = $text .$data[$i].',';
 }
 
/*
echo $text
*/
 $text_data = substr ($text,0,-1);
 //hàm cắt chuỗi kí tự cuối 
 $text_data = "[".$text_data ."]";
 /*
 echo $text_data;  */

 

 // tính doanh thu hiện tại
$doanhthu_hientai = array_sum($data);

// giả cho doanh thu năm ngoái
$doanhthu_trc = 0000000; 

// tính chêch lệch , %chêch lệch
$chech = $doanhthu_hientai - $doanhthu_trc;

if ($doanhthu_trc != 0) {
    $chech_ptr = ($chech / $doanhthu_trc) * 100;
} else {
    $chech_ptr= 0;
}

// đặt lại tên để echo
$doanhthu_hientai_vnd = number_format($doanhthu_hientai, 0, ',', '.') . ' VND';
$hien_chech_ptr = number_format(abs($chech_ptr), 2); 
$tang_giam = $chech_ptr>= 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doanh thu 2025</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
     <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f9;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        /* CSS cho Thẻ KPI */
        .kpi-card {
            border-left: 5px solid #4f46e5; /* Màu nổi bật cho viền trái */
            padding: 20px;
            margin-bottom: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .kpi-title {
            font-size: 14px;
            color: #6b7280; /* Màu xám */
            margin-bottom: 8px;
            font-weight: 500;
        }
        .kpi-value {
            font-size: 32px;
            font-weight: 800;
            color: #111827; /* Màu đen đậm */
            margin-bottom: 10px;
        }
        .kpi-change {
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
        }
        /* Màu sắc cho Tăng/Giảm */
        .kpi-change.tang{
            color: #10b981; /* Xanh lá cây (Thành công) */
        }
        .kpi-change.giam {
            color: #ef4444; /* Đỏ (Cảnh báo) */
        }
        .kpi-change i {
            margin-right: 5px;
        }
        .kpi-change .period {
            font-size: 12px;
            font-weight: 400;
            color: #9ca3af;
            margin-left: 8px;
        }
        /* Vùng biểu đồ */
        .chart-container {
            width: 100%;
            height: 500px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-3xl font-bold text-gray-900 mb-6"> Doanh thu 2025</h1>
        <!-- thẻ doanh thu -->
        <div class="kpi-card max-w-sm">
            <div class="kpi-title">Tổng Doanh thu Năm</div>
           <!-- doanh thu hiện tại -->
            <div class="kpi-value"><?php echo $doanhthu_hientai_vnd; ?></div>
            <!-- chênh lệch -->
            <div class="kpi-change <?php echo $tang_giam ? 'tang' : 'giam'; ?>">
                <?php if ($tang_giam): ?>
                    <!-- Icon Mũi tên Lên -->
                    <i class="fas fa-arrow-up"></i>
                <?php else: ?>
                    <!-- Icon Mũi tên Xuống -->
                    <i class="fas fa-arrow-down"></i>
                <?php endif; ?>
                <!-- Phần trăm thay đổi -->
                <span><?php echo $hien_chech_ptr; ?>%</span>
                <span class="period">so với kỳ trước (<?php echo number_format($doanhthu_trc, 0, ',', '.') . ' VND'; ?>)</span>
            </div>
        </div>
        <!-- hết  -->
    <div>
  <canvas id="myChart"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('myChart');
 let person ={
    type: 'bar',// biểu đồ cột
    // line : biểu đồ đường
    //doughnut : vòng tròn
    //pie : quạt
    data: {
      labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7',
        'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12' ],
      datasets: [{
        label: 'Doanh thu',
        data:
         <?php echo $text_data; ?>,
        /*
         [12,7,8,9,5,4,],
         */
        borderWidth: 1,
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
          title:{
            display:true,
            text: "Số Tiền (VND)"
          }
          
        },
        x:{
             beginAtZero: true,
          title:{
            display: true,
            text: "Tháng "
        }
      }
    }
  }}
let chart= new Chart(ctx,person);
</script>
<a href="admin.php" class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded">⬅ Quay lại</a>
</body>