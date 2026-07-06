<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\DayLabelRepositoryInterface;
use App\Repositories\SQLite\DayLabelRepository;

class DayLabelService
{
    // 固定プリセットの表示名（type => 表示名）
    public const PRESET_LABELS = [
        'lunch'   => 'ランチ',
        'obanzai' => 'おばんざい',
    ];

    // 自由入力（特別営業名など）が長すぎると確定シフト表の縦書き列が伸びすぎるため上限を設ける
    private const MAX_CUSTOM_LENGTH = 20;

    private DayLabelRepositoryInterface $labels;

    public function __construct(?DayLabelRepositoryInterface $labels = null)
    {
        $this->labels = $labels ?? new DayLabelRepository();
    }

    // 戻り値: [work_date => [['type','label'], ...]]
    public function getMonthLabels(string $yearMonth): array
    {
        return $this->labels->findForMonth($yearMonth);
    }

    // $formByDate: [work_date => ['lunch' => 任意, 'obanzai' => 任意, 'custom' => string]]
    // lunch/obanzaiは値があれば有効（チェックボックス）、customは自由入力の特別営業名など
    public function saveMonth(array $formByDate): void
    {
        foreach ($formByDate as $workDate => $form) {
            if (!is_array($form)) {
                continue;
            }

            $entries = [];
            if (!empty($form['lunch'])) {
                $entries[] = ['type' => 'lunch', 'label' => self::PRESET_LABELS['lunch']];
            }
            if (!empty($form['obanzai'])) {
                $entries[] = ['type' => 'obanzai', 'label' => self::PRESET_LABELS['obanzai']];
            }

            $custom = mb_substr(trim((string) ($form['custom'] ?? '')), 0, self::MAX_CUSTOM_LENGTH);
            if ($custom !== '') {
                $entries[] = ['type' => 'custom', 'label' => $custom];
            }

            $this->labels->saveForDate((string) $workDate, $entries);
        }
    }
}
