<?php
declare(strict_types=1);

namespace App\Repositories\SQLite;

use App\Repositories\DayLabelRepositoryInterface;
use App\Database\Connection;
use PDO;

class DayLabelRepository implements DayLabelRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance();
    }

    public function findForMonth(string $yearMonth): array
    {
        $stmt = $this->pdo->prepare('SELECT work_date, type, label FROM day_labels WHERE work_date LIKE :month');
        $stmt->execute(['month' => $yearMonth . '-%']);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[(string) $row['work_date']][] = [
                'type'  => (string) $row['type'],
                'label' => (string) $row['label'],
            ];
        }

        return $result;
    }

    public function saveForDate(string $workDate, array $labels): void
    {
        $this->pdo->beginTransaction();

        try {
            $delete = $this->pdo->prepare('DELETE FROM day_labels WHERE work_date = :work_date');
            $delete->execute(['work_date' => $workDate]);

            $insert = $this->pdo->prepare(
                'INSERT INTO day_labels (work_date, type, label) VALUES (:work_date, :type, :label)'
            );

            foreach ($labels as $entry) {
                $insert->execute([
                    'work_date' => $workDate,
                    'type'      => $entry['type'],
                    'label'     => $entry['label'],
                ]);
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
