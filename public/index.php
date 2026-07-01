<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Controllers\Owner\ShiftController as OwnerShiftController;
use App\Controllers\Owner\StaffController as OwnerStaffController;
use App\Controllers\RequestController;
use App\Controllers\ScheduleController;
use App\Middleware\AuthMiddleware;
use App\Services\AuthService;

// [メソッド, パス] => [コントローラークラス, メソッド名, 必要な権限（null=ログインしていれば可）]
$routes = [
    'GET /request'                => [RequestController::class, 'show', 'staff'],
    'POST /request'               => [RequestController::class, 'store', 'staff'],
    'GET /schedule'                => [ScheduleController::class, 'show', 'staff'],
    'GET /owner/shifts'            => [OwnerShiftController::class, 'show', 'owner'],
    'POST /owner/shifts'           => [OwnerShiftController::class, 'save', 'owner'],
    'POST /owner/shifts/confirm'   => [OwnerShiftController::class, 'confirm', 'owner'],
    'GET /owner/staff'             => [OwnerStaffController::class, 'index', 'owner'],
    'POST /owner/staff'            => [OwnerStaffController::class, 'store', 'owner'],
];

$path = $_SERVER['PATH_INFO'] ?? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim((string) $path, '/');
if ($path === '') {
    $path = '/';
}

$method = $_SERVER['REQUEST_METHOD'];

if ($path === '/') {
    $user = (new AuthService())->currentUser();
    if ($user === null) {
        header('Location: /login.php');
        exit;
    }
    header('Location: ' . ($user->isOwner() ? '/owner/shifts' : '/request'));
    exit;
}

$key = $method . ' ' . $path;

if (!isset($routes[$key])) {
    http_response_code(404);
    require VIEWS_PATH . '/errors/404.php';
    exit;
}

[$controllerClass, $action, $requiredRole] = $routes[$key];

AuthMiddleware::handle($requiredRole);

$controller = new $controllerClass();
$controller->$action();
