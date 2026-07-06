<?php
declare(strict_types=1);

namespace App\Repositories;

interface DayLabelRepositoryInterface
{
    // 指定月分のラベルを返す。戻り値: [work_date => [['type','label'], ...]]
    public function findForMonth(string $yearMonth): array;

    // 指定日のラベルを一括で置き換える（既存は削除してから登録し直す）
    // $labels: [['type' => 'lunch'|'obanzai'|'custom', 'label' => string], ...]
    public function saveForDate(string $workDate, array $labels): void;
}
