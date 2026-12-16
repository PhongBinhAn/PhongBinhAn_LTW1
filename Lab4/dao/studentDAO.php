<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/student.php";
class StudentDAO
{
// kết nối
private mysqli $conn;
// Constructor
public function __construct()
{
$database = new Database();
$this->conn = $database->getConnection();
}
// Lấy danh sách sinh viên
public function getAll()
{
    $sql = "SELECT * FROM students ORDER BY id DESC";
    $result = $this->conn->query($sql);
    $students = [];

    while ($row = $result->fetch_assoc()) {
        $student = new Student(
            $row["student_code"] ?? $row["studentcode"] ?? "",
            $row["full_name"] ?? $row["fullname"] ?? "",
            $row["phone"] ?? null,
            $row["gender"] ?? ""
        );
        $student->id = isset($row["id"]) ? (int)$row["id"] : null;
        $student->createdAt = $row["created_at"] ?? null;
        $students[] = $student;
    }

    return $students;
}
}