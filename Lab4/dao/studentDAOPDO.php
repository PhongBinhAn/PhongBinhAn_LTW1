<?php
require_once __DIR__ . "/../config/databasePDO.php";
require_once __DIR__ . "/../models/student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"];
            $students[] = $student;
        }
        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"];
            $students[] = $student;
        }
        return $students;
    }

    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender) 
                VALUES (:studentcode, :fullname, :phone, :gender)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':studentcode' => $student->studentcode,
            ':fullname'    => $student->fullname,
            ':phone'       => $student->phone,
            ':gender'      => $student->gender
        ]);
    }

    public function update(Student $student): bool
    {
        $sql = "UPDATE students 
                SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':studentcode' => $student->studentcode,
            ':fullname'    => $student->fullname,
            ':phone'       => $student->phone,
            ':gender'      => $student->gender,
            ':id'          => $student->id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>
