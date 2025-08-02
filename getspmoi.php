<?php
include "connect.php";
$query = "SELECT * FROM sanphammoi ORDER BY id DESC"; 
$data = mysqli_query($conn, $query);
$result = array();

while ($row = mysqli_fetch_assoc($data)) {
    $result[] = $row;
}

if (!empty($result)) {
    $arr = [ // <-- chỉ gán 1 lần, không dùng dấu [] thêm phần tử
        'success' => true,
        'message' => "thanhcong",
        'result' => $result
    ];
} else {
    $arr = [
        'success' => false,
        'message' => "that bai",
        'result' => $result
    ];
}

echo json_encode($arr); // giờ sẽ là object thay vì array chứa object
?>
