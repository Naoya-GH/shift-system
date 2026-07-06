<?php
declare(strict_types=1);

namespace App\Repositories;

interface ShiftRequestRepositoryInterface
{
    // 指定スタッフの指定月分（'YYYY-MM'）の希望を返す
    // 戻り値: [work_date => [slot => ShiftRequest]]（slot は区分未設定時は ''）
    public function findForUserAndMonth(int $userId, string $yearMonth): array;

    // 指定日について、希望を出している全スタッフ分の希望を返す
    // 戻り値: [user_id => [slot => ShiftRequest]]
    public function findForDate(string $workDate): array;

    // 同一スタッフ・同一日・同一区分の希望は上書き保存する
    public function upsert(
        int $userId,
        string $workDate,
        string $slot,
        string $status,
        string $startTime,
        string $endTime,
        string $memo
    ): void;

    // 指定スタッフの希望を全て削除する（スタッフアカウント削除時に使う）
    public function deleteForUser(int $userId): void;
}
