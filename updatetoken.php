<?php
include "connect.php";  // file kết nối DB

// Nhận dữ liệu từ client
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$token = isset($_POST['token']) ? $_POST['token'] : '';

if ($id > 0 && !empty($token)) {
    // Tránh lỗi SQL Injection
    $token = mysqli_real_escape_string($conn, $token);

    // Câu query cập nhật token cho user
    $sql = "UPDATE user SET token = '$token' WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true, "message" => "Cập nhật token thành công"]);
    } else {
        echo json_encode(["success" => false, "message" => "Lỗi khi cập nhật token: " . mysqli_error($conn)]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Dữ liệu không hợp lệ"]);
}
?>
