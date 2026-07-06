<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>権限がありません - シフト管理システム</title>
<link rel="stylesheet" href="/css/app.css?v=<?= filemtime(APP_ROOT . '/public/css/app.css') ?>">
</head>
<body>
<main class="error-page">
    <h1>権限がありません</h1>
    <p>このページを表示する権限がありません。</p>
    <a href="/" class="btn btn-primary">トップに戻る</a>
</main>
</body>
</html>
