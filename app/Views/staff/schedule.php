<?php
declare(strict_types=1);
/** @var string $yearMonth */
/** @var array $weeks */
/** @var array $schedule */

use App\Helpers\Calendar;

$prevMonth = Calendar::prevMonth($yearMonth);
$nextMonth = Calendar::nextMonth($yearMonth);
?>
<h2>確定シフト確認（<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>）</h2>

<div class="month-nav">
    <a href="/schedule?month=<?= urlencode($prevMonth) ?>">&laquo; 前の月</a>
    <a href="/schedule?month=<?= urlencode($nextMonth) ?>">次の月 &raquo;</a>
</div>

<?php foreach ($weeks as $week): ?>
<div class="calendar-week">
    <?php foreach ($week as $date): ?>
        <?php if ($date === null): ?>
        <div class="calendar-day calendar-day-blank"></div>
        <?php else: ?>
        <?php $working = $schedule[$date] ?? false; ?>
        <div class="calendar-day <?= $working ? 'day-working' : 'day-off' ?>">
            <div class="calendar-date"><?= (int) substr($date, 8, 2) ?></div>
            <div class="day-label"><?= $working ? '出勤' : '休み' ?></div>
        </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>
