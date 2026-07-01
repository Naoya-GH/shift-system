<?php
declare(strict_types=1);

namespace App\Services;

use App\Helpers\Calendar;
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

    // 月の全日付を、既存の希望（あれば）とあわせて返す
    // 戻り値: ['2026-07-01' => ['status' => 'ok', 'memo' => '...'], ...]（未提出日は status が空文字）
    public function getMonthGrid(int $userId, string $yearMonth): array
    {
        $existing = $this->requests->findForUserAndMonth($userId, $yearMonth);

        $grid = [];
        foreach (Calendar::daysInMonth($yearMonth) as $date) {
            $request = $existing[$date] ?? null;
            $grid[$date] = [
                'status' => $request?->status ?? '',
                'memo'   => $request?->memo ?? '',
            ];
        }

        return $grid;
    }

    // $entries: ['2026-07-01' => ['status' => 'ok', 'memo' => '...'], ...]
    // status が有効な値の日のみ保存する（未選択の日はスキップ）
    public function saveMonth(int $userId, array $entries): void
    {
        foreach ($entries as $workDate => $entry) {
            $status = (string) ($entry['status'] ?? '');
            if (!ShiftStatus::isValid($status)) {
                continue;
            }

            $memo = trim((string) ($entry['memo'] ?? ''));
            $this->requests->upsert($userId, $workDate, $status, $memo);
        }
    }
}
