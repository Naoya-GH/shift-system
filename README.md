# シフト管理システム（Phase1）

個人経営の飲食店向けシフト管理システム。PHP標準機能のみ・SQLiteで動作する。

## セットアップ

1. `php database/setup.php` を実行し、テーブル作成と最初のオーナーアカウント作成を行う。
   - CLIが使えない環境では、`database/setup.php` をブラウザで一度だけ開くと同様のフォームが表示される（オーナー作成後は自動的に無効化される）。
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
