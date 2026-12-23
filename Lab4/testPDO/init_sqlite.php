<?php
$dbPath = __DIR__ . "/data/student_db.sqlite";
$conn = null;

try {
    if (!is_dir(__DIR__ . "/data")) {
        mkdir(__DIR__ . "/data", 0777, true);
    }

    $conn = new PDO("sqlite:" . $dbPath);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sqlCreate = "
        CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            studentcode TEXT NOT NULL UNIQUE,
            fullname TEXT NOT NULL,
            phone TEXT,
            gender TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ";
    $conn->exec($sqlCreate);

    $students = [
        ['SV001', 'Nguyễn Văn An', '0901234561', 'Nam'],
        ['SV002', 'Trần Thị Bình', '0901234562', 'Nữ'],
        ['SV003', 'Lê Văn Minh', '0901234563', 'Nam'],
        ['SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'],
        ['SV005', 'Hoàng Văn Nam', '0901234565', 'Nam'],
    ];

    $stmt = $conn->prepare("
        INSERT OR IGNORE INTO students (studentcode, fullname, phone, gender)
        VALUES (:studentcode, :fullname, :phone, :gender)
    ");

    foreach ($students as $sv) {
        $stmt->execute([
            ':studentcode' => $sv[0],
            ':fullname'    => $sv[1],
            ':phone'       => $sv[2],
            ':gender'      => $sv[3],
        ]);
    }

    echo "Khởi tạo SQLite thành công tại: " . htmlspecialchars($dbPath);
} catch (PDOException $e) {
    echo "Lỗi khởi tạo SQLite: " . $e->getMessage();
} finally {
    $conn = null;
}