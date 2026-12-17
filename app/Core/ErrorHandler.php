<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Kutilmagan xatolarni ushlaydi: storage/logs/app.log ga yozadi,
 * foydalanuvchiga esa umumiy xabar ko'rsatadi (texnik tafsilotsiz).
 */
class ErrorHandler
{
    private static bool $debug = false;

    public static function register(bool $debug): void
    {
        self::$debug = $debug;
        error_reporting(E_ALL);
        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', ROOT . '/storage/logs/php-error.log');

        set_error_handler(function (int $no, string $msg, string $file, int $line): bool {
            if (!(error_reporting() & $no)) {
                return false; // @ bilan bostirilgan ogohlantirish
            }
            throw new \ErrorException($msg, 0, $no, $file, $line);
        });
        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(Throwable $e): void
    {
        self::log($e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());

        if (self::$debug) {
            http_response_code(500);
            echo '<pre>' . e((string) $e) . '</pre>';
            return;
        }
        View::error(500, 'Serverda kutilmagan xatolik yuz berdi. Iltimos, keyinroq urinib ko‘ring.');
    }

    /** Qaydga parol yoki token yozilmaydi: faqat xabar matni, fayl va qator */
    public static function log(string $message): void
    {
        $line = sprintf("[%s] %s %s\n", date('Y-m-d H:i:s'), Request::ip(), $message);
        @file_put_contents(ROOT . '/storage/logs/app.log', $line, FILE_APPEND | LOCK_EX);
    }
}
