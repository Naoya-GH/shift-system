<?php
declare(strict_types=1);

namespace App\Models;

class Shift
{
    public int $id;
    public int $userId;
    public string $workDate;
    public bool $confirmed;
    public string $createdAt;

    public function __construct(int $id, int $userId, string $workDate, bool $confirmed, string $createdAt)
    {
        $this->id        = $id;
        $this->userId    = $userId;
        $this->workDate  = $workDate;
        $this->confirmed = $confirmed;
        $this->createdAt = $createdAt;
    }
}
