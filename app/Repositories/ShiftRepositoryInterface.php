<?php
declare(strict_types=1);

namespace App\Repositories;

interface ShiftRepositoryInterface
{
    // 指定スタッフの指定月分（'YYYY-MM'）の確定シフトを work_date => Shift の連想配列で返す
    public function findForUserAndMonth(int $userId, string $yearMonth): array;

    // 指定日に割り当てられている全スタッフ分の Shift を user_id => Shift で返す
    public function findForDate(string $workDate): array;

    // 指定日について、$userIds に含まれるスタッフのみを confirmed の状態で割り当て直す（含まれないスタッフの既存行は削除）
    public function saveForDate(string $workDate, array $userIds, bool $confirmed): void;

    // 指定スタッフの確定シフトを全て削除する（スタッフアカウント削除時に使う）
    public function deleteForUser(int $userId): void;
}
