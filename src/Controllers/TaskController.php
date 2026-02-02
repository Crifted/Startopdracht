<?php
declare(strict_types=1);

namespace Startopdracht\Controllers;

use PDO;
use RuntimeException;
use Startopdracht\Models\Category;
use Startopdracht\Models\Task;

class TaskController
{
    private PDO $pdo;

    public function __construct()
    {
        /** @var PDO $pdo */
        $pdo = $GLOBALS['pdo'] ?? null;
        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Database connection not available.');
        }
        $this->pdo = $pdo;
    }

    public function index(): void
    {
        $filters = [
            'status' => $_GET['status'] ?? '',
            'category_id' => $_GET['category_id'] ?? '',
            'q' => trim($_GET['q'] ?? ''),
        ];

        $tasks = Task::all($this->pdo, $filters);
        $categories = Category::all($this->pdo);

        require __DIR__ . '/../../views/tasks/index.php';
    }

    public function create(): void
    {
        $categories = Category::all($this->pdo);
        $errors = [];
        $old = [
            'title' => '',
            'description' => '',
            'status' => 'open',
            'due_date' => '',
            'category_id' => '',
        ];

        require __DIR__ . '/../../views/tasks/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithError('Ongeldige aanvraagmethode.');
            return;
        }

        [$errors, $data] = $this->validate($_POST);

        if ($errors) {
            $categories = Category::all($this->pdo);
            $old = $data;
            require __DIR__ . '/../../views/tasks/create.php';
            return;
        }

        Task::create($this->pdo, $data);
        $this->redirect('index.php?message=Taak%20aangemaakt');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $task = Task::find($this->pdo, $id);
        if (!$task) {
            http_response_code(404);
            require __DIR__ . '/../../views/errors/404.php';
            return;
        }

        $categories = Category::all($this->pdo);
        $errors = [];
        $old = $task;

        require __DIR__ . '/../../views/tasks/edit.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithError('Ongeldige aanvraagmethode.');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $task = Task::find($this->pdo, $id);
        if (!$task) {
            http_response_code(404);
            require __DIR__ . '/../../views/errors/404.php';
            return;
        }

        [$errors, $data] = $this->validate($_POST);
        if ($errors) {
            $categories = Category::all($this->pdo);
            $old = array_merge($data, ['id' => $id]);
            require __DIR__ . '/../../views/tasks/edit.php';
            return;
        }

        Task::update($this->pdo, $id, $data);
        $this->redirect('index.php?message=Taak%20bijgewerkt');
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithError('Ongeldige aanvraagmethode.');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $task = Task::find($this->pdo, $id);
        if (!$task) {
            $this->redirectWithError('Taak niet gevonden.');
            return;
        }

        Task::delete($this->pdo, $id);
        $this->redirect('index.php?message=Taak%20verwijderd');
    }

    private function validate(array $input): array
    {
        $title = trim($input['title'] ?? '');
        $description = trim($input['description'] ?? '');
        $status = $input['status'] ?? '';
        $dueDate = $input['due_date'] ?? '';
        $categoryId = (int) ($input['category_id'] ?? 0);

        $errors = [];

        // Server-side validation keeps the data safe even if JS is bypassed.
        if ($title === '' || strlen($title) < 3) {
            $errors['title'] = 'Titel is verplicht (minimaal 3 tekens).';
        }

        if (!in_array($status, ['open', 'in_progress', 'done'], true)) {
            $errors['status'] = 'Kies een geldige status.';
        }

        if ($dueDate === '') {
            $errors['due_date'] = 'Vul een deadline in.';
        }

        if ($categoryId <= 0) {
            $errors['category_id'] = 'Kies een categorie.';
        }

        $data = [
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'due_date' => $dueDate,
            'category_id' => $categoryId,
        ];

        return [$errors, $data];
    }

    private function redirect(string $location): void
    {
        header('Location: ' . $location);
        exit;
    }

    private function redirectWithError(string $message): void
    {
        $this->redirect('index.php?error=' . urlencode($message));
    }
}
