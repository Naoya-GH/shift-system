<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    // ログイン用の氏名（name）で検索する
    public function findByName(string $name): ?User;

    // 全スタッフ（オーナー含む）を表示順（sort_order）で返す
    public function all(): array;

    public function create(string $name, string $displayName, string $role, string $hashedPassword): User;

    // 2人の表示順（sort_order）を入れ替える
    public function swapSortOrder(int $userIdA, int $userIdB): void;

    public function delete(int $id): void;

    public function updateNames(int $id, string $name, string $displayName): void;
}
