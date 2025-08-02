<?php
include "connect.php";

if (isset($_GET['key']) && isset($_GET['reset'])) {
    $email = $_GET['key'];
    $pass = $_GET['reset'];

    $query = "SELECT email, pass FROM user WHERE email = '$email' AND pass = '$pass'";
    $data = mysqli_query($conn, $query);

    // Kiểm tra có bản ghi hay không
    if (mysqli_num_rows($data) > 0) {
        ?>

        <!DOCTYPE html>
        <html>
        <head>
            <title>Reset Password</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f4;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                }
                form {
                    background-color: white;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                    text-align: center;
                }
                input[type="password"],
                input[type="submit"] {
                    padding: 10px;
                    margin: 10px 0;
                    width: 100%;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                }
                input[type="submit"] {
                    background-color: #28a745;
                    color: white;
                    font-weight: bold;
                    cursor: pointer;
                }
                input[type="submit"]:hover {
                    background-color: #218838;
                }
            </style>
        </head>
        <body>
            <form method="post" action="submit_new.php">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <h2>Nhập mật khẩu mới</h2>
                <input type="password" name="password" placeholder="Mật khẩu mới" required>
                <input type="submit" name="submit_password" value="Xác nhận">
            </form>
        </body>
        </html>

        <?php
    } else {
        echo "Link không hợp lệ hoặc đã hết hạn.";
    }
} else {
    echo "Thiếu tham số.";
}
?>
