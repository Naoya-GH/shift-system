<?php
declare(strict_types=1);

namespace App\Helpers;

use DateTimeImmutable;

// 日本の祝日を計算する（内閣府の祝日法に基づく一般的なルールの近似実装）。
// 春分・秋分の日は天文計算の近似式（1980〜2099年で妥当）を用いる。
// 五輪特例（2020・2021年）など政令による一時的な移動は反映していない。
class JapaneseHolidays
{
    private static array $cache = [];

    // 指定年の祝日を ['YYYY-MM-DD' => '祝日名'] で返す
    public static function forYear(int $year): array
    {
        if (isset(self::$cache[$year])) {
            return self::$cache[$year];
        }

        $holidays = [];
        $holidays[sprintf('%04d-01-01', $year)] = '元日';
        $holidays[self::nthMonday($year, 1, 2)] = '成人の日';
        $holidays[sprintf('%04d-02-11', $year)] = '建国記念の日';
        if ($year >= 2020) {
            $holidays[sprintf('%04d-02-23', $year)] = '天皇誕生日';
        }
        $holidays[self::springEquinox($year)] = '春分の日';
        $holidays[sprintf('%04d-04-29', $year)] = '昭和の日';
        $holidays[sprintf('%04d-05-03', $year)] = '憲法記念日';
        $holidays[sprintf('%04d-05-04', $year)] = 'みどりの日';
        $holidays[sprintf('%04d-05-05', $year)] = 'こどもの日';
        $holidays[self::nthMonday($year, 7, 3)] = '海の日';
        if ($year >= 2016) {
            $holidays[sprintf('%04d-08-11', $year)] = '山の日';
        }
        $holidays[self::nthMonday($year, 9, 3)] = '敬老の日';
        $holidays[self::autumnEquinox($year)] = '秋分の日';
        $holidays[self::nthMonday($year, 10, 2)] = 'スポーツの日';
        $holidays[sprintf('%04d-11-03', $year)] = '文化の日';
        $holidays[sprintf('%04d-11-23', $year)] = '勤労感謝の日';

        ksort($holidays);
        $holidays = self::applyCitizensHoliday($holidays);
        $holidays = self::applySubstituteHolidays($holidays);
        ksort($holidays);

        self::$cache[$year] = $holidays;

        return $holidays;
    }

    public static function isHoliday(string $date): bool
    {
        return self::label($date) !== null;
    }

    public static function label(string $date): ?string
    {
        $year = (int) substr($date, 0, 4);

        return self::forYear($year)[$date] ?? null;
    }

    // 指定月の第N月曜日を 'YYYY-MM-DD' で返す
    private static function nthMonday(int $year, int $month, int $nth): string
    {
        $first        = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
        $firstWeekday = (int) $first->format('N'); // 1=月 ... 7=日
        $offsetToMon  = (8 - $firstWeekday) % 7;
        $day          = 1 + $offsetToMon + ($nth - 1) * 7;

        return $first->modify('+' . ($day - 1) . ' days')->format('Y-m-d');
    }

    private static function springEquinox(int $year): string
    {
        $day = (int) floor(20.8431 + 0.242194 * ($year - 1980) - floor(($year - 1980) / 4));

        return sprintf('%04d-03-%02d', $year, $day);
    }

    private static function autumnEquinox(int $year): string
    {
        $day = (int) floor(23.2488 + 0.242194 * ($year - 1980) - floor(($year - 1980) / 4));

        return sprintf('%04d-09-%02d', $year, $day);
    }

    // 祝日と祝日に挟まれた平日（日曜を除く）を「国民の休日」とする
    private static function applyCitizensHoliday(array $holidays): array
    {
        foreach (array_keys($holidays) as $date) {
            $d      = new DateTimeImmutable($date);
            $gap    = $d->modify('+1 day');
            $after  = $d->modify('+2 days');
            $gapKey = $gap->format('Y-m-d');

            if (!isset($holidays[$gapKey])
                && isset($holidays[$after->format('Y-m-d')])
                && (int) $gap->format('N') !== 7
            ) {
                $holidays[$gapKey] = '国民の休日';
            }
        }

        return $holidays;
    }

    // 日曜日の祝日は、その次の祝日でない日を振替休日とする
    private static function applySubstituteHolidays(array $holidays): array
    {
        $original = $holidays;

        foreach ($original as $date => $name) {
            $d = new DateTimeImmutable($date);
            if ((int) $d->format('N') !== 7) {
                continue;
            }

            $cursor = $d->modify('+1 day');
            while (isset($holidays[$cursor->format('Y-m-d')])) {
                $cursor = $cursor->modify('+1 day');
            }
            $holidays[$cursor->format('Y-m-d')] = '振替休日';
        }

        return $holidays;
    }
}
