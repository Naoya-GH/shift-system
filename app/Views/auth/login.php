<?php
declare(strict_types=1);
/** @var string|null $error */
/** @var string $name */

use App\Helpers\Csrf;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ログイン - シフト管理システム</title>
<link rel="stylesheet" href="/css/app.css?v=<?= filemtime(APP_ROOT . '/public/css/app.css') ?>">
</head>
<body>
<main class="login-page">
    <h1 class="app-title">シフト管理システム</h1>
    <?php if (!empty($error)): ?>
    <p class="flash-message"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post" action="/login.php" class="login-form">
        <?= Csrf::field() ?>
        <label>
            名前
            <input type="text" name="name" value="<?= htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8') ?>" required autofocus>
        </label>
        <label>
            パスワード
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn btn-primary">ログイン</button>
    </form>
</main>
</body>
</html>
