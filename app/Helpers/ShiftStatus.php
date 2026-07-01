<?php
declare(strict_types=1);

namespace App\Helpers;

// shift_requests.status（ok/maybe/ng）と画面表示用の記号（○/△/×）の対応をここに集約する
class ShiftStatus
{
    private const LABELS = [
        'ok'    => '○',
        'maybe' => '△',
        'ng'    => '×',
    ];

    public static function label(string $status): string
    {
        return self::LABELS[$status] ?? '';
    }

    // [値 => 記号] の一覧（選択肢の描画に使う）
    public static function all(): array
    {
        return self::LABELS;
    }

    public static function isValid(string $status): bool
    {
        return array_key_exists($status, self::LABELS);
    }
}
