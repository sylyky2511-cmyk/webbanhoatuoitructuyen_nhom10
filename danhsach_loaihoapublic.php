<?php
require_once 'connect.php';
$sql = "SELECT 
            lh.maloai, 
            lh.tenloai, 
            COUNT(sp.masanpham) AS soluongsanpham
        FROM 
            loaihang lh
        LEFT JOIN 
            sanpham sp ON lh.maloai = sp.maloai
        GROUP BY 
            lh.maloai, lh.tenloai
        ORDER BY 
            lh.maloai";
            
$result = $conn->query($sql);

$dsloaihoa = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $dsloaihoa[] = $row;
    }
}
$conn->close();
?>

<div class="category-block">
    <h3 class="category-title">Danh Mục Sản Phẩm</h3>
    <ul class="category-list">
        <?php 
        if (!empty($dsloaihoa)): 
            foreach ($dsloaihoa as $category):
        ?>
            <li class="category-item">
                <?php
                $link_url = "chitiet_loaihoa.php?maloai=" . htmlspecialchars($category['maloai']);
                ?>
                <a href="<?php echo $link_url; ?>">
                    <span class="category-name"><?php echo htmlspecialchars($category['tenloai']); ?></span>
                    <span class="item-count">(<?php echo htmlspecialchars($category['soluongsanpham']); ?> items)</span>
                </a>
            </li>
        <?php 
            endforeach; 
        else:
        ?>
             <li class="category-item">Không tìm thấy loại sản phẩm nào.</li>
        <?php endif; ?>
    </ul>
</div>

<style>
.category-block {
    width: 229px;
    padding: 0;
    margin: 20px;
    overflow-y: auto;
    transition: max-height 0.3s ease-in-out;
}
.category-title {
    font-size: 1.2em;
    color: #333;
    border-bottom: 2px solid #eee;
    padding-bottom: 5px;
    margin-top: 0;
}
.category-list {
    list-style: none;
    padding-bottom: 100px;
    margin-bottom: 80px;
}
.category-item {
    margin: 8px 0;
}
.category-item a {
    text-decoration: none;
    color: #007bff;
    display: flex;
    justify-content: space-between;
}
.category-item a:hover {
    color: #280178ff;
    font-weight: bold;
}
.item-count {
    font-size: 0.8em;
    color: #6c757d;
}
</style>