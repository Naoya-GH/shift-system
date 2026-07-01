<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findByName(string $name): ?User;

    // 全スタッフ（オーナー含む）を name 昇順で返す
    public function all(): array;

    public function create(string $name, string $role, string $hashedPassword): User;
}
