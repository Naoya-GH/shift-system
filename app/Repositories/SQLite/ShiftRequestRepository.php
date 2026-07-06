<?php
declare(strict_types=1);

namespace App\Repositories\SQLite;

use App\Database\Connection;
use App\Models\ShiftRequest;
use App\Repositories\ShiftRequestRepositoryInterface;
use PDO;

class ShiftRequestRepository implements ShiftRequestRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance();
    }

    public function findForUserAndMonth(int $userId, string $yearMonth): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM shift_requests WHERE user_id = :user_id AND month = :month'
        );
        $stmt->execute([
            'user_id' => $userId,
            'month'   => $yearMonth,
        ]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $model = $this->toModel($row);
            $result[$model->workDate][$model->slot] = $model;
        }

        return $result;
    }

    public function findForDate(string $workDate): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM shift_requests WHERE work_date = :work_date');
        $stmt->execute(['work_date' => $workDate]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $model = $this->toModel($row);
            $result[$model->userId][$model->slot] = $model;
        }

        return $result;
    }

    public function upsert(
        int $userId,
        string $workDate,
        string $slot,
        string $status,
        string $startTime,
        string $endTime,
        string $memo
    ): void {
        $month = substr($workDate, 0, 7);

        $stmt = $this->pdo->prepare(<<<'SQL'
            INSERT INTO shift_requests (user_id, month, work_date, slot, status, start_time, end_time, memo)
            VALUES (:user_id, :month, :work_date, :slot, :status, :start_time, :end_time, :memo)
            ON CONFLICT (user_id, work_date, slot)
            DO UPDATE SET
                status     = excluded.status,
                start_time = excluded.start_time,
                end_time   = excluded.end_time,
                memo       = excluded.memo,
                month      = excluded.month
        SQL);

        $stmt->execute([
            'user_id'    => $userId,
            'month'      => $month,
            'work_date'  => $workDate,
            'slot'       => $slot,
            'status'     => $status,
            'start_time' => $startTime,
            'end_time'   => $endTime,
            'memo'       => $memo,
        ]);
    }

    public function deleteForUser(int $userId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM shift_requests WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
    }

    private function toModel(array $row): ShiftRequest
    {
        return new ShiftRequest(
            (int) $row['id'],
            (int) $row['user_id'],
            (string) $row['month'],
            (string) $row['work_date'],
            (string) $row['slot'],
            (string) $row['status'],
            (string) $row['start_time'],
            (string) $row['end_time'],
            (string) $row['memo'],
            (string) $row['created_at']
        );
    }
}
