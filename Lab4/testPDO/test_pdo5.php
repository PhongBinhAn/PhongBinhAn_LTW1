<?php
$serverName = "localhost"; // Hoặc tên instance ví dụ: "localhost\SQLEXPRESS"
$database = "student_db";
$username = "sa";
$password = "123456"; // Thay bằng mật khẩu SQL Server của bạn

try {
    $dsn = "sqlsrv:Server=$serverName;Database=$database;TrustServerCertificate=true";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
} finally {
    $conn = null;
}
?>
