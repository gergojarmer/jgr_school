<?php
require_once "models/MarkModel.php";
require_once "views/MarkView.php";

class MarkController
{
    private MarkModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new MarkModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['add-mark'])) {
                $studentId = (int)$_POST['student_id'];
                $subjectId = (int)$_POST['subject_id'];
                $mark      = (int)$_POST['mark'];
                $date      = trim((string)$_POST['date']);

                $this->model->create($studentId, $subjectId, $mark, $date);
                header("Location: index.php?view=marks");
                exit;
            }

            if (isset($_POST['update-mark'])) {
                $id        = (int)$_POST['id'];
                $studentId = (int)$_POST['student_id'];
                $subjectId = (int)$_POST['subject_id'];
                $mark      = (int)$_POST['mark'];
                $date      = trim((string)$_POST['date']);

                $this->model->update($id, $studentId, $subjectId, $mark, $date);
                header("Location: index.php?view=marks");
                exit;
            }
        }

        if (isset($_GET['delete'])) {
            $this->model->delete((int)$_GET['delete']);
            header("Location: index.php?view=marks");
            exit;
        }

        switch ($view) {
            case 'marks':
                $marks = $this->model->getAll();
                MarkView::list($marks);
                break;

            case 'add-mark':
                $students = $this->model->getAllStudents();
                $subjects = $this->model->getAllSubjects();
                MarkView::addForm($students, $subjects);
                break;

            case 'edit-mark':
                $mark     = $this->model->getById((int)$_GET['id']);
                $students = $this->model->getAllStudents();
                $subjects = $this->model->getAllSubjects();
                MarkView::editForm($mark, $students, $subjects);
                break;
        }
    }
}