<?php
declare(strict_types=1);
/** @var string $yearMonth */
/** @var array $weeks */
/** @var array $grid */

use App\Helpers\BusinessHours;
use App\Helpers\Calendar;
use App\Helpers\Csrf;
use App\Helpers\JapaneseHolidays;
use App\Helpers\ShiftSlots;
use App\Helpers\ShiftStatus;

$prevMonth = Calendar::prevMonth($yearMonth);
$nextMonth = Calendar::nextMonth($yearMonth);
$slotKeys  = ShiftSlots::keys();
?>
<h2>シフト希望提出（<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>）</h2>
<p class="hint-text">日付をタップすると希望を入力できます。締切までは何度でも変更できます。</p>

<div class="month-nav">
    <a href="/request?month=<?= urlencode($prevMonth) ?>">&laquo; 前の月</a>
    <a href="/request?month=<?= urlencode($nextMonth) ?>">次の月 &raquo;</a>
</div>

<form method="post" action="/request" class="request-form" data-month="<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="month" value="<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>">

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
                $dayClass    = $isSunday ? 'day-holiday-bg' : ($isSaturday ? 'day-saturday-bg' : '');
                $dateClass   = $isSunday ? 'is-sunday' : ($isSaturday ? 'is-saturday' : '');
            ?>
            <details class="calendar-day day-editor <?= $dayClass ?>">
                <summary>
                    <span class="calendar-date <?= $dateClass ?>"><?= (int) substr($date, 8, 2) ?></span>
                    <?php if ($holidayName !== null): ?>
                    <span class="holiday-name"><?= htmlspecialchars($holidayName, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                    <span class="day-summary">
                        <?php foreach ($slotKeys as $slotKey): ?>
                        <?php $summaryEntry = $grid[$date][$slotKey] ?? ['status' => '', 'startTime' => '', 'endTime' => '']; ?>
                        <?php if ($summaryEntry['status'] !== ''): ?>
                        <span class="status-badge status-badge-<?= $summaryEntry['status'] ?>"><?= ShiftStatus::label($summaryEntry['status']) ?></span>
                        <?php if ($summaryEntry['startTime'] !== '' || $summaryEntry['endTime'] !== ''): ?>
                        <span class="time-text"><?= htmlspecialchars($summaryEntry['startTime'], ENT_QUOTES, 'UTF-8') ?>〜<?= htmlspecialchars($summaryEntry['endTime'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </span>
                </summary>

                <?php foreach ($slotKeys as $slotKey): ?>
                <?php $entry = $grid[$date][$slotKey] ?? ['status' => '', 'startTime' => '', 'endTime' => '', 'memo' => '']; ?>
                <?php $fieldSlot = ShiftSlots::toFieldKey($slotKey); ?>
                <?php $namePrefix = 'entries[' . htmlspecialchars($date, ENT_QUOTES, 'UTF-8') . '][' . htmlspecialchars($fieldSlot, ENT_QUOTES, 'UTF-8') . ']'; ?>
                <div class="slot-editor">
                    <?php if ($slotKey !== ''): ?>
                    <div class="slot-name"><?= htmlspecialchars(ShiftSlots::label($slotKey), ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <div class="status-options">
                        <?php foreach (ShiftStatus::all() as $value => $label): ?>
                        <label class="status-option status-option-<?= $value ?>">
                            <input type="radio"
                                   name="<?= $namePrefix ?>[status]"
                                   value="<?= $value ?>"
                                   <?= $entry['status'] === $value ? 'checked' : '' ?>>
                            <?= $label ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="time-range">
                        <label>
                            出勤
                            <select name="<?= $namePrefix ?>[startTime]">
                                <option value="">--:--</option>
                                <?php foreach (BusinessHours::timeOptions() as $time): ?>
                                <option value="<?= $time ?>" <?= $entry['startTime'] === $time ? 'selected' : '' ?>><?= $time ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            退勤
                            <select name="<?= $namePrefix ?>[endTime]">
                                <option value="">--:--</option>
                                <?php foreach (BusinessHours::timeOptions() as $time): ?>
                                <option value="<?= $time ?>" <?= $entry['endTime'] === $time ? 'selected' : '' ?>><?= $time ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <input type="text"
                           class="memo-input"
                           name="<?= $namePrefix ?>[memo]"
                           value="<?= htmlspecialchars($entry['memo'], ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="ひとこと（任意）">
                </div>
                <?php endforeach; ?>
            </details>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-primary btn-large">提出</button>
</form>
