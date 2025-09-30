<?php
$host = 'localhost';          // hoặc 127.0.0.1 nếu localhost lỗi
$port = 3307;                 // đổi thành 3306 nếu MySQL chạy cổng mặc định
$dbname = 'my_guitar_shop1';  // tên database
$username = 'root';           // user MySQL
$password = '';               // nhập mật khẩu MySQL của root (nếu có)

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

try {
    $db = new PDO($dsn, $username, $password);
    // bật chế độ báo lỗi để dễ debug
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $error_message = $e->getMessage();
    echo "Database Error: " . $error_message;
    exit();
}
?>
