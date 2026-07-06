<?php
declare(strict_types=1);

namespace App\Services;

use App\Helpers\Calendar;
use App\Helpers\ShiftSlots;
use App\Helpers\ShiftStatus;
use App\Helpers\ShiftTimeSymbol;
use App\Repositories\SQLite\ShiftRepository;
use App\Repositories\SQLite\ShiftRequestRepository;
use App\Repositories\SQLite\UserRepository;
use App\Repositories\ShiftRepositoryInterface;
use App\Repositories\ShiftRequestRepositoryInterface;
use App\Repositories\UserRepositoryInterface;

class OwnerShiftService
{
    private UserRepositoryInterface $users;
    private ShiftRequestRepositoryInterface $requests;
    private ShiftRepositoryInterface $shifts;

    public function __construct(
        ?UserRepositoryInterface $users = null,
        ?ShiftRequestRepositoryInterface $requests = null,
        ?ShiftRepositoryInterface $shifts = null
    ) {
        $this->users    = $users ?? new UserRepository();
        $this->requests = $requests ?? new ShiftRequestRepository();
        $this->shifts   = $shifts ?? new ShiftRepository();
    }

    // 月全体を、日付ごと・スタッフごとの割当と希望明細として返す
    // 戻り値: [
    //   'dates'     => ['2026-07-01', ...],
    //   'staffList' => [User, ...]（オーナーを除く）,
    //   'cells'     => [work_date => [user_id => [
    //       'assigned', 'confirmed',
    //       'requests' => [['slotLabel','status','label','timeText','memo'], ...],
    //   ]]],
    //   'statusCounts' => [work_date => ['ok' => ○と回答した人数, 'maybe' => △と回答した人数]],
    // ]
    public function getMonthView(string $yearMonth): array
    {
        $staffList = array_values(array_filter(
            $this->users->all(),
            static fn ($user) => !$user->isOwner()
        ));

        $dates        = Calendar::daysInMonth($yearMonth);
        $cells        = [];
        $statusCounts = [];

        foreach ($dates as $date) {
            $requestsByUser = $this->requests->findForDate($date);
            $shiftsByUser   = $this->shifts->findForDate($date);
            $statusCounts[$date] = ['ok' => 0, 'maybe' => 0];

            foreach ($staffList as $user) {
                $shift          = $shiftsByUser[$user->id] ?? null;
                $requestsBySlot = $requestsByUser[$user->id] ?? [];

                $requestRows = [];
                $hasStatus   = ['ok' => false, 'maybe' => false];
                foreach (ShiftSlots::keys() as $slotKey) {
                    $request = $requestsBySlot[$slotKey] ?? null;
                    if ($request === null) {
                        continue;
                    }

                    if (isset($hasStatus[$request->status])) {
                        $hasStatus[$request->status] = true;
                    }

                    $timeText = ($request->startTime !== '' || $request->endTime !== '')
                        ? $request->startTime . '〜' . $request->endTime
                        : '';

                    $requestRows[] = [
                        'slotLabel' => ShiftSlots::label($slotKey),
                        'status'    => $request->status,
                        'label'     => ShiftStatus::label($request->status),
                        'timeText'  => $timeText,
                        'memo'      => $request->memo,
                    ];
                }

                if ($hasStatus['ok']) {
                    $statusCounts[$date]['ok']++;
                }
                if ($hasStatus['maybe']) {
                    $statusCounts[$date]['maybe']++;
                }

                $cells[$date][$user->id] = [
                    'assigned'  => $shift !== null,
                    'confirmed' => $shift?->confirmed ?? false,
                    'requests'  => $requestRows,
                ];
            }
        }

        return [
            'dates'        => $dates,
            'staffList'    => $staffList,
            'cells'        => $cells,
            'statusCounts' => $statusCounts,
        ];
    }

    // $assignedUserIds: 割り当てるスタッフの user_id 配列
    public function saveDay(string $workDate, array $assignedUserIds, bool $confirm): void
    {
        $this->shifts->saveForDate($workDate, $assignedUserIds, $confirm);
    }

    // 確定済みシフトのみを対象にした印刷用シートのデータを返す
    // 戻り値: [
    //   'dates'     => ['2026-07-01', ...],
    //   'staffList' => [User, ...]（オーナーを除く）,
    //   'cellText'  => [work_date => [user_id => '◎' | '○'（時間未指定の希望） | '★'（凡例外） | ''（未確定・希望なし）]],
    //   'footnotes' => [['date','userName','timeText'], ...]（★セルの詳細。日付順）
    // ]
    public function getPrintView(string $yearMonth): array
    {
        $staffList = array_values(array_filter(
            $this->users->all(),
            static fn ($user) => !$user->isOwner()
        ));

        $dates     = Calendar::daysInMonth($yearMonth);
        $cellText  = [];
        $footnotes = [];

        foreach ($dates as $date) {
            $shiftsByUser   = $this->shifts->findForDate($date);
            $requestsByUser = $this->requests->findForDate($date);

            foreach ($staffList as $user) {
                $shift = $shiftsByUser[$user->id] ?? null;
                if ($shift === null || !$shift->confirmed) {
                    $cellText[$date][$user->id] = '';
                    continue;
                }

                $request = null;
                foreach (ShiftSlots::keys() as $slotKey) {
                    $candidate = ($requestsByUser[$user->id] ?? [])[$slotKey] ?? null;
                    if ($candidate !== null) {
                        $request = $candidate;
                        break;
                    }
                }

                if ($request === null) {
                    // 希望自体がない出勤指定（おばんざい・ランチ等の昼営業スタッフなど）は空欄のままにする
                    $cellText[$date][$user->id] = '';
                    continue;
                }

                if ($request->startTime === '' && $request->endTime === '') {
                    // 時間未指定の希望は◯/△の記号のみ表示する（夜営業の時間記号とは別扱い）
                    $cellText[$date][$user->id] = ShiftStatus::label($request->status);
                    continue;
                }

                $symbol = ShiftTimeSymbol::symbolFor($request->startTime, $request->endTime);
                if ($symbol !== null) {
                    $cellText[$date][$user->id] = $symbol;
                    continue;
                }

                $cellText[$date][$user->id] = ShiftTimeSymbol::OTHER_SYMBOL;
                $footnotes[] = [
                    'date'     => $date,
                    'userName' => $user->displayName,
                    'timeText' => $request->startTime . '〜' . $request->endTime,
                ];
            }
        }

        return [
            'dates'     => $dates,
            'staffList' => $staffList,
            'cellText'  => $cellText,
            'footnotes' => $footnotes,
        ];
    }
}
