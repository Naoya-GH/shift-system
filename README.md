# シフト管理システム（Phase1）

個人経営の飲食店向けシフト管理システム。PHP標準機能のみ・SQLiteで動作する。

## セットアップ

1. `php database/setup.php` を実行し、テーブル作成と最初のオーナーアカウント作成を行う。
   - CLIが使えない環境では、`config/app.php` の `setup_key` に十分に長いランダム文字列を設定した上で、
     `database/setup.php?key=設定した文字列` をブラウザで一度だけ開くと同様のフォームが表示される
     （オーナー作成後は自動的に無効化される）。`setup_key` が空のままだと、万一ドキュメントルートの設定を
     誤ってこのファイルが公開されてしまってもブラウザからは常に拒否される。
2. Webサーバーのドキュメントルートを `public/` に設定する（Lolipopではドメイン設定でこのフォルダを指定する）。
3. `public/.htaccess` によりURLは全て `public/index.php` にルーティングされる。

## ルーティング

| メソッド | パス | 内容 | 権限 |
| --- | --- | --- | --- |
| GET/POST | /login.php | ログイン | - |
| GET | /logout.php | ログアウト | 要ログイン |
| GET/POST | /request | シフト希望提出 | staff |
| GET | /schedule | 確定シフト確認 | staff |
| GET/POST | /owner/shifts | シフト作成・確定 | owner |
| GET/POST | /owner/staff | スタッフ管理 | owner |

## ディレクトリ構成

`app/Repositories` にインターフェースを定義し、`app/Repositories/SQLite` に実装を置く。
将来SQLiteからJSONストレージへ切り替える場合は、同じインターフェースを実装した
`app/Repositories/Json/*` を追加し、呼び出し側（Controller/Service）は変更しない。

## 毎日の自動バックアップ

`database/backup.php` を1日1回実行すると、`database/database.sqlite` の内容を
`storage/backup/database-YYYY-MM-DD.sqlite` として保存する。保存期間は
`config/app.php` の `backup_retention_days`（初期値14日）で、それより古いバックアップは
実行のたびに自動削除される。万一データが壊れた場合は、`storage/backup/` の中から
戻したい日付のファイルを `database/database.sqlite` に上書きコピーすればよい
（アプリを停止した状態で行うこと）。

### 設定手順（初心者向け）

#### ロリポップのCron機能を使う場合（推奨）

1. ロリポップ！FTPまたはユーザー専用ページにログインする。
2. 「サーバーの管理・設定」→「Cron設定」を開く。
3. 「Cronの設定を追加する」から、以下の内容で登録する。
   - 実行時間: 例）毎日 4時0分（お店の営業が終わっている時間帯がおすすめ）
   - 実行するプログラム: `php /home/ユーザー名/ドメイン名/database/backup.php`
     （実際のパスはロリポップのサーバー管理画面で確認できる、アプリを設置したディレクトリまでの絶対パス）
4. 保存すると、毎日自動的にバックアップが作成されるようになる。
5. 数日待ってから `storage/backup/` フォルダをFTPで確認し、日付付きのファイルが増えているか確認する。

#### CLI（コマンドライン）でcronを直接設定する場合

サーバーにSSH接続できる場合は、`crontab -e` で以下の1行を追加する。

```
0 4 * * * php /home/ユーザー名/ドメイン名/database/backup.php >> /home/ユーザー名/ドメイン名/storage/logs/backup.log 2>&1
```

（`0 4 * * *` は「毎日4時0分」の意味。時間は運用に合わせて変更してよい）

#### CLIもロリポップのCron機能も使えない場合（URL起動型cronサービスを使う場合）

外部の無料cronサービス（UptimeRobot、cron-job.org等）を使い、
指定したURLに定期的にアクセスしてもらう方法もある。この場合のみ、以下の設定が必要になる。

1. `config/app.php` の `backup_key` に、他人に推測されない十分に長いランダム文字列を設定する
   （`setup_key` と同様の考え方。空のままだとブラウザ経由の実行は常に拒否される）。
2. 外部cronサービスに、`https://あなたのドメイン/../database/backup.php?key=設定した文字列` を
   1日1回叩くように設定する。
   - ただし `database/backup.php` は `public/` の外にあり、通常のURLからは直接アクセスできない
     設計になっている。この方法を使う場合は `database/backup.php` を `public/` 直下に
     コピーして使うなど、別途調整が必要になる点に注意する（ロリポップのCron機能が
     使える場合は、こちらの方法を使う必要はない）。

### 動作確認

`php database/backup.php` を手動で一度実行し、`storage/backup/` の中に
`database-（今日の日付）.sqlite` が作成されていれば成功。
