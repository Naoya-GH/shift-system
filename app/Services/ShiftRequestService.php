<?php
declare(strict_types=1);

namespace App\Services;

use App\Helpers\BusinessHours;
use App\Helpers\Calendar;
use App\Helpers\ShiftSlots;
use App\Helpers\ShiftStatus;
use App\Repositories\SQLite\ShiftRequestRepository;
use App\Repositories\ShiftRequestRepositoryInterface;

class ShiftRequestService
{
    private ShiftRequestRepositoryInterface $requests;

    public function __construct(?ShiftRequestRepositoryInterface $requests = null)
    {
        $this->requests = $requests ?? new ShiftRequestRepository();
    }

    // 月の全日付 × 全区分を、既存の希望（あれば）とあわせて返す
    // 戻り値: ['2026-07-01' => ['区分キー' => ['status','startTime','endTime','memo'], ...], ...]
    // 区分未設定の店舗では区分キーは '' の1つだけになる
    public function getMonthGrid(int $userId, string $yearMonth): array
    {
        $existing = $this->requests->findForUserAndMonth($userId, $yearMonth);

        $grid = [];
        foreach (Calendar::daysInMonth($yearMonth) as $date) {
            foreach (ShiftSlots::keys() as $slot) {
                $request = $existing[$date][$slot] ?? null;
                $grid[$date][$slot] = [
                    'status'    => $request?->status ?? '',
                    'startTime' => $request?->startTime ?? '',
                    'endTime'   => $request?->endTime ?? '',
                    'memo'      => $request?->memo ?? '',
                ];
            }
        }

        return $grid;
    }

    // $entries: ['2026-07-01' => ['区分キー' => ['status','startTime','endTime','memo'], ...], ...]
    // status が無効（未選択）な日/区分はスキップする（＝希望なし。出勤不可を意味する）
    // 出勤・退勤時間は status が ok/maybe のときのみ保存する
    public function saveMonth(int $userId, array $entries): void
    {
        foreach ($entries as $workDate => $slots) {
            if (!is_array($slots)) {
                continue;
            }

            foreach ($slots as $slot => $entry) {
                $slot = (string) $slot;
                if (!ShiftSlots::isValid($slot)) {
                    continue;
                }

                $status = (string) ($entry['status'] ?? '');
                if (!ShiftStatus::isValid($status)) {
                    continue;
                }

                $startTime = (string) ($entry['startTime'] ?? '');
                $endTime   = (string) ($entry['endTime'] ?? '');
                if (!BusinessHours::isValid($startTime)) {
                    $startTime = '';
                }
                if (!BusinessHours::isValid($endTime)) {
                    $endTime = '';
                }

                $memo = trim((string) ($entry['memo'] ?? ''));
                $this->requests->upsert($userId, (string) $workDate, $slot, $status, $startTime, $endTime, $memo);
            }
        }
    }
}
