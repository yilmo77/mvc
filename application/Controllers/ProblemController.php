<?php
declare(strict_types=1);

namespace MVC\Controllers;

use Exception;
use MVC\Core\Database;
use MVC\Core\View;

/**
 * Controller for handling error pages
 */
class ProblemController
{
    private Database $db;

    /**
     * @param Database $db Database instance
     */
    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Display the 404 error page
     * @return void
     * @throws Exception
     */
    public function index(): void
    {
        http_response_code(404);
        View::render('problem.index');
    }
}