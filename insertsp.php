<?php
include "connect.php";

// Kiểm tra các trường dữ liệu đầu vào


    $tensp = $_POST['tensp'];
    $giasp = $_POST['giasp']; // Không mã hóa
    $hinhanh = $_POST['hinhanh'];
    $mota = $_POST['mota'];
    $loai = $_POST['loai'];
    $sltonkho = $_POST['sltonkho'];

    $query = "INSERT INTO sanphammoi (tensp, giasp, hinhanh, mota, loai , sltonkho) 
          VALUES ('$tensp', '$giasp', '$hinhanh', '$mota', '$loai','$sltonkho')";


    $data = mysqli_query($conn, $query);


        if ($data == true) {
            $arr = [
                'success' => true,
                'message' => "Thêm thành công"
            ];
        } else {
            $arr = [
                'success' => false,
                'message' => "Thêm thất bại: "
            ];
        }

// Trả về JSON
echo json_encode($arr);
?>
