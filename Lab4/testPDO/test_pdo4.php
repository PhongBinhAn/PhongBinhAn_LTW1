<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "hotenkhongdau_mydb1"; // Đổi thành tên DB của bạn
$username = "root";
$password = "";

$message = "";
$error = "";
$students = [];
$editStudent = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Xử lý XÓA
    if (isset($_GET['delete_id'])) {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => (int)$_GET['delete_id']]);
        $message = "Xóa sinh viên thành công!";
    }

    // 2. Xử lý THÊM hoặc CẬP NHẬT
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? '';
        $studentcode = trim($_POST['studentcode']);
        $fullname = trim($_POST['fullname']);
        $phone = trim($_POST['phone']);
        $gender = $_POST['gender'];

        if ($id !== '') {
            // Cập nhật
            $sql = "UPDATE students SET studentcode = :code, fullname = :name, phone = :phone, gender = :gender WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':code' => $studentcode,
                ':name' => $fullname,
                ':phone' => $phone,
                ':gender' => $gender,
                ':id' => (int)$id
            ]);
            $message = "Cập nhật thông tin sinh viên thành công!";
        } else {
            // Thêm mới
            $sql = "INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:code, :name, :phone, :gender)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':code' => $studentcode,
                ':name' => $fullname,
                ':phone' => $phone,
                ':gender' => $gender
            ]);
            $message = "Thêm sinh viên mới thành công!";
        }
    }

    // 3. Lấy thông tin sinh viên cần SỬA (nếu có)
    if (isset($_GET['edit_id'])) {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => (int)$_GET['edit_id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $editStudent = new Student($row['studentcode'], $row['fullname'], $row['phone'], $row['gender']);
            $editStudent->id = (int)$row['id'];
        }
    }

    // 4. Xử lý TÌM KIẾM và HIỂN THỊ DANH SÁCH
    $keyword = trim($_GET['keyword'] ?? '');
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
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên - PDO CRUD</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH SINH VIÊN</h4>
        <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#formStudent">+ Thêm sinh viên</button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Form Thêm / Sửa -->
    <div class="collapse <?= $editStudent ? 'show' : '' ?> mb-4" id="formStudent">
        <div class="card card-body">
            <h5><?= $editStudent ? 'Cập nhật sinh viên' : 'Thêm sinh viên mới' ?></h5>
            <form method="POST" action="test-pdo4.php" class="row g-3">
                <input type="hidden" name="id" value="<?= $editStudent->id ?? '' ?>">
                <div class="col-md-3">
                    <input type="text" name="studentcode" class="form-control" placeholder="Mã SV" required value="<?= htmlspecialchars($editStudent->studentcode ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <input type="text" name="fullname" class="form-control" placeholder="Họ tên" required value="<?= htmlspecialchars($editStudent->fullname ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="phone" class="form-control" placeholder="Điện thoại" value="<?= htmlspecialchars($editStudent->phone ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-select">
                        <option value="Nam" <?= ($editStudent->gender ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                        <option value="Nữ" <?= ($editStudent->gender ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><?= $editStudent ? 'Lưu cập nhật' : 'Lưu sinh viên' ?></button>
                    <?php if ($editStudent): ?>
                        <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Form Tìm kiếm -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-10">
            <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
        </div>
    </form>

    <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $sv): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($sv->studentcode) ?></td>
                <td><?= htmlspecialchars($sv->fullname) ?></td>
                <td><?= htmlspecialchars($sv->gender) ?></td>
                <td>
                    <a href="?edit_id=<?= $sv->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="?delete_id=<?= $sv->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="https://jsdelivr.net"></script>
</body>
</html>
