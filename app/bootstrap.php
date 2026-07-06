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
// HTTPSでアクセスされている場合のみCookieにsecure属性を付ける
// （ロリポップ等の共有ホスティングでリバースプロキシ配下にある場合も考慮しX-Forwarded-Protoも見る）
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? null) == 443)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

$sess = $appConfig['session'];
session_name($sess['name']);
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => $sess['lifetime'],
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure'   => $isHttps,
    ]);
}
