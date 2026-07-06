<?php
declare(strict_types=1);

// 初回セットアップ用スクリプト。
// - テーブルを作成する（未作成の場合のみ）
// - 最初のオーナーアカウントを1件だけ作成する
// CLIでもブラウザ経由でも実行できるが、オーナーが既に存在する場合は何もしない（多重実行しても安全）。

require __DIR__ . '/../app/bootstrap.php';

use App\Database\Connection;
use App\Database\Migrator;
use App\Repositories\SQLite\UserRepository;

$pdo = Connection::getInstance();
Migrator::run($pdo);

$users = new UserRepository();
$ownerExists = array_reduce($users->all(), fn (bool $carry, $u) => $carry || $u->isOwner(), false);

if ($ownerExists) {
    $message = 'オーナーアカウントは既に登録されています。セットアップは不要です。';
    if (PHP_SAPI === 'cli') {
        fwrite(STDOUT, $message . PHP_EOL);
    } else {
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    }
    exit;
}

if (PHP_SAPI === 'cli') {
    fwrite(STDOUT, 'オーナーの氏名を入力してください: ');
    $name = trim((string) fgets(STDIN));
    fwrite(STDOUT, 'オーナーのパスワードを入力してください: ');
    $password = trim((string) fgets(STDIN));

    if ($name === '' || strlen($password) < 4) {
        fwrite(STDERR, '氏名と4文字以上のパスワードが必要です。' . PHP_EOL);
        exit(1);
    }

    $users->create($name, $name, 'owner', password_hash($password, PASSWORD_DEFAULT));
    fwrite(STDOUT, 'オーナーアカウントを作成しました。' . PHP_EOL);
    exit;
}

// ブラウザ経由: config/app.php の setup_key を設定している場合のみ有効にする。
// ドキュメントルートの設定を誤って公開してしまった場合でも、キー未設定なら常に拒否する。
$appConfig = require __DIR__ . '/../config/app.php';
$setupKey  = (string) ($appConfig['setup_key'] ?? '');

if ($setupKey === '') {
    http_response_code(403);
    echo 'ブラウザ経由のセットアップは無効になっています。CLIで実行するか、config/app.php に setup_key を設定してください。';
    exit;
}

$providedKey = (string) ($_GET['key'] ?? $_POST['key'] ?? '');
if (!hash_equals($setupKey, $providedKey)) {
    http_response_code(403);
    echo 'キーが正しくありません。';
    exit;
}

// ブラウザ経由: 初回のみ入力フォームを表示し、送信されたらオーナーを作成する
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim((string) ($_POST['name'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || strlen($password) < 4) {
        $error = '氏名と4文字以上のパスワードを入力してください。';
    } else {
        $users->create($name, $name, 'owner', password_hash($password, PASSWORD_DEFAULT));
        echo 'オーナーアカウントを作成しました。ログイン画面から利用を開始してください。';
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>初回セットアップ - シフト管理システム</title>
</head>
<body>
<h1>初回セットアップ：オーナーアカウント作成</h1>
<?php if ($error !== null): ?>
<p style="color:red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="key" value="<?= htmlspecialchars($providedKey, ENT_QUOTES, 'UTF-8') ?>">
    <p><label>氏名 <input type="text" name="name" required></label></p>
    <p><label>パスワード <input type="password" name="password" required minlength="4"></label></p>
    <p><button type="submit">作成</button></p>
</form>
<p>このフォームはオーナーアカウントが存在しない間だけ表示されます。作成後は自動的に無効になります。</p>
</body>
</html>
