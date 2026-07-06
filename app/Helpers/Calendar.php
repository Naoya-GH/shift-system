<?php
declare(strict_types=1);

namespace App\Helpers;

use DateTimeImmutable;

// 'YYYY-MM' 形式の年月を扱う月間カレンダーの補助クラス（週の始まりは日曜日）
class Calendar
{
    // 指定月の全日付を 'YYYY-MM-DD' の配列で返す
    public static function daysInMonth(string $yearMonth): array
    {
        $first = new DateTimeImmutable($yearMonth . '-01');
        $days  = (int) $first->format('t');

        $dates = [];
        for ($d = 1; $d <= $days; $d++) {
            $dates[] = $first->modify('+' . ($d - 1) . ' days')->format('Y-m-d');
        }

        return $dates;
    }

    // 週ごとの配列を返す。月の前後の空白セルは null で埋める
    public static function weeksGrid(string $yearMonth): array
    {
        $first        = new DateTimeImmutable($yearMonth . '-01');
        $leadingBlank = (int) $first->format('w'); // 0=日曜
        $dates        = self::daysInMonth($yearMonth);

        $cells = array_merge(array_fill(0, $leadingBlank, null), $dates);
        $trailingBlank = (7 - (count($cells) % 7)) % 7;
        $cells = array_merge($cells, array_fill(0, $trailingBlank, null));

        return array_chunk($cells, 7);
    }

    public static function prevMonth(string $yearMonth): string
    {
        return (new DateTimeImmutable($yearMonth . '-01'))->modify('-1 month')->format('Y-m');
    }

    public static function nextMonth(string $yearMonth): string
    {
        return (new DateTimeImmutable($yearMonth . '-01'))->modify('+1 month')->format('Y-m');
    }

    public static function currentMonth(): string
    {
        return (new DateTimeImmutable('now'))->format('Y-m');
    }

    public static function today(): string
    {
        return (new DateTimeImmutable('now'))->format('Y-m-d');
    }

    // 週の始まり（日曜）に合わせた曜日ラベル
    public static function weekdayLabels(): array
    {
        return ['日', '月', '火', '水', '木', '金', '土'];
    }
}
