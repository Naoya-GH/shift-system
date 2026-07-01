<?php
declare(strict_types=1);

namespace App\Services;

use App\Helpers\Calendar;
use App\Repositories\SQLite\ShiftRepository;
use App\Repositories\ShiftRepositoryInterface;

class StaffScheduleService
{
    private ShiftRepositoryInterface $shifts;

    public function __construct(?ShiftRepositoryInterface $shifts = null)
    {
        $this->shifts = $shifts ?? new ShiftRepository();
    }

    // 月の全日付を、確定シフト（confirmed のみ）の出勤/休みとあわせて返す
    // 戻り値: ['2026-07-01' => true(出勤) | false(休み), ...]
    public function getMonthSchedule(int $userId, string $yearMonth): array
    {
        $shiftsByDate = $this->shifts->findForUserAndMonth($userId, $yearMonth);

        $schedule = [];
        foreach (Calendar::daysInMonth($yearMonth) as $date) {
            $shift = $shiftsByDate[$date] ?? null;
            $schedule[$date] = $shift !== null && $shift->confirmed;
        }

        return $schedule;
    }
}
