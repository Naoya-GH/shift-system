<?php
declare(strict_types=1);

namespace App\Database;

use PDO;

class Migrator
{
    // database/migrations/*.sql を番号順に適用する（CREATE TABLE IF NOT EXISTS のみを想定）
    public static function run(PDO $pdo): void
    {
        $files = glob(APP_ROOT . '/database/migrations/*.sql') ?: [];
        sort($files);

        foreach ($files as $file) {
            $pdo->exec((string) file_get_contents($file));
        }
    }
}
