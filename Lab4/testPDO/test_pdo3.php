<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "hotenkhongdau_mydb1"; // Đổi thành tên DB của bạn
$username = "root";
$password = "";

$keyword = trim($_GET['keyword'] ?? '');
$students = [];
$error = "";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== '') {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);
    } else {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $conn->query($sql);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student($row['studentcode'], $row['fullname'], $row['phone'], $row['gender']);
        $student->id = (int)$row['id'];
        $student->createdAt = $row['created_at'] ?? '';
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi kết nối/truy vấn: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sinh viên - PDO</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-4">
    <h4 class="mb-3">DANH SÁCH SINH VIÊN</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-10">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
        </div>
    </form>

    <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $sv): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($sv->studentcode) ?></td>
                <td><?= htmlspecialchars($sv->fullname) ?></td>
                <td><?= htmlspecialchars($sv->phone) ?></td>
                <td><?= htmlspecialchars($sv->gender) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
