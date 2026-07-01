<?php
declare(strict_types=1);

namespace App\Helpers;

// セッションを使った一度きりの通知メッセージ（PRG パターンでの結果表示用）
class Flash
{
    public static function set(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    public static function get(): ?string
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }

        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);

        return $message;
    }
}
