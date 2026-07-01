<?php
declare(strict_types=1);
/** @var string $workDate */
/** @var array $rows */

use App\Helpers\ShiftStatus;
use DateTimeImmutable;

$current  = new DateTimeImmutable($workDate);
$prevDate = $current->modify('-1 day')->format('Y-m-d');
$nextDate = $current->modify('+1 day')->format('Y-m-d');
$weekdays = ['日', '月', '火', '水', '木', '金', '土'];
$label    = $current->format('n/j') . '（' . $weekdays[(int) $current->format('w')] . '）';
?>
<h2>シフト作成（<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>）</h2>

<div class="day-nav">
    <a href="/owner/shifts?date=<?= urlencode($prevDate) ?>">&laquo; 前の日</a>
    <form method="get" action="/owner/shifts" class="date-jump">
        <input type="date" name="date" value="<?= htmlspecialchars($workDate, ENT_QUOTES, 'UTF-8') ?>" onchange="this.form.submit()">
    </form>
    <a href="/owner/shifts?date=<?= urlencode($nextDate) ?>">次の日 &raquo;</a>
</div>

<form method="post" action="/owner/shifts" class="owner-shift-form">
    <input type="hidden" name="date" value="<?= htmlspecialchars($workDate, ENT_QUOTES, 'UTF-8') ?>">

    <table class="staff-table">
        <thead>
        <tr>
            <th>スタッフ</th>
            <th>希望</th>
            <th>割当</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
        <?php
            $user    = $row['user'];
            $request = $row['request'];
        ?>
        <tr>
            <td><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <?php if ($request !== null): ?>
                <span class="status-badge status-badge-<?= $request->status ?>"><?= ShiftStatus::label($request->status) ?></span>
                <?php if ($request->memo !== ''): ?>
                <span class="memo-text"><?= htmlspecialchars($request->memo, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
                <?php else: ?>
                <span class="status-badge status-badge-none">未提出</span>
                <?php endif; ?>
            </td>
            <td>
                <label class="assign-toggle">
                    <input type="checkbox" name="assigned[]" value="<?= $user->id ?>" <?= $row['assigned'] ? 'checked' : '' ?>>
                    出勤させる
                </label>
                <?php if ($row['confirmed']): ?>
                <span class="confirmed-badge">確定済み</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="form-actions">
        <button type="submit" formaction="/owner/shifts" class="btn btn-secondary">保存</button>
        <button type="submit" formaction="/owner/shifts/confirm" class="btn btn-primary">シフト確定</button>
    </div>
</form>
