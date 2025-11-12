<?php
require_once '../src/bootstrap.php';

// Initialize the application
$app = new Application();

// Route requests to the appropriate controller
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestUri === '/upload' && $requestMethod === 'POST') {
    $controller = new UploadController();
    $controller->handleUpload();
} elseif ($requestUri === '/results' && $requestMethod === 'GET') {
    $controller = new ResultsController();
    $controller->showResults();
} else {
    // Handle 404 Not Found
    http_response_code(404);
    echo '404 Not Found';
}
?>