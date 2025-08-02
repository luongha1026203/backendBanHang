<?php
include "connect.php";

$iduser = $_POST['iduser'];
$diachi = $_POST['diachi'];
$sodienthoai = $_POST['sodienthoai'];
$soluong = $_POST['soluong'];
$tongtien = $_POST['tongtien'];
$email = $_POST['email'];
$chitiet = $_POST['chitiet'];

$query = "INSERT INTO `donhang`(`iduser`, `diachi`, `sodienthoai`, `email`, `soluong`, `tongtien`) 
VALUES ('$iduser','$diachi','$sodienthoai','$email','$soluong','$tongtien')";

$data = mysqli_query($conn, $query);

if($data == true){
    // Lấy ID đơn hàng mới thêm vào
    $query = "SELECT id AS iddonhang FROM donhang WHERE `iduser` = '$iduser' ORDER BY id DESC LIMIT 1;";
    $data = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($data);
    $iddonhang = $row['iddonhang'];

    if(!empty($iddonhang)){
        $chitiet = json_decode($chitiet, true);
        foreach ($chitiet as $value) {
            $idsp = $value['idsp'];
            $soluong = $value['soluong'];
            $gia = $value['giasp'];

            $truyvan = "INSERT INTO `chitietdonhang` (`iddonhang`, `idsp`, `soluong`, `gia`) 
            VALUES ('$iddonhang', '$idsp', '$soluong', '$gia')";

            $data = mysqli_query($conn, $truyvan);

            //truy van kho
           $truyvankho = "SELECT `sltonkho` FROM `sanphammoi` WHERE `id` = " . $value['idsp'];
            $data1 = mysqli_query($conn, $truyvankho);
            $sltrenkho = mysqli_fetch_assoc($data1);

            $truyvankho2 = 'UPDATE `sanphammoi` SET `sltonkho` = '. $sltrenkho["sltonkho"] - $value["soluong"] . ' WHERE `id` = ' . $value["idsp"];
            $data2 = mysqli_query($conn, $truyvankho2);


        }

        if($data == true){
            $arr = [
                'success' => true,
                'message' => "thanh cong",
                'iddonhang' => $iddonhang
            ];
        } else {
            $arr = [
                'success' => false,
                'message' => "Them chi tiet that bai",
            ];
        }
        print_r(json_encode($arr));
    }
} else {
    $arr = [
        'success' => false,
        'message' => "Them don hang that bai"
    ];
    print_r(json_encode($arr));
}
?>
