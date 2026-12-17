<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Kirish urinishlarini cheklash: 15 daqiqada bitta IP dan 10 ta yoki
 * bitta email uchun 5 ta muvaffaqiyatsiz urinishdan keyin kirish vaqtincha yopiladi.
 */
class LoginAttempt extends Model
{
    private const WINDOW_MINUTES = 15;
    private const MAX_PER_EMAIL = 5;
    private const MAX_PER_IP = 10;

    public static function tooMany(string $ip, string $email): bool
    {
        $since = date('Y-m-d H:i:s', time() - self::WINDOW_MINUTES * 60);
        $byEmail = (int) self::value(
            'SELECT COUNT(*) FROM login_attempts WHERE email = ? AND success = 0 AND created_at > ?',
            [mb_strtolower($email), $since]
        );
        $byIp = (int) self::value(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND success = 0 AND created_at > ?',
            [$ip, $since]
        );
        return $byEmail >= self::MAX_PER_EMAIL || $byIp >= self::MAX_PER_IP;
    }

    public static function record(string $ip, string $email, bool $success): void
    {
        self::run(
            'INSERT INTO login_attempts (ip, email, success) VALUES (?, ?, ?)',
            [$ip, mb_substr(mb_strtolower($email), 0, 150), $success ? 1 : 0]
        );
        if ($success) {
            // Muvaffaqiyatli kirishdan so'ng shu email uchun hisoblagich tozalanadi
            self::run('DELETE FROM login_attempts WHERE email = ? AND success = 0', [mb_strtolower($email)]);
        }
    }
}
