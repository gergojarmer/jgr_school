<?php

class ClassModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM classes ORDER BY year DESC, grade ASC, letter ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM classes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(int $grade, string $letter, int $year): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO classes (grade, letter, year) VALUES (:grade, :letter, :year)"
        );
        $stmt->execute([
            'grade' => $grade,
            'letter' => $letter,
            'year' => $year,
        ]);
    }

    public function update(int $id, int $grade, string $letter, int $year): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE classes SET grade = :grade, letter = :letter, year = :year WHERE id = :id"
        );
        $stmt->execute([
            'id' => $id,
            'grade' => $grade,
            'letter' => $letter,
            'year' => $year,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM classes WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
