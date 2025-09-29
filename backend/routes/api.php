<?php
// routes/api.php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/PublicacionController.php';
require_once __DIR__ . '/../controllers/TicketController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../utils/Response.php';

$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove query string and /api prefix
$path = parse_url($request_uri, PHP_URL_PATH);
$path = str_replace('/api', '', $path);

$routes = [
    // Auth
    'POST /auth/login' => [new AuthController(), 'login'],
    'POST /auth/register' => [new AuthController(), 'register'],
    'GET /auth/me' => [new AuthController(), 'me', true], // Protected

    // Users
    'GET /users' => [new UserController(), 'index', true],
    'GET /users/(\d+)' => [new UserController(), 'show', true],

    // Publicaciones
    'GET /publicaciones' => [new PublicacionController(), 'index', true],

    // Tickets
    'GET /tickets' => [new TicketController(), 'index', true],
];

$route_found = false;
foreach ($routes as $route => $action) {
    list($method, $pattern) = explode(' ', $route, 2);
    $pattern = '/^' . str_replace('/', '\/', $pattern) . '$/';

    if ($request_method == $method && preg_match($pattern, $path, $matches)) {
        array_shift($matches); // remove full match
        $controller = $action[0];
        $function = $action[1];
        $protected = isset($action[2]) && $action[2];

        if ($protected) {
            AuthMiddleware::handle();
        }

        call_user_func_array([$controller, $function], $matches);
        $route_found = true;
        break;
    }
}

if (!$route_found) {
    Response::error('Not Found', 404);
}
