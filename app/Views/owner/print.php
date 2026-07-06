<?php
declare(strict_types=1);
/** @var string $yearMonth */
/** @var array $staffList */
/** @var array $dates */
/** @var array $cellText */
/** @var array $footnotes */
/** @var array $dayLabels */

use App\Helpers\Calendar;
use App\Helpers\ShiftTimeSymbol;
use DateTimeImmutable;

$prevMonth     = Calendar::prevMonth($yearMonth);
$nextMonth     = Calendar::nextMonth($yearMonth);
$weekdayLabels = Calendar::weekdayLabels();
$monthLabel    = (new DateTimeImmutable($yearMonth . '-01'))->format('n') . '月';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>確定シフト表（<?= htmlspecialchars($yearMonth, ENT_QUOTES, 'UTF-8') ?>）</title>
<link rel="stylesheet" href="/css/print.css?v=<?= filemtime(APP_ROOT . '/public/css/print.css') ?>">
</head>
<body>
<div class="no-print print-toolbar">
    <a href="/owner/shifts/print?month=<?= urlencode($prevMonth) ?>">&laquo; 前の月</a>
    <a href="/owner/shifts/print?month=<?= urlencode($nextMonth) ?>">次の月 &raquo;</a>
    <button type="button" onclick="window.print()">印刷する</button>
    <a href="/owner/shifts?month=<?= urlencode($yearMonth) ?>">シフト作成画面に戻る</a>
</div>

<div class="print-scroll">
<table class="print-sheet">
    <thead>
    <tr>
        <th class="corner-cell"><?= htmlspecialchars($monthLabel, ENT_QUOTES, 'UTF-8') ?></th>
        <?php foreach ($dates as $date): ?>
        <th><?= (int) substr($date, 8, 2) ?></th>
        <?php endforeach; ?>
    </tr>
    <tr>
        <th class="corner-cell"></th>
        <?php foreach ($dates as $date): ?>
        <?php $weekday = (int) (new DateTimeImmutable($date))->format('w'); ?>
        <th class="<?= ($weekday === 0 || $weekday === 6) ? 'weekend' : '' ?>"><?= $weekdayLabels[$weekday] ?></th>
        <?php endforeach; ?>
    </tr>
    <tr>
        <th class="corner-cell"></th>
        <?php foreach ($dates as $date): ?>
        <td class="day-label-cell">
            <?php foreach ($dayLabels[$date] ?? [] as $labelEntry): ?>
            <span class="vertical-label vertical-label-<?= htmlspecialchars($labelEntry['type'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($labelEntry['label'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
        </td>
        <?php endforeach; ?>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($staffList as $user): ?>
    <tr>
        <th class="staff-name-cell"><?= htmlspecialchars($user->displayName, ENT_QUOTES, 'UTF-8') ?></th>
        <?php foreach ($dates as $date): ?>
        <td><?= htmlspecialchars($cellText[$date][$user->id] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<div class="print-legend">
    <?php foreach (ShiftTimeSymbol::legend() as $entry): ?>
    <span class="legend-item"><?= htmlspecialchars($entry['symbol'], ENT_QUOTES, 'UTF-8') ?><?= htmlspecialchars($entry['start'], ENT_QUOTES, 'UTF-8') ?>〜<?= htmlspecialchars($entry['end'] === '27:00' ? '3:00' : $entry['end'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endforeach; ?>
    <?php if ($footnotes !== []): ?>
    <span class="legend-item"><?= htmlspecialchars(ShiftTimeSymbol::OTHER_SYMBOL, ENT_QUOTES, 'UTF-8') ?>個別の時間（下記参照）</span>
    <?php endif; ?>
</div>

<?php if ($footnotes !== []): ?>
<div class="print-footnotes">
    <?php foreach ($footnotes as $footnote): ?>
    <?php $day = (new DateTimeImmutable($footnote['date']))->format('n/j'); ?>
    <span class="footnote-item"><?= htmlspecialchars(ShiftTimeSymbol::OTHER_SYMBOL, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($footnote['userName'], ENT_QUOTES, 'UTF-8') ?>：<?= htmlspecialchars($footnote['timeText'], ENT_QUOTES, 'UTF-8') ?></span>
    <?php endforeach; ?>
</div>
<?php endif; ?>
</body>
</html>
