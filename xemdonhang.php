<?php
include "connect.php";

$iduser = $_POST['iduser'];
if($iduser == 0){
    //lay tat ca don hang
    $query = "SELECT donhang.id, donhang.diachi, donhang.sodienthoai, donhang.email, 
       donhang.soluong, donhang.tongtien, donhang.trangthai, 
       donhang.zalopay, user.username
        FROM donhang 
        INNER JOIN user ON donhang.iduser = user.id 
        ORDER BY donhang.id DESC";
}else{
    $query = "SELECT * FROM `donhang` WHERE `iduser` = '$iduser' ORDER BY id  DESC";
}


$data = mysqli_query($conn, $query);
$result = array();

while ($row = mysqli_fetch_assoc($data)) {
    $id = $row['id'];
    $truyvan = "SELECT * FROM `chitietdonhang` INNER JOIN sanphammoi ON chitietdonhang.idsp = sanphammoi.id WHERE chitietdonhang.iddonhang = '$id'";
    $data1 = mysqli_query($conn, $truyvan);

    $items = array(); // nên dùng mảng vì 1 đơn hàng có thể có nhiều sản phẩm
    while ($row1 = mysqli_fetch_assoc($data1)) {
        $items[] = $row1;
    }

    $row['item'] = $items; // gán mảng chi tiết vào đơn hàng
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
