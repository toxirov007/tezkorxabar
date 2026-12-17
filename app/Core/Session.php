<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Sessiyani xavfsiz sozlash va undagi qiymatlar bilan ishlash.
 */
class Session
{
    private const IDLE_LIMIT = 1800; // 30 daqiqa harakatsizlikdan keyin sessiya tugaydi

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('TXSESSID');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => Request::basePath() ?: '/',
            'secure' => Request::isHttps(),   // HTTPS muhitida faqat shifrlangan kanal orqali
            'httponly' => true,               // JavaScript cookie ni o'qiy olmaydi
            'samesite' => 'Lax',              // boshqa saytdan POST bilan cookie yuborilmaydi
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_start();

        $now = time();
        if (isset($_SESSION['_last']) && $now - $_SESSION['_last'] > self::IDLE_LIMIT) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION['_last'] = $now;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function push(string $key, mixed $value): void
    {
        $_SESSION[$key][] = $value;
    }

    public static function pull(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $value;
    }

    /** Tizimga kirishda sessiya identifikatori yangilanadi (sessiya fiksatsiyasiga qarshi) */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /** Chiqishda sessiya to'liq tugatiladi */
    public static function destroy(): void
    {
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $params['path'],
            'secure' => $params['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_destroy();
    }
}
