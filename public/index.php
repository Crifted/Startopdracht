<?php
declare(strict_types=1);

// Front controller: all requests enter here.

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Models/Category.php';
require_once __DIR__ . '/../src/Models/Task.php';
require_once __DIR__ . '/../src/Controllers/TaskController.php';

use Startopdracht\Controllers\TaskController;

set_exception_handler(function (Throwable $e): void {
    http_response_code(500);
    $errorMessage = $e->getMessage();
    require __DIR__ . '/../views/errors/500.php';
});

set_error_handler(function (int $severity, string $message): bool {
    throw new ErrorException($message, 0, $severity);
});

$action = $_GET['action'] ?? 'index';
$controller = new TaskController();

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        http_response_code(404);
        require __DIR__ . '/../views/errors/404.php';
        break;
}
