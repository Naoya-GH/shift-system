<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ページが見つかりません - シフト管理システム</title>
<link rel="stylesheet" href="/css/app.css?v=<?= filemtime(APP_ROOT . '/public/css/app.css') ?>">
</head>
<body>
<main class="error-page">
    <h1>ページが見つかりません</h1>
    <p>お探しのページは存在しません。</p>
    <a href="/" class="btn btn-primary">トップに戻る</a>
</main>
</body>
</html>
