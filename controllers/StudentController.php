<?php
require_once "models/StudentModel.php";
require_once "views/StudentView.php";

class StudentController
{
    private StudentModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new StudentModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['add-student'])) {
                $name      = trim((string)$_POST['name']);
                $classId   = (int)$_POST['class_id'];
                $birthDate = trim((string)$_POST['birth_date']);

                $this->model->create($name, $classId, $birthDate);
                header("Location: index.php?view=students");
                exit;
            }
        }

        if (isset($_GET['delete'])) {
            $this->model->delete((int)$_GET['delete']);
            header("Location: index.php?view=students");
            exit;
        }

        switch ($view) {
            case 'students':
                $students = $this->model->getAll();
                StudentView::list($students);
                break;

            case 'add-student':
                $classes = $this->model->getAllClasses();
                StudentView::addForm($classes);
                break;
        }
    }
}