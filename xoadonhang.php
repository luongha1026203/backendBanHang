<?php
include "connect.php";
    $id = $_POST['id'];

    $query = "DELETE FROM donhang WHERE id = $id";
    $data = mysqli_query($conn, $query);


    $query1 = "DELETE FROM chitietdonhang WHERE iddonhang = $id";
    $data = mysqli_query($conn, $query1);

        if ($data == true) {
            $arr = [
                'success' => true,
                'message' => "Xóa thành công"
            ];
        } else {
            $arr = [
                'success' => false,
                'message' => "Xóa thất bại "
            ];
        }

// Trả về JSON
echo json_encode($arr);
?>
