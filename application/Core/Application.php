<?php
declare(strict_types=1);

namespace MVC\Core;

use Exception;
use Throwable;


/**
 * Main application class handling request dispatching
 */
class Application
{
    /** @var Database $db */
    private Database $db;

    /** @var Router $router */
    private Router $router;

    /**
     * Initialize application with dependencies
     */
    public function __construct()
    {
        session_start();
        set_exception_handler([$this, 'handleException']);
        $this->db = Database::getInstance();
        $this->router = new Router();
        $this->setupRoutes();
    }

    /**
     * Run the application
     * @return void
     * @throws Exception
     */
    public function run(): void
    {
        $url = $_GET['url'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'];
        $this->router->dispatch($url, $method);
    }

    /**
     * Setup application routes
     * @return void
     */
    private function setupRoutes(): void
    {
        $this->router->add('GET', '/', 'Home', 'index');
        $this->router->add('GET', '/blog', 'Home', 'index');
    }

    /**
     * Handle uncaught exceptions
     * @param Throwable $e The thrown exception
     * @return void
     * @throws Exception
     */
    public function handleException(Throwable $e): void
    {
        http_response_code(500);
        View::render('problem.index', [
            'message' => $e->getMessage(),
            'code' => $e->getCode()
        ]);
    }
}