<?php
declare(strict_types=1);

namespace MVC\Controllers;

use Exception;
use MVC\Models\HomeModel;
use MVC\Core\Database;
use MVC\Core\View;

class HomeController
{
    /** @var Database $db */
    private Database $db;

    private HomeModel $homeModel;

    /**
     * @param Database $db Database instance
     */
    public function __construct(Database $db) {
        $this->db = $db;
        $this->homeModel = new HomeModel($this->db);
    }

    /**
     * Display the home page with songs list
     * @return void
     * @throws Exception
     */
    public function index(): void
    {
        $blogs = $this->homeModel->getAll();
        View::render('home.index', ['blogs' => $blogs]);
    }

}