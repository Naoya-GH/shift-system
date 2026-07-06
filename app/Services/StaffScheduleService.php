<?php
declare(strict_types=1);

namespace App\Services;

use App\Helpers\Calendar;
use App\Helpers\ShiftSlots;
use App\Repositories\SQLite\ShiftRepository;
use App\Repositories\SQLite\ShiftRequestRepository;
use App\Repositories\SQLite\UserRepository;
use App\Repositories\ShiftRepositoryInterface;
use App\Repositories\ShiftRequestRepositoryInterface;
use App\Repositories\UserRepositoryInterface;

class StaffScheduleService
{
    private ShiftRepositoryInterface $shifts;
    private ShiftRequestRepositoryInterface $requests;
    private UserRepositoryInterface $users;

    public function __construct(
        ?ShiftRepositoryInterface $shifts = null,
        ?ShiftRequestRepositoryInterface $requests = null,
        ?UserRepositoryInterface $users = null
    ) {
        $this->shifts   = $shifts ?? new ShiftRepository();
        $this->requests = $requests ?? new ShiftRequestRepository();
        $this->users    = $users ?? new UserRepository();
    }

    // 月の全日付を、確定シフト（confirmed のみ）の出勤/休みと出勤時間とあわせて返す
    // 戻り値: ['2026-07-01' => ['working' => true, 'timeText' => '16:30〜23:00'], ...]
    // 出勤時間は、対応する希望に時間指定があった場合のみ入る（なければ空文字）
    public function getMonthSchedule(int $userId, string $yearMonth): array
    {
        $shiftsByDate   = $this->shifts->findForUserAndMonth($userId, $yearMonth);
        $requestsByDate = $this->requests->findForUserAndMonth($userId, $yearMonth);

        $schedule = [];
        foreach (Calendar::daysInMonth($yearMonth) as $date) {
            $shift   = $shiftsByDate[$date] ?? null;
            $working = $shift !== null && $shift->confirmed;

            $timeText = '';
            if ($working) {
                foreach (ShiftSlots::keys() as $slotKey) {
                    $request = ($requestsByDate[$date] ?? [])[$slotKey] ?? null;
                    if ($request !== null && ($request->startTime !== '' || $request->endTime !== '')) {
                        $timeText = $request->startTime . '〜' . $request->endTime;
                        break;
                    }
                }
            }

            $schedule[$date] = ['working' => $working, 'timeText' => $timeText];
        }

        return $schedule;
    }

    // 店全体の確定シフトを、日付ごとの出勤者名一覧として返す（オーナーは含めない）
    // 戻り値: ['2026-07-01' => ['田中', '佐藤'], ...]（誰もいない日は空配列）
    public function getMonthOverview(string $yearMonth): array
    {
        $staffList = array_values(array_filter(
            $this->users->all(),
            static fn ($user) => !$user->isOwner()
        ));

        $overview = [];
        foreach (Calendar::daysInMonth($yearMonth) as $date) {
            $shiftsByUser = $this->shifts->findForDate($date);

            $names = [];
            foreach ($staffList as $user) {
                $shift = $shiftsByUser[$user->id] ?? null;
                if ($shift !== null && $shift->confirmed) {
                    $names[] = $user->displayName;
                }
            }

            $overview[$date] = $names;
        }

        return $overview;
    }
}
