<?php

define('BASE_PATH', __DIR__);
define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . $_SERVER['HTTP_HOST']
    . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/');

require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/functions.php';
require_once BASE_PATH . '/models/UserModel.php';
require_once BASE_PATH . '/models/EmployeeModel.php';
require_once BASE_PATH . '/controllers/AuthController.php';
require_once BASE_PATH . '/controllers/DashboardController.php';
require_once BASE_PATH . '/controllers/UsersController.php';
require_once BASE_PATH . '/controllers/EmployeesController.php';

session_start();

// ─── Router ──────────────────────────────────────────────────────────────────
$url    = trim($_GET['url'] ?? '', '/');
$url    = filter_var($url, FILTER_SANITIZE_URL);
$parts  = $url === '' ? [] : explode('/', $url);

$seg0   = $parts[0] ?? '';
$seg1   = $parts[1] ?? '';
$seg2   = $parts[2] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// ─── Routes ──────────────────────────────────────────────────────────────────
$auth      = new AuthController();
$dashboard = new DashboardController();
$users     = new UsersController();
$employees = new EmployeesController();

match (true) {
    // Auth
    ($seg0 === '' || $seg0 === 'login') && $method === 'GET'  => $auth->index(),
    $seg0 === 'login'  && $method === 'POST'                  => $auth->login(),
    $seg0 === 'logout'                                         => $auth->logout(),

    // Dashboard
    $seg0 === 'dashboard'                                      => $dashboard->index(),

    // Users
    $seg0 === 'users' && $seg1 === '' && $method === 'GET'    => $users->index(),
    $seg0 === 'users' && $seg1 === 'create'                   => $users->create(),
    $seg0 === 'users' && $seg1 === 'store' && $method === 'POST' => $users->store(),
    $seg0 === 'users' && $seg1 === 'edit' && is_numeric($seg2)   => $users->edit((int)$seg2),
    $seg0 === 'users' && $seg1 === 'update' && $method === 'POST' && is_numeric($seg2) => $users->update((int)$seg2),
    $seg0 === 'users' && $seg1 === 'delete' && is_numeric($seg2) => $users->delete((int)$seg2),

    // Employees
    $seg0 === 'employees' && $seg1 === '' && $method === 'GET'   => $employees->index(),
    $seg0 === 'employees' && $seg1 === 'create'                  => $employees->create(),
    $seg0 === 'employees' && $seg1 === 'store' && $method === 'POST' => $employees->store(),
    $seg0 === 'employees' && $seg1 === 'edit' && is_numeric($seg2)   => $employees->edit((int)$seg2),
    $seg0 === 'employees' && $seg1 === 'update' && $method === 'POST' && is_numeric($seg2) => $employees->update((int)$seg2),
    $seg0 === 'employees' && $seg1 === 'delete' && is_numeric($seg2) => $employees->delete((int)$seg2),

    default => (function() {
        http_response_code(404);
        echo '<h1>404 - Halaman tidak ditemukan</h1>';
    })(),
};
