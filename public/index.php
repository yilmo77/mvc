<?php
declare(strict_types=1);

namespace MVC;

use MVC\Core\Application;

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

// Initialize and run application
$app = new Application();
$app->run();