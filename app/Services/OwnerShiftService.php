<?php
declare(strict_types=1);

namespace App\Services;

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

    // 指定日について、全スタッフの [user, request, assigned, confirmed] をまとめて返す
    public function getDayView(string $workDate): array
    {
        $requestsByUser = $this->requests->findForDate($workDate);
        $shiftsByUser   = $this->shifts->findForDate($workDate);

        $rows = [];
        foreach ($this->users->all() as $user) {
            if ($user->isOwner()) {
                continue;
            }

            $shift = $shiftsByUser[$user->id] ?? null;
            $rows[] = [
                'user'      => $user,
                'request'   => $requestsByUser[$user->id] ?? null,
                'assigned'  => $shift !== null,
                'confirmed' => $shift?->confirmed ?? false,
            ];
        }

        return $rows;
    }

    // $assignedUserIds: 割り当てるスタッフの user_id 配列
    public function saveDay(string $workDate, array $assignedUserIds, bool $confirm): void
    {
        $this->shifts->saveForDate($workDate, $assignedUserIds, $confirm);
    }
}
