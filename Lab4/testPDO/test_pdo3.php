<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "phongbinhan_db1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$stmt = null;
$conn = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== "") {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id ASC";
        $stmt = $conn->prepare($sql);
        // Positional parameter tương đương: WHERE fullname LIKE ? -> $stmt->execute(["%$keyword%"]);
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);
    } else {
        $sql = "SELECT * FROM students ORDER BY id ASC";
        $stmt = $conn->query($sql);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"] ?? null;
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi truy vấn: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2 class="mb-3">DANH SÁCH SINH VIÊN</h2>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-10">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Nhập họ tên cần tìm..."
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        </div>
    </form>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($students)): ?>
                <tr><td colspan="5" class="text-center">Không có dữ liệu</td></tr>
            <?php else: ?>
                <?php foreach ($students as $index => $sv): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($sv->studentCode) ?></td>
                        <td><?= htmlspecialchars($sv->fullName) ?></td>
                        <td><?= htmlspecialchars($sv->phone ?? "") ?></td>
                        <td><?= htmlspecialchars($sv->gender) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>