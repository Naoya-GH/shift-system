<?php
declare(strict_types=1);

namespace App\Helpers;

// 確定シフトの時間帯を、印刷用シートで使う記号に変換する。
// 該当する組み合わせがない場合は呼び出し側で時刻をそのまま表示する（symbolFor が null を返す）。
class ShiftTimeSymbol
{
    // 凡例のどれにも当てはまらない時間帯に使う記号（詳細は表の下の一覧に記載する）
    public const OTHER_SYMBOL = '★';

    private const LEGEND = [
        ['symbol' => '◎', 'start' => '16:30', 'end' => '27:00'],
        ['symbol' => '○', 'start' => '19:00', 'end' => '24:00'],
        ['symbol' => '●', 'start' => '19:00', 'end' => '27:00'],
        ['symbol' => '▲', 'start' => '24:00', 'end' => '27:00'],
        ['symbol' => '△', 'start' => '16:30', 'end' => '24:00'],
    ];

    public static function symbolFor(string $startTime, string $endTime): ?string
    {
        foreach (self::LEGEND as $entry) {
            if ($entry['start'] === $startTime && $entry['end'] === $endTime) {
                return $entry['symbol'];
            }
        }

        return null;
    }

    // [['symbol','start','end'], ...] 印刷用シート下部の凡例に使う
    public static function legend(): array
    {
        return self::LEGEND;
    }
}
