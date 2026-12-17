<?php
/**
 * Ko'rinishlar va kontrollerlarda ishlatiladigan yordamchi funksiyalar.
 */

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;

/** Sozlamani nuqtali kalit bo'yicha olish: config('db.host') */
function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['CONFIG'] ?? [];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/**
 * XSS himoyasi: foydalanuvchi matnini HTMLga xavfsiz chiqarish.
 * <script> kabi belgilar &lt;script&gt; ko'rinishiga o'tadi va bajarilmaydi.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Ilova ichidagi manzil (loyiha papkada joylashgan bo'lsa ham to'g'ri ishlaydi) */
function url(string $path = ''): string
{
    return Request::basePath() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . '/public/assets/' . $path;
    $version = is_file($file) ? (string) filemtime($file) : '1';
    return url('assets/' . $path) . '?v=' . $version;
}

/** Joriy so'rov parametrlarini saqlagan holda manzil yasash (sahifalash, saralash uchun) */
function url_with(array $changes): string
{
    $query = array_merge($_GET, $changes);
    $query = array_filter($query, fn($v) => $v !== null && $v !== '');
    $path = Request::path();
    return url($path) . ($query ? '?' . http_build_query($query) : '');
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function back(string $fallback = ''): never
{
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    $base = Request::scheme() . '://' . ($_SERVER['HTTP_HOST'] ?? '') . Request::basePath();
    // Faqat o'z saytimizga qaytaramiz (ochiq yo'naltirish xavfiga qarshi)
    if ($ref !== '' && str_starts_with($ref, $base)) {
        header('Location: ' . $ref, true, 303);
        exit;
    }
    redirect($fallback);
}

function flash(string $type, string $message): void
{
    Session::push('_flash', ['type' => $type, 'message' => $message]);
}

function flashes(): array
{
    return Session::pull('_flash', []);
}

/** Xato bilan qaytgan formadagi avvalgi qiymat */
function old(string $key, mixed $default = ''): mixed
{
    $old = $GLOBALS['_OLD_INPUT'] ??= Session::pull('_old', []);
    return $old[$key] ?? $default;
}

function errors(): array
{
    return $GLOBALS['_ERRORS'] ??= Session::pull('_errors', []);
}

function error_for(string $field): string
{
    $errors = errors();
    return isset($errors[$field]) ? '<span class="maydon-xato">' . e($errors[$field]) . '</span>' : '';
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

function format_date(?string $datetime, bool $withTime = true): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $withTime ? date('H:i / d.m.Y', $ts) : date('d.m.Y', $ts);
}

function format_size(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' MB';
    }
    return max(1, (int) round($bytes / 1024)) . ' KB';
}

/** Oddiy matnni xavfsiz paragraflarga ajratish (HTML teglari qabul qilinmaydi) */
function paragraphs(string $text): string
{
    $parts = preg_split('/\R{2,}/u', trim($text)) ?: [];
    $html = '';
    foreach ($parts as $part) {
        $html .= '<p>' . nl2br(e(trim($part))) . '</p>';
    }
    return $html;
}

function selected(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? ' selected' : '';
}

function checked(mixed $value): string
{
    return $value ? ' checked' : '';
}
