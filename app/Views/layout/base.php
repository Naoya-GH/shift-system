<?php
declare(strict_types=1);
/** @var \App\Models\User|null $currentUser */
/** @var string $content */

use App\Helpers\Csrf;
use App\Helpers\Flash;

$flash = Flash::get();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
<title>シフト管理システム</title>
<link rel="stylesheet" href="/css/app.css?v=<?= filemtime(APP_ROOT . '/public/css/app.css') ?>">
</head>
<body>
<header class="app-header">
    <h1 class="app-title">シフト管理システム</h1>
    <?php if ($currentUser): ?>
    <nav class="app-nav">
        <?php if ($currentUser->isOwner()): ?>
        <a href="/owner/shifts">シフト作成</a>
        <a href="/owner/staff">スタッフ管理</a>
        <?php else: ?>
        <a href="/request">シフト希望提出</a>
        <a href="/schedule">確定シフト確認</a>
        <?php endif; ?>
        <a href="/logout.php">ログアウト</a>
    </nav>
    <?php endif; ?>
</header>
<main class="app-main">
<?php if ($flash !== null): ?>
    <p class="flash-message"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?= $content ?>
</main>
<script src="/js/app.js?v=<?= filemtime(APP_ROOT . '/public/js/app.js') ?>"></script>
</body>
</html>
