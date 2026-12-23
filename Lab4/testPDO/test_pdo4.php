<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "phongbinhan_db1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$action = $_GET["action"] ?? "";
$editId = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;

$message = "";
$error = "";
$editingStudent = null;
$students = [];
$conn = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Xóa sinh viên
    if ($action === "delete" && isset($_GET["id"])) {
        $id = (int)$_GET["id"];
        $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $message = "Xóa sinh viên thành công.";
    }

    // Thêm hoặc cập nhật
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $studentcode = trim($_POST["studentcode"] ?? "");
        $fullname = trim($_POST["fullname"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $gender = trim($_POST["gender"] ?? "Nam");

        if ($id > 0) {
            $sql = "UPDATE students
                    SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender
                    WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ":id" => $id,
                ":studentcode" => $studentcode,
                ":fullname" => $fullname,
                ":phone" => $phone,
                ":gender" => $gender,
            ]);
            $message = "Cập nhật sinh viên thành công.";
        } else {
            $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                    VALUES (:studentcode, :fullname, :phone, :gender)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ":studentcode" => $studentcode,
                ":fullname" => $fullname,
                ":phone" => $phone,
                ":gender" => $gender,
            ]);
            $message = "Thêm sinh viên thành công.";
        }
    }

    // Lấy dữ liệu sinh viên cần sửa
    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $editingStudent = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
            $editingStudent->id = (int)$row["id"];
        }
    }

    // Danh sách + tìm kiếm
    if ($keyword !== "") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC");
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);
    } else {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sv = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $sv->id = (int)$row["id"];
        $students[] = $sv;
    }
} catch (PDOException $e) {
    $error = "Lỗi PDO: " . $e->getMessage();
} finally {
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên (PDO CRUD)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2 class="mb-3">DANH SÁCH SINH VIÊN</h2>

    <?php if ($message !== ""): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-8">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Tìm theo họ tên..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        </div>
        <div class="col-md-2 d-grid">
            <a href="#form-student" class="btn btn-success">+ Thêm sinh viên</a>
        </div>
    </form>

    <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-bordered table-hover mb-4">
        <thead class="table-light">
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $i => $sv): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($sv->studentCode) ?></td>
                    <td><?= htmlspecialchars($sv->fullName) ?></td>
                    <td><?= htmlspecialchars($sv->gender) ?></td>
                    <td>
                        <a href="?edit_id=<?= $sv->id ?>#form-student" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="?action=delete&id=<?= $sv->id ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Xóa sinh viên này?')">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div id="form-student" class="card p-3">
        <h5><?= $editingStudent ? "Sửa sinh viên" : "Thêm sinh viên" ?></h5>
        <form method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?= $editingStudent->id ?? 0 ?>">
            <div class="col-md-3">
                <label class="form-label">Mã SV</label>
                <input type="text" name="studentcode" class="form-control" required
                       value="<?= htmlspecialchars($editingStudent->studentcode ?? "") ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Họ tên</label>
                <input type="text" name="fullname" class="form-control" required
                       value="<?= htmlspecialchars($editingStudent->fullname ?? "") ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Điện thoại</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= htmlspecialchars($editingStudent->phone ?? "") ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Giới tính</label>
                <select name="gender" class="form-select">
                    <?php $g = $editingStudent->gender ?? "Nam"; ?>
                    <option value="Nam" <?= $g === "Nam" ? "selected" : "" ?>>Nam</option>
                    <option value="Nữ" <?= $g === "Nữ" ? "selected" : "" ?>>Nữ</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Lưu</button>
                <?php if ($editingStudent): ?>
                    <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</body>
</html>