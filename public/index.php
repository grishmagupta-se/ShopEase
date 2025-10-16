<?php
// Define the application path
define('APP_PATH', dirname(__DIR__));

// Load Composer autoloader
require APP_PATH . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(APP_PATH);
$dotenv->load();

// Bootstrap the application
require_once APP_PATH . '/bootstrap/app.php';

// Get the request URI
$uri = $_SERVER['REQUEST_URI'];

// Initialize router
$router = new App\Services\Router();

// Load routes
require_once APP_PATH . '/src/routes.php';

// Dispatch the request
$router->dispatch($uri);
