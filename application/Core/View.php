<?php

declare(strict_types=1);

namespace MVC\Core;

use Exception;

/**
 * View rendering class
 */
class View
{
    /**
     * Render a view with data
     * @param string $view View path
     * @param array $data Data to pass to view
     * @return void
     * @throws Exception
     */
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = __DIR__ . '/../views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            throw new Exception("View $view not found");
        }
        require __DIR__ . '/../views/_templates/header.php';
        require $viewPath;
        require __DIR__ . '/../views/_templates/footer.php';
    }
}