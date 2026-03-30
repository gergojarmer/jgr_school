<?php
require_once "models/ClassModel.php";
require_once "views/ClassView.php";

class ClassController
{
    private ClassModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new ClassModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['add-class'])) {
                $year = (int)$_POST['year'];
                $grade = (int)$_POST['grade'];
                $letter = trim((string)$_POST['letter']);

                $this->model->create($grade, $letter, $year);
                header("Location: index.php?view=classes");
                exit;
            }

            if (isset($_POST['update-class'])) {
                $id = (int)$_POST['id'];
                $year = (int)$_POST['year'];
                $grade = (int)$_POST['grade'];
                $letter = trim((string)$_POST['letter']);

                $this->model->update($id, $grade, $letter, $year);
                header("Location: index.php?view=classes");
                exit;
            }
        }

        if (isset($_GET['delete'])) {
            $this->model->delete((int)$_GET['delete']);
            header("Location: index.php?view=classes");
            exit;
        }

        switch ($view) {
            case 'classes':
                $classes = $this->model->getAll();
                ClassView::list($classes);
                break;

            case 'add-class':
                ClassView::addForm();
                break;

            case 'edit-class':
                $class = $this->model->find((int)$_GET['id']);
                if ($class === false) {
                    echo "<p>Nincs ilyen osztály.</p>";
                    echo "<p><a href='index.php?view=classes'>Vissza</a></p>";
                    return;
                }
                ClassView::editForm($class);
                break;
        }
    }
}
