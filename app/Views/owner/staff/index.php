<?php
declare(strict_types=1);
/** @var array $staffList */
?>
<h2>スタッフ管理</h2>

<table class="staff-table">
    <thead>
    <tr>
        <th>氏名</th>
        <th>権限</th>
        <th>登録日</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($staffList as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= $user->isOwner() ? 'オーナー' : 'スタッフ' ?></td>
        <td><?= htmlspecialchars($user->createdAt, ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>新規スタッフ登録</h3>
<form method="post" action="/owner/staff" class="staff-form">
    <label>
        氏名
        <input type="text" name="name" required>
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
