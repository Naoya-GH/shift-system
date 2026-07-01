<?php
declare(strict_types=1);

namespace App\Models;

use App\Helpers\ShiftStatus;

class ShiftRequest
{
    public int $id;
    public int $userId;
    public string $workDate;
    public string $status;
    public string $memo;
    public string $createdAt;

    public function __construct(int $id, int $userId, string $workDate, string $status, string $memo, string $createdAt)
    {
        $this->id        = $id;
        $this->userId    = $userId;
        $this->workDate  = $workDate;
        $this->status    = $status;
        $this->memo      = $memo;
        $this->createdAt = $createdAt;
    }

    public function statusLabel(): string
    {
        return ShiftStatus::label($this->status);
    }
}
