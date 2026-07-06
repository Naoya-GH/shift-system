<?php
declare(strict_types=1);

namespace App\Repositories\SQLite;

use App\Database\Connection;
use App\Models\Shift;
use App\Repositories\ShiftRepositoryInterface;
use PDO;

class ShiftRepository implements ShiftRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance();
    }

    public function findForUserAndMonth(int $userId, string $yearMonth): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM shifts WHERE user_id = :user_id AND work_date LIKE :month"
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
        $stmt = $this->pdo->prepare('SELECT * FROM shifts WHERE work_date = :work_date');
        $stmt->execute(['work_date' => $workDate]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $model = $this->toModel($row);
            $result[$model->userId] = $model;
        }

        return $result;
    }

    public function saveForDate(string $workDate, array $userIds, bool $confirmed): void
    {
        $this->pdo->beginTransaction();

        try {
            if ($userIds === []) {
                $delete = $this->pdo->prepare('DELETE FROM shifts WHERE work_date = :work_date');
                $delete->execute(['work_date' => $workDate]);
            } else {
                $placeholders = implode(',', array_fill(0, count($userIds), '?'));
                $delete = $this->pdo->prepare(
                    "DELETE FROM shifts WHERE work_date = ? AND user_id NOT IN ($placeholders)"
                );
                $delete->execute(array_merge([$workDate], $userIds));
            }

            $upsert = $this->pdo->prepare(<<<'SQL'
                INSERT INTO shifts (user_id, work_date, confirmed)
                VALUES (:user_id, :work_date, :confirmed)
                ON CONFLICT (user_id, work_date)
                DO UPDATE SET confirmed = excluded.confirmed
            SQL);

            foreach ($userIds as $userId) {
                $upsert->execute([
                    'user_id'   => $userId,
                    'work_date' => $workDate,
                    'confirmed' => $confirmed ? 1 : 0,
                ]);
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function deleteForUser(int $userId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM shifts WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
    }

    private function toModel(array $row): Shift
    {
        return new Shift(
            (int) $row['id'],
            (int) $row['user_id'],
            (string) $row['work_date'],
            ((int) $row['confirmed']) === 1,
            (string) $row['created_at']
        );
    }
}
