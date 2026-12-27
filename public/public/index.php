<?php
// تنها ورودی سایت (مسیریاب)
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// کلاس‌ها خودکار از این پوشه‌ها بارگذاری می‌شوند
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $folder) {
        $file = __DIR__ . "/../app/{$folder}/{$class}.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require __DIR__ . '/../app/core/helpers.php';
$routes = require __DIR__ . '/../config/routes.php';

$page   = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

if (!is_string($page) || !is_string($action) || !isset($routes[$page][$action])) {
    http_response_code(404);
    exit('صفحه پیدا نشد.');
}

// هر درخواست POST باید توکن CSRF درست داشته باشد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Auth::verifyCsrf($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('توکن نامعتبر است. صفحه را دوباره باز کنید.');
}

[$controller, $method] = $routes[$page][$action];
(new $controller())->$method();
