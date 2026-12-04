<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use App\Controller\BookController;
use App\Database\ConnectionFactory;
use App\Http\Response;
use App\Repository\BookRepository;
use App\Routing\Router;
use App\View\Renderer;

session_start();

try {
    $renderer   = new Renderer(dirname(__DIR__) . '/templates');
    $repository = new BookRepository(ConnectionFactory::create());
    $controller = new BookController($repository, $renderer);
    $router     = new Router();

    require dirname(__DIR__) . '/config/routes.php';

    $path     = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $response = $router->dispatch($_SERVER['REQUEST_METHOD'], $path);
} catch (Throwable $error) {
    error_log($error->__toString());
    $response = Response::html('<h1>500 — Внутренняя ошибка сервера</h1>', 500);
}

$response->send();
