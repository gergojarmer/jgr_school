<?php
require_once "models/InstallModel.php";
require_once "views/InstallView.php";

class InstallController
{
    private InstallModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new InstallModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
            $this->model->generate();
            header("Location: index.php?view=install&generated=1");
            exit;
        }

        $generated = isset($_GET['generated']);
        InstallView::render($generated);
    }
}
