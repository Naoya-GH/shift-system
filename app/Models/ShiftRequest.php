<?php
declare(strict_types=1);

namespace App\Models;

use App\Helpers\ShiftStatus;

class ShiftRequest
{
    public int $id;
    public int $userId;
    public string $month;
    public string $workDate;
    public string $slot;
    public string $status;
    public string $startTime;
    public string $endTime;
    public string $memo;
    public string $createdAt;

    public function __construct(
        int $id,
        int $userId,
        string $month,
        string $workDate,
        string $slot,
        string $status,
        string $startTime,
        string $endTime,
        string $memo,
        string $createdAt
    ) {
        $this->id        = $id;
        $this->userId    = $userId;
        $this->month     = $month;
        $this->workDate  = $workDate;
        $this->slot      = $slot;
        $this->status    = $status;
        $this->startTime = $startTime;
        $this->endTime   = $endTime;
        $this->memo      = $memo;
        $this->createdAt = $createdAt;
    }

    public function statusLabel(): string
    {
        return ShiftStatus::label($this->status);
    }
}
