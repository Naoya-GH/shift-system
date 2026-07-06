<?php
declare(strict_types=1);

// 毎日の自動バックアップ用スクリプト。
// - database/database.sqlite の内容を SQLite の VACUUM INTO で安全にコピーする
//   （ファイルを直接 copy() するより、書き込み中の破損リスクが低い）
// - storage/backup/ に日付付きファイルとして保存する
// - config/app.php の backup_retention_days より古いバックアップは自動的に削除する
//
// 実行方法:
//   CLI（cron）: php database/backup.php
//   ブラウザ（URL起動型cron）: config/app.php の backup_key を設定した上で
//                              database/backup.php?key=設定した文字列 にアクセス
//   （backup_key が空の場合、ブラウザ経由の実行は常に拒否される）

require __DIR__ . '/../app/bootstrap.php';

use App\Database\Connection;

$appConfig = require __DIR__ . '/../config/app.php';

if (PHP_SAPI !== 'cli') {
    $backupKey = (string) ($appConfig['backup_key'] ?? '');
    if ($backupKey === '') {
        http_response_code(403);
        echo 'ブラウザ経由のバックアップ実行は無効になっています。CLI（cron）で実行するか、config/app.php に backup_key を設定してください。';
        exit;
    }

    $providedKey = (string) ($_GET['key'] ?? '');
    if (!hash_equals($backupKey, $providedKey)) {
        http_response_code(403);
        echo 'キーが正しくありません。';
        exit;
    }
}

$retentionDays = (int) ($appConfig['backup_retention_days'] ?? 14);
$backupDir     = APP_ROOT . '/storage/backup';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$backupPath = $backupDir . '/database-' . date('Y-m-d') . '.sqlite';

$pdo = Connection::getInstance();
// 同名ファイルが既にあると VACUUM INTO はエラーになるため、同日2回目以降の実行に備えて消しておく
if (file_exists($backupPath)) {
    unlink($backupPath);
}
$pdo->exec('VACUUM INTO ' . $pdo->quote($backupPath));

// 保持期間より古いバックアップを削除する
$deletedFiles = [];
$cutoff       = strtotime('-' . $retentionDays . ' days');

foreach (glob($backupDir . '/database-*.sqlite') ?: [] as $file) {
    if (!preg_match('/database-(\d{4}-\d{2}-\d{2})\.sqlite$/', basename($file), $matches)) {
        continue;
    }
    $fileTime = strtotime($matches[1]);
    if ($fileTime !== false && $fileTime < $cutoff) {
        unlink($file);
        $deletedFiles[] = basename($file);
    }
}

$message = 'バックアップを作成しました: ' . basename($backupPath) . PHP_EOL
    . '削除した古いバックアップ: ' . ($deletedFiles === [] ? 'なし' : implode(', ', $deletedFiles));

if (PHP_SAPI === 'cli') {
    fwrite(STDOUT, $message . PHP_EOL);
} else {
    echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
}
