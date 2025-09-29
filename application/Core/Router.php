<?php

declare(strict_types=1);

namespace MVC\Core;

use Exception;
use MVC\Core\Database;
use MVC\Controllers\ProblemController;

/**
 * Simple routing system
 */
class Router
{
    private array $routes = [];

    /**
     * Add a route to the routing table
     * @param string $method HTTP method
     * @param string $path URL path
     * @param string $controller Controller name
     * @param string $action Controller action
     * @return void
     */
    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    /**
     * Dispatch request to appropriate controller
     * @param string $url Request URL
     * @param string $httpMethod HTTP method
     * @return void
     * @throws Exception
     */
    public function dispatch(string $url, string $httpMethod): void
    {
        $url = filter_var(rtrim($url, '/'), FILTER_SANITIZE_URL);

        $url = $url === '' ? '/' : $url;

        foreach ($this->routes as $route) {
            if ($route['method'] === $httpMethod && $url === $route['path']) {
                $controllerName = "MVC\\Controllers\\{$route['controller']}Controller";
                $controller = new $controllerName(Database::getInstance());
                call_user_func([$controller, $route['action']]);
                return;
            }
        }
        (new ProblemController(Database::getInstance()))->index();
    }
}