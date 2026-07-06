<?php
declare(strict_types=1);

namespace App\Helpers;

// シフト区分（早番/遅番など）。config/shifts.php で定義する
class ShiftSlots
{
    private static ?array $slots = null;

    // ['キー' => '表示名', ...]。区分未設定なら空配列
    public static function all(): array
    {
        if (self::$slots === null) {
            $config = require APP_ROOT . '/config/shifts.php';
            self::$slots = $config['slots'] ?? [];
        }

        return self::$slots;
    }

    // 区分キーの一覧。区分未設定の場合は「区分なし」を表す単一キー [''] を返す
    public static function keys(): array
    {
        $slots = self::all();

        return $slots === [] ? [''] : array_keys($slots);
    }

    public static function label(string $key): string
    {
        return $key === '' ? '' : (self::all()[$key] ?? $key);
    }

    public static function isValid(string $key): bool
    {
        return in_array($key, self::keys(), true);
    }

    // HTMLフォームのフィールド名（entries[日付][区分][status]）は空文字キーを表現できず
    // 自動連番として解釈されてしまうため、区分なしの場合はこのプレースホルダーで代用する
    public const FIELD_KEY_NONE = '_';

    public static function toFieldKey(string $slot): string
    {
        return $slot === '' ? self::FIELD_KEY_NONE : $slot;
    }

    public static function fromFieldKey(string $fieldKey): string
    {
        return $fieldKey === self::FIELD_KEY_NONE ? '' : $fieldKey;
    }
}
