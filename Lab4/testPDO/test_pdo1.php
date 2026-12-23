<?php
$host = "localhost";
$port = 3306;
$database = "phongbinhan_db1"; 
$username = "root";
$password = "";

$stmt = null;
$conn = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Kết nối MySQL thành công!<br>";

    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Kết nối thất bại / Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}