<?php
// Load bootstrap (sets up autoloader, session, config)
require_once __DIR__ . '/app/helpers/bootstrap.php';

// Get the request URI and method
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Remove any base directory if present (none in this setup)
$uri = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// Apply authentication middleware (skip for API and login/logout)
if (strpos($uri, '/api/') === 0) {
    AuthMiddleware::requireApiAuth();
} elseif (!in_array($uri, ['/login', '/logout'])) {
    AuthMiddleware::handle($uri);
}

// Route definitions: [METHOD, path] => [Controller, action]
$routes = [
    'GET|/login'      => ['AuthController', 'loginForm'],
    'POST|/login'     => ['AuthController', 'login'],
    'GET|/logout'     => ['AuthController', 'logout'],
    'GET|/'           => ['DashboardController', 'index'],
    'GET|/claims'     => ['ClaimController', 'index'],
    'GET|/claims/import' => ['ClaimController', 'importForm'],
    'POST|/claims/import' => ['ClaimController', 'import'],
    'GET|/claims/(\d+)' => ['ClaimController', 'show'],
    'GET|/cases'      => ['CaseController', 'index'],
    'GET|/cases/(\d+)' => ['CaseController', 'show'],
    'POST|/cases/(\d+)/status' => ['CaseController', 'updateStatus'],
    'POST|/cases/create' => ['CaseController', 'create'],
    'GET|/owners'     => ['OwnerController', 'index'],
    'GET|/owners/new' => ['OwnerController', 'createForm'],
    'GET|/owners/(\d+)' => ['OwnerController', 'show'],
    'POST|/owners'    => ['OwnerController', 'create'],
    'POST|/owners/(\d+)' => ['OwnerController', 'update'],
    'GET|/outreach'   => ['OutreachController', 'index'],
    'GET|/outreach/compose' => ['OutreachController', 'composeForm'],
    'POST|/outreach/generate' => ['OutreachController', 'generate'],
    'POST|/outreach/send' => ['OutreachController', 'send'],
    'GET|/agreements' => ['AgreementController', 'index'],
    'POST|/agreements' => ['AgreementController', 'create'],
    'GET|/api/stats'  => ['ApiController', 'stats'],
    'GET|/api/top-leads' => ['ApiController', 'topLeads'],
    'GET|/api/follow-ups' => ['ApiController', 'followUps'],
];

$matched = false;
$params = [];

foreach ($routes as $pattern => $handler) {
    [$routeMethod, $routePath] = explode('|', $pattern, 2);
    if ($routeMethod !== $method) continue;

    // Convert the route pattern to a regex
    $regex = '#^' . $routePath . '$#';
    if (preg_match($regex, $uri, $matches)) {
        array_shift($matches); // remove full match
        $params = $matches;
        [$controllerName, $action] = $handler;
        $matched = true;
        break;
    }
}

if (!$matched) {
    http_response_code(404);
    include __DIR__ . '/pages/404.php';
    exit;
}

// Instantiate controller and call action with params
$controllerFile = BASE_PATH . "/app/controllers/{$controllerName}.php";
if (!file_exists($controllerFile)) {
    http_response_code(500);
    die("Controller not found: {$controllerName}");
}
require_once $controllerFile;
$controller = new $controllerName();
call_user_func_array([$controller, $action], $params);