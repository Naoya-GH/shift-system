<?php
declare(strict_types=1);
/** @var string $yearMonth */
/** @var array $dates */
/** @var array $staffList */
/** @var array $cells */
/** @var array $statusCounts */
/** @var array $dayLabels */

use App\Helpers\Calendar;
use App\Helpers\Csrf;
use App\Helpers\JapaneseHolidays;
use DateTimeImmutable;

$prevMonth     = Calendar::prevMonth($yearMonth);
$nextMonth     = Calendar::nextMonth($yearMonth);
$weekdayLabels = Calendar::weekdayLabels();
?>
<h2 id="calendar-top">シフト作成（<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>）</h2>
<p class="hint-text">日付をタップするとその日の割当欄に移動します。○△はそれぞれの人数です。</p>

<div class="month-nav">
    <a href="/owner/shifts?month=<?= urlencode($prevMonth) ?>">&laquo; 前の月</a>
    <a href="/owner/shifts?month=<?= urlencode($nextMonth) ?>">次の月 &raquo;</a>
</div>

<p><a href="/owner/shifts/print?month=<?= urlencode($yearMonth) ?>" target="_blank" rel="noopener">確定シフト表を印刷用ページで開く &raquo;</a></p>

<div class="calendar-weekdays">
    <?php foreach ($weekdayLabels as $i => $label): ?>
    <span class="<?= $i === 0 ? 'weekday-sun' : ($i === 6 ? 'weekday-sat' : '') ?>"><?= $label ?></span>
    <?php endforeach; ?>
</div>

<?php foreach (Calendar::weeksGrid($yearMonth) as $week): ?>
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
            $okCount     = $statusCounts[$date]['ok'] ?? 0;
            $maybeCount  = $statusCounts[$date]['maybe'] ?? 0;
        ?>
        <a href="#day-<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>" class="calendar-day overview-day <?= $dayClass ?>">
            <span class="calendar-date <?= $dateClass ?>"><?= (int) substr($date, 8, 2) ?></span>
            <?php if ($holidayName !== null): ?>
            <span class="holiday-name"><?= htmlspecialchars($holidayName, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
            <?php if ($okCount === 0 && $maybeCount === 0): ?>
            <span class="ok-count">-</span>
            <?php else: ?>
            <?php if ($okCount > 0): ?>
            <span class="ok-count">○<?= $okCount ?></span>
            <?php endif; ?>
            <?php if ($maybeCount > 0): ?>
            <span class="maybe-count">△<?= $maybeCount ?></span>
            <?php endif; ?>
            <?php endif; ?>
        </a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<form method="post" action="/owner/shifts" class="owner-shift-form">
    <?= Csrf::field() ?>
    <input type="hidden" name="month" value="<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>">

    <?php foreach ($dates as $date): ?>
    <?php
        $weekday     = (int) (new DateTimeImmutable($date))->format('w');
        $holidayName = JapaneseHolidays::label($date);
        $isSunday    = $weekday === 0 || $holidayName !== null;
        $isSaturday  = $weekday === 6 && $holidayName === null;
        $cardClass   = $isSunday ? 'is-sunday-card' : ($isSaturday ? 'is-saturday-card' : '');
    ?>
    <div class="day-card <?= $cardClass ?>" id="day-<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">
        <div class="day-card-header">
            <span class="day-card-date"><?= (int) substr($date, 8, 2) ?>（<?= $weekdayLabels[$weekday] ?>）</span>
            <?php if ($holidayName !== null): ?>
            <span class="holiday-name-inline"><?= htmlspecialchars($holidayName, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
            <?php
                $todaysLabels = $dayLabels[$date] ?? [];
                $hasLunch     = false;
                $hasObanzai   = false;
                $customLabel  = '';
                foreach ($todaysLabels as $entry) {
                    if ($entry['type'] === 'lunch') {
                        $hasLunch = true;
                    } elseif ($entry['type'] === 'obanzai') {
                        $hasObanzai = true;
                    } elseif ($entry['type'] === 'custom') {
                        $customLabel = $entry['label'];
                    }
                }
                $dateAttr = htmlspecialchars($date, ENT_QUOTES, 'UTF-8');
            ?>
            <details class="day-label-editor">
                <summary>
                    この日の予定 ▽
                    <?php if ($hasLunch): ?>
                    <span class="day-event-label day-event-lunch">ランチ</span>
                    <?php endif; ?>
                    <?php if ($hasObanzai): ?>
                    <span class="day-event-label day-event-obanzai">おばんざい</span>
                    <?php endif; ?>
                    <?php if ($customLabel !== ''): ?>
                    <span class="day-event-label day-event-custom"><?= htmlspecialchars($customLabel, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </summary>
                <div class="day-label-chips">
                    <label class="day-label-chip day-label-chip-lunch">
                        <input type="checkbox" name="dayLabel[<?= $dateAttr ?>][lunch]" value="1" <?= $hasLunch ? 'checked' : '' ?>>
                        ランチ
                    </label>
                    <label class="day-label-chip day-label-chip-obanzai">
                        <input type="checkbox" name="dayLabel[<?= $dateAttr ?>][obanzai]" value="1" <?= $hasObanzai ? 'checked' : '' ?>>
                        おばんざい
                    </label>
                </div>
                <input type="text"
                       class="day-label-custom-input"
                       name="dayLabel[<?= $dateAttr ?>][custom]"
                       value="<?= htmlspecialchars($customLabel, ENT_QUOTES, 'UTF-8') ?>"
                       maxlength="20"
                       placeholder="特別営業名など（任意）">
            </details>
        </div>
        <?php
            $visibleStaff = array_filter(
                $staffList,
                static function ($user) use ($cells, $date) {
                    $cell = $cells[$date][$user->id] ?? ['assigned' => false, 'requests' => []];

                    return $cell['requests'] !== [] || $cell['assigned'];
                }
            );
        ?>
        <?php if ($visibleStaff === []): ?>
        <p class="hint-text day-card-empty">希望を提出したスタッフがいません。</p>
        <?php else: ?>
        <ul class="day-card-list">
            <?php foreach ($visibleStaff as $user): ?>
            <?php $cell = $cells[$date][$user->id] ?? ['assigned' => false, 'confirmed' => false, 'requests' => []]; ?>
            <li class="staff-row <?= $cell['confirmed'] ? 'is-confirmed' : '' ?>">
                <label class="staff-row-checkbox">
                    <input type="checkbox" name="assigned[<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>][]" value="<?= $user->id ?>" <?= $cell['assigned'] ? 'checked' : '' ?>>
                    <span class="staff-row-name"><?= htmlspecialchars($user->displayName, ENT_QUOTES, 'UTF-8') ?></span>
                </label>
                <div class="staff-row-detail">
                    <?php if ($cell['requests'] === []): ?>
                    <span class="status-badge status-badge-none">未提出</span>
                    <?php else: ?>
                    <?php foreach ($cell['requests'] as $request): ?>
                    <span class="request-line">
                        <?php if ($request['slotLabel'] !== ''): ?>
                        <span class="slot-label"><?= htmlspecialchars($request['slotLabel'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <span class="status-badge status-badge-<?= $request['status'] ?>"><?= $request['label'] ?></span>
                        <?php if ($request['timeText'] !== ''): ?>
                        <span class="time-text"><?= htmlspecialchars($request['timeText'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <?php if ($request['memo'] !== ''): ?>
                        <span class="memo-text"><?= htmlspecialchars($request['memo'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </span>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>

    <div class="form-actions form-actions-sticky">
        <a href="#calendar-top" class="btn btn-secondary back-to-top">▲ カレンダー</a>
        <button type="submit" formaction="/owner/shifts" class="btn btn-secondary">保存</button>
        <button type="submit" formaction="/owner/shifts/confirm" class="btn btn-primary">シフト確定</button>
    </div>
</form>
