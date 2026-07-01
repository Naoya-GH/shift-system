<?php
declare(strict_types=1);

$appConfig = require dirname(__DIR__) . '/config/app.php';

date_default_timezone_set($appConfig['timezone']);

define('APP_ROOT',   dirname(__DIR__));
define('VIEWS_PATH', APP_ROOT . '/app/Views');

// PSR-4 スタイルオートローダー（App\ → app/）
spl_autoload_register(function (string $class): void {
    $file = APP_ROOT . '/app/'
          . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// セッション開始
$sess = $appConfig['session'];
session_name($sess['name']);
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => $sess['lifetime'],
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}
