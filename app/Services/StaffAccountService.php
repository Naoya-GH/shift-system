<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\SQLite\ShiftRepository;
use App\Repositories\SQLite\ShiftRequestRepository;
use App\Repositories\SQLite\UserRepository;
use App\Repositories\ShiftRepositoryInterface;
use App\Repositories\ShiftRequestRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use InvalidArgumentException;

class StaffAccountService
{
    private UserRepositoryInterface $users;
    private ShiftRequestRepositoryInterface $requests;
    private ShiftRepositoryInterface $shifts;

    public function __construct(
        ?UserRepositoryInterface $users = null,
        ?ShiftRequestRepositoryInterface $requests = null,
        ?ShiftRepositoryInterface $shifts = null
    ) {
        $this->users    = $users ?? new UserRepository();
        $this->requests = $requests ?? new ShiftRequestRepository();
        $this->shifts   = $shifts ?? new ShiftRepository();
    }

    public function listAll(): array
    {
        return $this->users->all();
    }

    // $name: ログインに使う氏名。$displayName: シフト画面等に表示する名前（空なら氏名を使う）
    public function createStaff(string $name, string $displayName, string $role, string $plainPassword): User
    {
        $name        = trim($name);
        $displayName = trim($displayName);

        if ($name === '') {
            throw new InvalidArgumentException('氏名を入力してください。');
        }
        if ($displayName === '') {
            $displayName = $name;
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

        return $this->users->create($name, $displayName, $role, password_hash($plainPassword, PASSWORD_DEFAULT));
    }

    public function moveUp(int $userId): void
    {
        $this->move($userId, -1);
    }

    public function moveDown(int $userId): void
    {
        $this->move($userId, 1);
    }

    private function move(int $userId, int $direction): void
    {
        $ordered = $this->users->all();

        $index = null;
        foreach ($ordered as $i => $user) {
            if ($user->id === $userId) {
                $index = $i;
                break;
            }
        }
        if ($index === null) {
            return;
        }

        $targetIndex = $index + $direction;
        if ($targetIndex < 0 || $targetIndex >= count($ordered)) {
            return;
        }

        $this->users->swapSortOrder($ordered[$index]->id, $ordered[$targetIndex]->id);
    }

    // $currentUserId: 実行者自身は削除できない。最後のオーナーも削除できない
    public function deleteStaff(int $userId, int $currentUserId): void
    {
        if ($userId === $currentUserId) {
            throw new InvalidArgumentException('自分自身のアカウントは削除できません。');
        }

        $target = $this->users->findById($userId);
        if ($target === null) {
            throw new InvalidArgumentException('対象のアカウントが見つかりません。');
        }

        if ($target->isOwner()) {
            $ownerCount = count(array_filter($this->users->all(), static fn ($u) => $u->isOwner()));
            if ($ownerCount <= 1) {
                throw new InvalidArgumentException('最後のオーナーアカウントは削除できません。');
            }
        }

        $this->requests->deleteForUser($userId);
        $this->shifts->deleteForUser($userId);
        $this->users->delete($userId);
    }

    public function renameStaff(int $userId, string $newName, string $newDisplayName): void
    {
        $newName        = trim($newName);
        $newDisplayName = trim($newDisplayName);

        if ($newName === '') {
            throw new InvalidArgumentException('氏名を入力してください。');
        }
        if ($newDisplayName === '') {
            $newDisplayName = $newName;
        }

        $target = $this->users->findById($userId);
        if ($target === null) {
            throw new InvalidArgumentException('対象のアカウントが見つかりません。');
        }

        $existing = $this->users->findByName($newName);
        if ($existing !== null && $existing->id !== $userId) {
            throw new InvalidArgumentException('同じ名前のアカウントが既に存在します。');
        }

        $this->users->updateNames($userId, $newName, $newDisplayName);
    }
}
