<?php

require_once __DIR__ . '/core/controller.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/identifier.php';

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Get URL
$url = [];

if (isset($_GET['url']) && is_string($_GET['url'])) {
    $url = explode('/', trim($_GET['url'], '/'));
}

$controllerName = strtolower($url[0] ?? '');
$method = strtolower($url[1] ?? 'index');
$params = array_slice($url, 2);

// Public routes
$isPublic = $controllerName === 'authcontroller' &&
    in_array($method, ['index', 'authenticate'], true);

// Check authentication
if (!$isPublic && empty($_SESSION['staff'])) {

    header('Location: ' . BASE_URL . 'authcontroller');
    exit;
}

// Home page
if ($controllerName === '') {

    require_once __DIR__ . '/views/home.php';
    exit;
}

// Allowed controller methods
$routes = [

    'authcontroller' => [
        'index' => 0,
        'authenticate' => 0,
        'logout' => 0
    ],

    'productcontroller' => [
        'index' => 0,
        'save' => 0,
        'edit' => 1,
        'update' => 0,
        'delete' => 1,
        'details' => 1
    ],

    'customercontroller' => [
        'index' => 0,
        'save' => 0,
        'edit' => 1,
        'update' => 0,
        'delete' => 1
    ],

    'staffcontroller' => [
        'index' => 0,
        'save' => 0,
        'edit' => 1,
        'update' => 0,
        'delete' => 1
    ],

    'ordercontroller' => [
        'index' => 0,
        'save' => 0,
        'edit' => 1,
        'update' => 0,
        'delete' => 1,
        'invoice' => 1
    ],

    'orderdetailcontroller' => [
        'index' => 1,
        'save' => 0,
        'edit' => 1,
        'update' => 0,
        'delete' => 1
    ],

    'dashboardcontroller' => [
        'index' => 0
    ]
];

// Check route
if (!isset($routes[$controllerName][$method])) {

    http_response_code(404);
    exit('Page not found.');
}

// Role-Based Access Control
if (!empty($_SESSION['staff'])) {

    $role = $_SESSION['staff']['role'];

    if ($role !== 'Admin') {

        $allowed = [

            'authcontroller' => [
                'index',
                'authenticate',
                'logout'
            ],

            'productcontroller' => [
                'index',
                'details'
            ],

            'ordercontroller' => [
                'index',
                'save',
                'edit',
                'update',
                'delete',
                'invoice'
            ],

            'orderdetailcontroller' => [
                'index',
                'save',
                'edit',
                'update',
                'delete'
            ]
        ];

        if (!isset($allowed[$controllerName]) ||
            !in_array($method, $allowed[$controllerName], true)) {

            http_response_code(403);

            $content = '
                <div class="alert alert-danger">
                    <h4>Access Denied</h4>
                    <p>You do not have permission to access this page.</p>
                    <a href="' . BASE_URL . '" class="btn btn-primary">
                        Back to Home
                    </a>
                </div>
            ';

            require_once __DIR__ . '/views/layout.php';
            exit;
        }
    }
}

// Check required URL arguments
if (count($params) !== $routes[$controllerName][$method]) {

    http_response_code(400);
    exit('Missing or invalid URL parameters.');
}

// Load controller
$controllerFile = __DIR__ . "/controllers/$controllerName.php";

if (file_exists($controllerFile)) {

    require_once $controllerFile;

    $controller = new $controllerName();

    if (method_exists($controller, $method)) {

        call_user_func_array([$controller, $method], $params);

    } else {

        http_response_code(404);
        echo "Method not found!";
    }

} else {

    http_response_code(404);
    echo "Controller not found!";
}