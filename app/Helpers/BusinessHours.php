<?php
declare(strict_types=1);

namespace App\Helpers;

// 営業時間内の時刻選択肢（config/app.php の business_hours に基づく30分刻み）
// 深夜営業のため 24:00 以降は 24:30, 25:00... のように 27:00 まで表記する
class BusinessHours
{
    private static ?array $options = null;

    public static function timeOptions(): array
    {
        if (self::$options !== null) {
            return self::$options;
        }

        $config = require APP_ROOT . '/config/app.php';
        [$startHour, $startMinute] = array_map('intval', explode(':', $config['business_hours']['start']));
        [$endHour, $endMinute]     = array_map('intval', explode(':', $config['business_hours']['end']));

        $options = [];
        $hour   = $startHour;
        $minute = $startMinute;

        while ($hour < $endHour || ($hour === $endHour && $minute <= $endMinute)) {
            $options[] = sprintf('%02d:%02d', $hour, $minute);
            $minute += 30;
            if ($minute >= 60) {
                $minute -= 60;
                $hour++;
            }
        }

        self::$options = $options;

        return $options;
    }

    public static function isValid(string $time): bool
    {
        return $time === '' || in_array($time, self::timeOptions(), true);
    }
}
