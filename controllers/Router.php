<?php
require_once "controllers/SubjectController.php";
require_once "controllers/ClassController.php";
require_once "controllers/StudentController.php";
require_once "controllers/MarkController.php";
require_once "controllers/InstallController.php";
require_once "controllers/ListController.php";
require_once "views/HomeView.php";


class Router
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function handle(string $view): void
    {
        switch ($view) {

            case 'subjects':
            case 'add-subject':
            case 'edit-subject':
                $controller = new SubjectController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'classes':
            case 'add-class':
            case 'edit-class':
                $controller = new ClassController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'students':
            case 'add-student':
                $controller = new StudentController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'marks':
            case 'add-mark':
            case 'edit-mark':
                $controller = new MarkController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'install':
                $controller = new InstallController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'lists':
            case 'list-class':
            case 'list-student':
                $controller = new ListController($this->pdo);
                $controller->handleRequest($view);
                break;

            default:
                HomeView::render();
        }
    }
}
