<?php
declare(strict_types=1);
/** @var array $staffList */
/** @var \App\Models\User|null $currentUser */

use App\Helpers\Csrf;
?>
<h2>スタッフ管理</h2>
<p class="hint-text">並び順はシフト作成画面・確定シフト表の表示順にも反映されます。</p>

<table class="staff-table">
    <thead>
    <tr>
        <th>並び順</th>
        <th>氏名</th>
        <th>表示名</th>
        <th>権限</th>
        <th>登録日</th>
        <th>操作</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($staffList as $index => $user): ?>
    <tr>
        <td class="reorder-cell">
            <form method="post" action="/owner/staff/reorder" class="reorder-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= $user->id ?>">
                <input type="hidden" name="direction" value="up">
                <button type="submit" class="btn-reorder" <?= $index === 0 ? 'disabled' : '' ?>>▲</button>
            </form>
            <form method="post" action="/owner/staff/reorder" class="reorder-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= $user->id ?>">
                <input type="hidden" name="direction" value="down">
                <button type="submit" class="btn-reorder" <?= $index === count($staffList) - 1 ? 'disabled' : '' ?>>▼</button>
            </form>
        </td>
        <td><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($user->displayName, ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= $user->isOwner() ? 'オーナー' : 'スタッフ' ?></td>
        <td><?= htmlspecialchars(substr($user->createdAt, 0, 10), ENT_QUOTES, 'UTF-8') ?></td>
        <td class="actions-cell">
            <form method="post" action="/owner/staff/rename" class="rename-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= $user->id ?>">
                <input type="hidden" name="name">
                <input type="hidden" name="display_name">
                <button type="button" class="btn-action btn-action-rename"
                        onclick="openRenameModal(this.form, '<?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars($user->displayName, ENT_QUOTES, 'UTF-8') ?>')">変更</button>
            </form>
            <?php if ($currentUser !== null && $user->id !== $currentUser->id): ?>
            <form method="post" action="/owner/staff/delete" class="reorder-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= $user->id ?>">
                <button type="button" class="btn-action btn-action-delete"
                        onclick="openConfirmModal(this.form, '<?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?>さんを削除します。よろしいですか？')">削除</button>
            </form>
            <?php else: ?>
            <span class="hint-text">（自分）</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div id="rename-modal" class="modal-overlay" hidden>
    <div class="modal-box">
        <h3>氏名・表示名を変更</h3>
        <label>
            氏名（ログインに使用）
            <input type="text" id="rename-modal-name-input">
        </label>
        <label>
            表示名（シフト画面・確定シフト表に表示）
            <input type="text" id="rename-modal-display-input">
        </label>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeRenameModal()">キャンセル</button>
            <button type="button" class="btn btn-primary" onclick="confirmRenameModal()">変更する</button>
        </div>
    </div>
</div>

<div id="confirm-modal" class="modal-overlay" hidden>
    <div class="modal-box">
        <p id="confirm-modal-message"></p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeConfirmModal()">キャンセル</button>
            <button type="button" class="btn btn-primary" onclick="confirmConfirmModal()">実行する</button>
        </div>
    </div>
</div>

<h3>新規スタッフ登録</h3>
<form method="post" action="/owner/staff" class="staff-form">
    <?= Csrf::field() ?>
    <label>
        氏名（ログインに使用）
        <input type="text" name="name" required>
    </label>
    <label>
        表示名（シフト画面・確定シフト表に表示。空欄なら氏名と同じになります）
        <input type="text" name="display_name">
    </label>
    <label>
        権限
        <select name="role">
            <option value="staff">スタッフ</option>
            <option value="owner">オーナー</option>
        </select>
    </label>
    <label>
        パスワード
        <input type="password" name="password" required minlength="4">
    </label>
    <button type="submit" class="btn btn-primary">登録</button>
</form>
