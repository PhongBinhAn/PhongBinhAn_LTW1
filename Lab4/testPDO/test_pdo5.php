<?php
$serverName = "localhost"; // Hoặc tên instance ví dụ: "localhost\SQLEXPRESS"
$database = "phongbinhan_db1";
$username = "sa";
$password = ""; 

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
