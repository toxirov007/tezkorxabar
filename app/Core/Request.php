<?php

declare(strict_types=1);

namespace App\Core;

/**
 * So'rov haqida ma'lumot: manzil yo'li, asosiy papka, kiritilgan qiymatlar.
 */
class Request
{
    private static ?string $basePath = null;

    /**
     * Loyiha qaysi papkada joylashganini aniqlaydi.
     * Masalan: http://localhost/tezkorxabar/public/ -> "/tezkorxabar/public"
     */
    public static function basePath(): string
    {
        if (self::$basePath !== null) {
            return self::$basePath;
        }
        $configured = config('app.base_path');
        if (is_string($configured)) {
            return self::$basePath = rtrim($configured, '/');
        }
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $base = rtrim($script, '/');
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        // Loyiha ildizidagi .htaccess so'rovni public/ ga yo'naltirgan holat
        if ($base !== '' && !str_starts_with($uri, $base)) {
            $base = rtrim(str_replace('\\', '/', dirname($base)), '/');
        }
        return self::$basePath = $base;
    }

    /** Asosiy papkasiz yo'l: "/yangilik/5" */
    public static function path(): string
    {
        $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $base = self::basePath();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        if (str_starts_with($uri, '/index.php')) {
            $uri = substr($uri, strlen('/index.php'));
        }
        $uri = '/' . trim($uri, '/');
        return $uri;
    }

    public static function scheme(): string
    {
        return self::isHttps() ? 'https' : 'http';
    }

    public static function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    }

    /** Matnli qiymat: bo'sh joylar olib tashlanadi */
    public static function str(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }

    public static function int(string $key, int $default = 0): int
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? null;
        if (is_string($value) && preg_match('/^-?\d{1,9}$/', $value)) {
            return (int) $value;
        }
        return $default;
    }

    public static function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}
