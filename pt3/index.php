<?php
require_once __DIR__ . '/core/controller.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/identifier.php';

$route = isset($_GET['url']) && is_string($_GET['url']) ? trim($_GET['url'], '/') : '';
if ($route === '') {
    require_once __DIR__ . '/views/home.php';
    exit;
}

$url = explode('/', $route);
$controllerName = strtolower($url[0] ?? '');
$method = strtolower($url[1] ?? 'index');
$params = array_slice($url, 2);

$routes = [
    'productcontroller' => ['index'=>0,'save'=>0,'edit'=>1,'update'=>0,'delete'=>1],
    'staffcontroller' => ['index'=>0,'save'=>0,'edit'=>1,'update'=>0,'delete'=>1],
    'customercontroller' => ['index'=>0,'save'=>0,'edit'=>1,'update'=>0,'delete'=>1],
    'ordercontroller' => ['index'=>0,'save'=>0,'edit'=>1,'update'=>0,'delete'=>1,'invoice'=>1],
    'orderdetailcontroller' => ['index'=>1,'save'=>0,'edit'=>1,'update'=>0,'delete'=>1]
];

if (!isset($routes[$controllerName][$method])) {
    http_response_code(404);
    exit('Page not found.');
}
if (count($params) !== $routes[$controllerName][$method]) {
    http_response_code(400);
    exit('Missing or invalid URL parameters.');
}

require_once __DIR__ . "/controllers/$controllerName.php";
$controller = new $controllerName();
call_user_func_array([$controller, $method], $params);
