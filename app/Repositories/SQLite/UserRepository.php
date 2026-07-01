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
        $stmt = $this->pdo->query('SELECT * FROM users ORDER BY name ASC');
        $rows = $stmt ? $stmt->fetchAll() : [];

        return array_map([$this, 'toModel'], $rows);
    }

    public function create(string $name, string $role, string $hashedPassword): User
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, role, password) VALUES (:name, :role, :password)'
        );
        $stmt->execute([
            'name'     => $name,
            'role'     => $role,
            'password' => $hashedPassword,
        ]);

        $user = $this->findById((int) $this->pdo->lastInsertId());
        if ($user === null) {
            throw new \RuntimeException('ユーザーの作成に失敗しました。');
        }

        return $user;
    }

    private function toModel(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['role'],
            (string) $row['password'],
            (string) $row['created_at']
        );
    }
}
