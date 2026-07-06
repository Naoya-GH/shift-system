<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Helpers\Csrf;
use App\Services\AuthService;

$auth = new AuthService();

if ($auth->currentUser() !== null) {
    header('Location: /');
    exit;
}

$error = null;
$name  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
        $error = 'ページの有効期限が切れました。再読み込みしてやり直してください。';
    } else {
        $name     = (string) ($_POST['name'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $user = $auth->attempt($name, $password);

        if ($user === null) {
            $error = '名前またはパスワードが正しくありません。';
        } else {
            $auth->login($user);
            header('Location: ' . ($user->isOwner() ? '/owner/shifts' : '/request'));
            exit;
        }
    }
}

require VIEWS_PATH . '/auth/login.php';
