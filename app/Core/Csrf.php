<?php

declare(strict_types=1);

namespace App\Core;

/**
 * CSRF himoyasi. Server sessiyada tasodifiy token yaratadi va har bir formaga
 * yashirin maydon sifatida qo'shadi. Begona sayt bu tokenni bilmaydi,
 * shuning uchun uning nomidan yuborilgan so'rov rad etiladi.
 */
class Csrf
{
    public static function token(): string
    {
        $token = Session::get('_csrf');
        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            Session::set('_csrf', $token);
        }
        return $token;
    }

    public static function verify(mixed $token): bool
    {
        $expected = Session::get('_csrf');
        return is_string($token) && is_string($expected) && hash_equals($expected, $token);
    }
}
