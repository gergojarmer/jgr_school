<?php

class MarkModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("
                SELECT marks.id, students.name AS student_name, subjects.name AS subject_name,
                       marks.mark, marks.date
                FROM marks
                JOIN students ON marks.student_id = students.id
                JOIN subjects ON marks.subject_id = subjects.id
                ORDER BY marks.id ASC
            ")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM marks WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllStudents(): array
    {
        return $this->pdo
            ->query("SELECT * FROM students ORDER BY name ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllSubjects(): array
    {
        return $this->pdo
            ->query("SELECT * FROM subjects ORDER BY name ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $studentId, int $subjectId, int $mark, string $date): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO marks (student_id, subject_id, mark, date) VALUES (:student_id, :subject_id, :mark, :date)"
        );
        $stmt->execute([
            'student_id' => $studentId,
            'subject_id' => $subjectId,
            'mark'       => $mark,
            'date'       => $date,
        ]);
    }

    public function update(int $id, int $studentId, int $subjectId, int $mark, string $date): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE marks SET student_id = :student_id, subject_id = :subject_id, mark = :mark, date = :date WHERE id = :id"
        );
        $stmt->execute([
            'id'         => $id,
            'student_id' => $studentId,
            'subject_id' => $subjectId,
            'mark'       => $mark,
            'date'       => $date,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM marks WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}