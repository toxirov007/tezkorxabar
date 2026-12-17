<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * MySQL bilan PDO orqali bitta ulanish.
 * ATTR_EMULATE_PREPARES = false: parametrlar serverga alohida yuboriladi,
 * shuning uchun foydalanuvchi qiymati SQL so'rovining tuzilmasini o'zgartira olmaydi.
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                config('db.host', '127.0.0.1'),
                (int) config('db.port', 3306),
                config('db.name')
            );
            self::$pdo = new PDO($dsn, (string) config('db.user'), (string) config('db.pass'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            self::$pdo->exec("SET time_zone = '" . date('P') . "'");
        }
        return self::$pdo;
    }
}
