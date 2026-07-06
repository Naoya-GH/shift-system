<?php
declare(strict_types=1);

namespace App\Repositories\SQLite;

use App\Database\Connection;
use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use PDO;

class UserRepository implements UserRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance();
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->toModel($row) : null;
    }

    public function findByName(string $name): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE name = :name');
        $stmt->execute(['name' => $name]);
        $row = $stmt->fetch();

        return $row ? $this->toModel($row) : null;
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM users ORDER BY sort_order ASC, id ASC');
        $rows = $stmt ? $stmt->fetchAll() : [];

        return array_map([$this, 'toModel'], $rows);
    }

    public function create(string $name, string $displayName, string $role, string $hashedPassword): User
    {
        $stmt = $this->pdo->prepare(<<<'SQL'
            INSERT INTO users (name, display_name, role, password, sort_order)
            VALUES (:name, :display_name, :role, :password, (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM users))
        SQL);
        $stmt->execute([
            'name'         => $name,
            'display_name' => $displayName,
            'role'         => $role,
            'password'     => $hashedPassword,
        ]);

        $user = $this->findById((int) $this->pdo->lastInsertId());
        if ($user === null) {
            throw new \RuntimeException('ユーザーの作成に失敗しました。');
        }

        return $user;
    }

    public function swapSortOrder(int $userIdA, int $userIdB): void
    {
        $this->pdo->beginTransaction();

        try {
            $select = $this->pdo->prepare('SELECT sort_order FROM users WHERE id = :id');

            $select->execute(['id' => $userIdA]);
            $orderA = (int) $select->fetchColumn();

            $select->execute(['id' => $userIdB]);
            $orderB = (int) $select->fetchColumn();

            $update = $this->pdo->prepare('UPDATE users SET sort_order = :sort_order WHERE id = :id');
            $update->execute(['sort_order' => $orderB, 'id' => $userIdA]);
            $update->execute(['sort_order' => $orderA, 'id' => $userIdB]);

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function updateNames(int $id, string $name, string $displayName): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET name = :name, display_name = :display_name WHERE id = :id'
        );
        $stmt->execute(['name' => $name, 'display_name' => $displayName, 'id' => $id]);
    }

    private function toModel(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['display_name'],
            (string) $row['role'],
            (string) $row['password'],
            (string) $row['created_at']
        );
    }
}
