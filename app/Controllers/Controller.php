<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;

abstract class Controller
{
    // $view: 'staff/request' のように app/Views/ からの相対パス（拡張子なし）
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $currentUser = (new AuthService())->currentUser();

        ob_start();
        require VIEWS_PATH . '/' . $view . '.php';
        $content = ob_get_clean();

        require VIEWS_PATH . '/layout/base.php';
    }
}
