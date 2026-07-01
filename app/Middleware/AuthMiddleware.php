<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Services\AuthService;

class AuthMiddleware
{
    // $requiredRole: null = ログインしていれば誰でも可 / 'owner' / 'staff'
    public static function handle(?string $requiredRole): void
    {
        $user = (new AuthService())->currentUser();

        if ($user === null) {
            header('Location: /login.php');
            exit;
        }

        if ($requiredRole !== null && $user->role !== $requiredRole) {
            http_response_code(403);
            require VIEWS_PATH . '/errors/403.php';
            exit;
        }
    }
}
