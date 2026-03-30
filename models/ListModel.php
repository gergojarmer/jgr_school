<?php

class ListModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getYears(): array
    {
        return $this->pdo
            ->query("SELECT DISTINCT year FROM classes ORDER BY year DESC")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getClassesByYear(int $year): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM classes WHERE year = :year ORDER BY grade ASC, letter ASC"
        );
        $stmt->execute(['year' => $year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentsByClass(int $classId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM students WHERE class_id = :class_id ORDER BY name ASC"
        );
        $stmt->execute(['class_id' => $classId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClassAverage(int $classId): float
    {
        $stmt = $this->pdo->prepare(
            "SELECT AVG(m.mark) FROM marks m
             JOIN students s ON m.student_id = s.id
             WHERE s.class_id = :class_id"
        );
        $stmt->execute(['class_id' => $classId]);
        return round((float)$stmt->fetchColumn(), 2);
    }

    public function getClassSubjectAverages(int $classId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sub.name AS subject_name, AVG(m.mark) AS avg
             FROM marks m
             JOIN students s ON m.student_id = s.id
             JOIN subjects sub ON m.subject_id = sub.id
             WHERE s.class_id = :class_id
             GROUP BY sub.id, sub.name
             ORDER BY sub.name ASC"
        );
        $stmt->execute(['class_id' => $classId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentAverage(int $studentId): float
    {
        $stmt = $this->pdo->prepare(
            "SELECT AVG(mark) FROM marks WHERE student_id = :student_id"
        );
        $stmt->execute(['student_id' => $studentId]);
        return round((float)$stmt->fetchColumn(), 2);
    }

    public function getStudentSubjectAverages(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT sub.name AS subject_name, AVG(m.mark) AS avg
             FROM marks m
             JOIN subjects sub ON m.subject_id = sub.id
             WHERE m.student_id = :student_id
             GROUP BY sub.id, sub.name
             ORDER BY sub.name ASC"
        );
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findClass(int $classId): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM classes WHERE id = :id");
        $stmt->execute(['id' => $classId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findStudent(int $studentId): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute(['id' => $studentId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
