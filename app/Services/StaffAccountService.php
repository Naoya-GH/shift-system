<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\SQLite\UserRepository;
use App\Repositories\UserRepositoryInterface;
use InvalidArgumentException;

class StaffAccountService
{
    private UserRepositoryInterface $users;

    public function __construct(?UserRepositoryInterface $users = null)
    {
        $this->users = $users ?? new UserRepository();
    }

    public function listAll(): array
    {
        return $this->users->all();
    }

    public function createStaff(string $name, string $role, string $plainPassword): User
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('氏名を入力してください。');
        }
        if (!in_array($role, ['owner', 'staff'], true)) {
            throw new InvalidArgumentException('権限の指定が正しくありません。');
        }
        if (strlen($plainPassword) < 4) {
            throw new InvalidArgumentException('パスワードは4文字以上で入力してください。');
        }
        if ($this->users->findByName($name) !== null) {
            throw new InvalidArgumentException('同じ名前のアカウントが既に存在します。');
        }

        return $this->users->create($name, $role, password_hash($plainPassword, PASSWORD_DEFAULT));
    }
}
