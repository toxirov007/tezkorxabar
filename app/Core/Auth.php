<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/**
 * AUTENTIFIKATSIYA (kim ekanini aniqlash) va AVTORIZATSIYA (nima qila olishini
 * tekshirish). Rollar: admin — administrator, editor — muharrir, reporter — muxbir.
 */
class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    /** Joriy foydalanuvchi har so'rovda bazadan olinadi: bloklangan yoki roli o'zgargan bo'lsa darhol kuchga kiradi */
    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = Session::get('user_id');
            if (is_int($id)) {
                $user = User::find($id);
                self::$user = ($user && $user['is_active']) ? $user : null;
                if (self::$user === null) {
                    Session::set('user_id', null);
                }
            }
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function role(): ?string
    {
        return self::user()['role_code'] ?? null;
    }

    public static function hasRole(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    public static function isStaff(): bool
    {
        return self::hasRole('admin', 'editor');
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set('user_id', (int) $user['id']);
        self::$user = null;
        self::$loaded = false;
    }

    public static function logout(): void
    {
        Session::destroy();
        self::$user = null;
    }
}
