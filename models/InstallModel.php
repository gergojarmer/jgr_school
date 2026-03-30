<?php
require_once "config.php";

class InstallModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function generate(): void
    {
        $this->pdo->exec("DELETE FROM marks");
        $this->pdo->exec("DELETE FROM students");
        $this->pdo->exec("DELETE FROM classes");
        $this->pdo->exec("DELETE FROM subjects");

        foreach (SUBJECTS as $subjectName) {
            $stmt = $this->pdo->prepare("INSERT INTO subjects (name) VALUES (:name)");
            $stmt->execute(['name' => $subjectName]);
        }

        $subjectIds = $this->pdo->query("SELECT id FROM subjects")->fetchAll(PDO::FETCH_COLUMN);

        $years = [2023, 2024, 2025];

        foreach ($years as $year) {
            $classLabels = CLASSES;
            shuffle($classLabels);
            $classLabels = array_slice($classLabels, 0, rand(4, 5));

            foreach ($classLabels as $label) {
                preg_match('/(\d+)([A-Z]+)/', $label, $m);
                $grade = (int)$m[1];
                $letter = $m[2];

                $stmt = $this->pdo->prepare(
                    "INSERT INTO classes (grade, letter, year) VALUES (:grade, :letter, :year)"
                );
                $stmt->execute(['grade' => $grade, 'letter' => $letter, 'year' => $year]);
                $classId = (int)$this->pdo->lastInsertId();

                $studentCount = rand(MIN_CLASS_COUNT, MAX_CLASS_COUNT);
                $lastnames = NAMES['lastnames'];
                $firstnamesMen = NAMES['firstnames']['men'];
                $firstnamesWomen = NAMES['firstnames']['women'];

                for ($i = 0; $i < $studentCount; $i++) {
                    $gender = rand(0, 1);
                    $lastname = $lastnames[array_rand($lastnames)];
                    $firstname = $gender === 0
                        ? $firstnamesMen[array_rand($firstnamesMen)]
                        : $firstnamesWomen[array_rand($firstnamesWomen)];
                    $name = $lastname . ' ' . $firstname;

                    $birthYear = $year - $grade - 6;
                    $birthDate = $birthYear . '-'
                        . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-'
                        . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);

                    $stmt = $this->pdo->prepare(
                        "INSERT INTO students (name, class_id, birth_date) VALUES (:name, :class_id, :birth_date)"
                    );
                    $stmt->execute(['name' => $name, 'class_id' => $classId, 'birth_date' => $birthDate]);
                    $studentId = (int)$this->pdo->lastInsertId();

                    $selected = $subjectIds;
                    shuffle($selected);
                    $selected = array_slice($selected, 0, rand(5, count($subjectIds)));

                    foreach ($selected as $subjectId) {
                        $markCount = rand(3, MARKS_COUNT);
                        for ($j = 0; $j < $markCount; $j++) {
                            $stmt = $this->pdo->prepare(
                                "INSERT INTO marks (student_id, subject_id, mark, date) VALUES (:student_id, :subject_id, :mark, :date)"
                            );
                            $stmt->execute([
                                'student_id' => $studentId,
                                'subject_id' => $subjectId,
                                'mark'       => rand(1, 5),
                                'date'       => $year . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                            ]);
                        }
                    }
                }
            }
        }
    }
}
