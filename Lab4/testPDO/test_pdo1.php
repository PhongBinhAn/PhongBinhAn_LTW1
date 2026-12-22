<?php
$host = "localhost";
$port = 3306;
$database = "phongbinhan_db1"; 
$username = "root";
$password = "";
try {
$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
$conn = new PDO($dsn, $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Kết nối MySQL thành công!";
} catch (PDOException $e) {
echo "Kết nối thất bại: " . $e->getMessage();
}
?>