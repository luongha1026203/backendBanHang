<?php
include "connect.php";

$page = $_POST['page'];
$total = 5; // mỗi trang lấy 5 sản phẩm

// Kiểm tra nếu $page nhỏ hơn hoặc bằng 0, đặt giá trị mặc định cho $pos
if ($page <= 0) {
    $page = 1;
}
$pos = ($page - 1) * $total; // vị trí bắt đầu

$loai = $_POST['loai'];

// Sử dụng mysqli_real_escape_string để tránh SQL Injection
$loai = mysqli_real_escape_string($conn, $loai);

$query = "SELECT * FROM `sanphammoi` WHERE `loai` = '$loai' LIMIT $pos, $total";

$data = mysqli_query($conn, $query);
$result = array();
while ($row = mysqli_fetch_assoc($data)) {
    $result[] = $row;
}

if (!empty($result)) {
    $arr = [
        'success' => true,
        'message' => "thanh cong",
        'result' => $result
    ];
} else {
    $arr = [
        'success' => false,
        'message' => "khong thanh cong",
        'result' => $result
    ];
}

print_r(json_encode($arr));
?>
