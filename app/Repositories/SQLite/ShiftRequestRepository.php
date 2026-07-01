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
            "SELECT * FROM shift_requests WHERE user_id = :user_id AND work_date LIKE :month"
        );
        $stmt->execute([
            'user_id' => $userId,
            'month'   => $yearMonth . '-%',
        ]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $model = $this->toModel($row);
            $result[$model->workDate] = $model;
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
            $result[$model->userId] = $model;
        }

        return $result;
    }

    public function upsert(int $userId, string $workDate, string $status, string $memo): void
    {
        $stmt = $this->pdo->prepare(<<<'SQL'
            INSERT INTO shift_requests (user_id, work_date, status, memo)
            VALUES (:user_id, :work_date, :status, :memo)
            ON CONFLICT (user_id, work_date)
            DO UPDATE SET status = excluded.status, memo = excluded.memo
        SQL);

        $stmt->execute([
            'user_id'   => $userId,
            'work_date' => $workDate,
            'status'    => $status,
            'memo'      => $memo,
        ]);
    }

    private function toModel(array $row): ShiftRequest
    {
        return new ShiftRequest(
            (int) $row['id'],
            (int) $row['user_id'],
            (string) $row['work_date'],
            (string) $row['status'],
            (string) $row['memo'],
            (string) $row['created_at']
        );
    }
}
