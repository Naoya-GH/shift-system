<?php
declare(strict_types=1);
/** @var string $yearMonth */
/** @var array $weeks */
/** @var array $grid */

use App\Helpers\Calendar;
use App\Helpers\ShiftStatus;

$prevMonth = Calendar::prevMonth($yearMonth);
$nextMonth = Calendar::nextMonth($yearMonth);
?>
<h2>シフト希望提出（<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>）</h2>

<div class="month-nav">
    <a href="/request?month=<?= urlencode($prevMonth) ?>">&laquo; 前の月</a>
    <a href="/request?month=<?= urlencode($nextMonth) ?>">次の月 &raquo;</a>
</div>

<form method="post" action="/request" class="request-form">
    <input type="hidden" name="month" value="<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>">

    <?php foreach ($weeks as $week): ?>
    <div class="calendar-week">
        <?php foreach ($week as $date): ?>
            <?php if ($date === null): ?>
            <div class="calendar-day calendar-day-blank"></div>
            <?php else: ?>
            <?php $entry = $grid[$date] ?? ['status' => '', 'memo' => '']; ?>
            <div class="calendar-day">
                <div class="calendar-date"><?= (int) substr($date, 8, 2) ?></div>
                <div class="status-options">
                    <?php foreach (ShiftStatus::all() as $value => $label): ?>
                    <label class="status-option status-option-<?= $value ?>">
                        <input type="radio"
                               name="entries[<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>][status]"
                               value="<?= $value ?>"
                               <?= $entry['status'] === $value ? 'checked' : '' ?>>
                        <?= $label ?>
                    </label>
                    <?php endforeach; ?>
                </div>
                <input type="text"
                       class="memo-input"
                       name="entries[<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>][memo]"
                       value="<?= htmlspecialchars($entry['memo'], ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="ひとこと">
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-primary btn-large">保存</button>
</form>
