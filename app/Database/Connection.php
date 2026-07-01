<?php
declare(strict_types=1);

namespace App\Database;

use PDO;
use PDOException;

class Connection
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $config = require APP_ROOT . '/config/database.php';

        try {
            self::$instance = new PDO(
                'sqlite:' . $config['path'],
                null,
                null,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            self::$instance->exec('PRAGMA foreign_keys = ON;');
        } catch (PDOException $e) {
            error_log('DB接続エラー: ' . $e->getMessage());
            http_response_code(500);
            exit('データベースに接続できません。');
        }

        return self::$instance;
    }

    private function __construct() {}
    private function __clone() {}
}
