<?php
require_once "models/ListModel.php";
require_once "views/ListView.php";

class ListController
{
    private ListModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new ListModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        switch ($view) {
            case 'lists':
                $years = $this->model->getYears();
                $selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : null;
                $classes = $selectedYear ? $this->model->getClassesByYear($selectedYear) : [];
                ListView::yearClassSelect($years, $selectedYear, $classes);
                break;

            case 'list-class':
                $classId = (int)$_GET['class_id'];
                $class = $this->model->findClass($classId);
                $students = $this->model->getStudentsByClass($classId);
                $classAvg = $this->model->getClassAverage($classId);
                $subjectAvgs = $this->model->getClassSubjectAverages($classId);
                ListView::classList($class, $students, $classAvg, $subjectAvgs);
                break;

            case 'list-student':
                $studentId = (int)$_GET['student_id'];
                $student = $this->model->findStudent($studentId);
                $avg = $this->model->getStudentAverage($studentId);
                $subjectAvgs = $this->model->getStudentSubjectAverages($studentId);
                $classId = $student ? (int)$student['class_id'] : 0;
                ListView::studentDetail($student, $avg, $subjectAvgs, $classId);
                break;
        }
    }
}
