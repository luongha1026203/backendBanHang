<?php
include "connect.php";

// Kiểm tra các trường dữ liệu đầu vào
$id = $_POST['id'];
$tensp = $_POST['tensp'];
$giasp = $_POST['giasp'];
$hinhanh = $_POST['hinhanh'];
$mota = $_POST['mota'];
$loai = $_POST['loai'];
$sltonkho = $_POST['sltonkho'];

// Tạo câu truy vấn đúng cú pháp
$query = "UPDATE `sanphammoi` 
          SET 
            `tensp` = '$tensp',
            `giasp` = '$giasp',
            `hinhanh` = '$hinhanh',
            `mota` = '$mota',
            `loai` = '$loai',
            `sltonkho` = '$sltonkho'  
          WHERE `id` = $id";

$data = mysqli_query($conn, $query);

// Trả về kết quả
if ($data == true) {
    $arr = [
        'success' => true,
        'message' => "Sửa thành công"
    ];
} else {
    $arr = [
        'success' => false,
        'message' => "Sửa thất bại: " . mysqli_error($conn)
    ];
}

echo json_encode($arr);
?>
