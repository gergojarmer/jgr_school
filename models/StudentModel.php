<?php

class StudentModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM students ORDER BY id ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllClasses(): array
    {
        return $this->pdo
            ->query("SELECT * FROM classes ORDER BY year DESC, grade ASC, letter ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $name, int $classId, string $birthDate): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO students (name, class_id, birth_date) VALUES (:name, :class_id, :birth_date)"
        );
        $stmt->execute([
            'name'       => $name,
            'class_id'   => $classId,
            'birth_date' => $birthDate,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}