<?php
declare(strict_types=1);

namespace App\Repositories;

interface ShiftRequestRepositoryInterface
{
    // 指定スタッフの指定月分（'YYYY-MM'）の希望を work_date => ShiftRequest の連想配列で返す
    public function findForUserAndMonth(int $userId, string $yearMonth): array;

    // 指定日について、希望を出している全スタッフ分の ShiftRequest を user_id => ShiftRequest で返す
    public function findForDate(string $workDate): array;

    // 同一スタッフ・同一日の希望は上書き保存する
    public function upsert(int $userId, string $workDate, string $status, string $memo): void;
}
