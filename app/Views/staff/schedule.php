<?php
declare(strict_types=1);
/** @var string $yearMonth */
/** @var array $weeks */
/** @var string $tab */
/** @var array|null $schedule */
/** @var array|null $overview */
/** @var array|null $dayLabels */

use App\Helpers\Calendar;
use App\Helpers\JapaneseHolidays;

$prevMonth = Calendar::prevMonth($yearMonth);
$nextMonth = Calendar::nextMonth($yearMonth);
?>
<h2>確定シフト確認（<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>）</h2>

<div class="tab-nav">
    <a href="/schedule?tab=mine&month=<?= urlencode($yearMonth) ?>" class="tab-link <?= $tab === 'mine' ? 'is-active' : '' ?>">自分のシフト</a>
    <a href="/schedule?tab=all&month=<?= urlencode($yearMonth) ?>" class="tab-link <?= $tab === 'all' ? 'is-active' : '' ?>">全員のシフト</a>
</div>

<div class="month-nav">
    <a href="/schedule?tab=<?= $tab ?>&month=<?= urlencode($prevMonth) ?>">&laquo; 前の月</a>
    <a href="/schedule?tab=<?= $tab ?>&month=<?= urlencode($nextMonth) ?>">次の月 &raquo;</a>
</div>

<div class="calendar-weekdays">
    <?php foreach (Calendar::weekdayLabels() as $i => $label): ?>
    <span class="<?= $i === 0 ? 'weekday-sun' : ($i === 6 ? 'weekday-sat' : '') ?>"><?= $label ?></span>
    <?php endforeach; ?>
</div>

<?php foreach ($weeks as $week): ?>
<div class="calendar-week">
    <?php foreach ($week as $columnIndex => $date): ?>
        <?php if ($date === null): ?>
        <div class="calendar-day calendar-day-blank"></div>
        <?php else: ?>
        <?php
            $holidayName = JapaneseHolidays::label($date);
            $isSunday    = $columnIndex === 0 || $holidayName !== null;
            $isSaturday  = $columnIndex === 6 && $holidayName === null;
            $dateClass   = $isSunday ? 'is-sunday' : ($isSaturday ? 'is-saturday' : '');
        ?>
        <?php if ($tab === 'all'): ?>
        <?php
            $names       = $overview[$date] ?? [];
            $eventLabels = $dayLabels[$date] ?? [];
        ?>
        <div class="calendar-day <?= $names !== [] ? 'day-working' : 'day-off' ?>">
            <div class="calendar-date <?= $dateClass ?>"><?= (int) substr($date, 8, 2) ?></div>
            <?php if ($holidayName !== null): ?>
            <div class="holiday-name"><?= htmlspecialchars($holidayName, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <?php foreach ($eventLabels as $eventLabel): ?>
            <span class="day-event-label day-event-<?= htmlspecialchars($eventLabel['type'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($eventLabel['label'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
            <div class="overview-names">
                <?php if ($names === []): ?>
                <span class="day-label">-</span>
                <?php else: ?>
                <?php foreach ($names as $name): ?>
                <span class="overview-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <?php $entry = $schedule[$date] ?? ['working' => false, 'timeText' => '']; ?>
        <div class="calendar-day <?= $entry['working'] ? 'day-working' : 'day-off' ?>">
            <div class="calendar-date <?= $dateClass ?>"><?= (int) substr($date, 8, 2) ?></div>
            <?php if ($holidayName !== null): ?>
            <div class="holiday-name"><?= htmlspecialchars($holidayName, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <div class="day-label"><?= $entry['working'] ? '出勤' : '休み' ?></div>
            <?php if ($entry['working'] && $entry['timeText'] !== ''): ?>
            <div class="day-time-text"><?= htmlspecialchars($entry['timeText'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>
