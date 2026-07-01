<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Services\AuthService;

(new AuthService())->logout();

header('Location: /login.php');
exit;
