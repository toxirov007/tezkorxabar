<?php
/**
 * Ilovani ishga tayyorlash: avtoyuklash, sozlamalar, xatolarni boshqarish,
 * sessiya va xavfsizlik sarlavhalari.
 */

declare(strict_types=1);

// 1) Klasslarni avtomatik yuklash: App\Models\News -> app/Models/News.php
spl_autoload_register(function (string $class): void {
    if (strncmp($class, 'App\\', 4) !== 0) {
        return;
    }
    $file = ROOT . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require ROOT . '/app/Core/helpers.php';

// 2) Sozlamalar. Haqiqiy parollar config/config.php da saqlanadi (arxivga kiritilmaydi).
$configFile = ROOT . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('config/config.php topilmadi. config/config.example.php faylidan nusxa olib, sozlang.');
}
$GLOBALS['CONFIG'] = require $configFile;

date_default_timezone_set(config('app.timezone', 'Asia/Tashkent'));
mb_internal_encoding('UTF-8');

// 3) Xatolar: ish muhitida foydalanuvchiga texnik tafsilot ko'rsatilmaydi, faylga yoziladi
App\Core\ErrorHandler::register((bool) config('app.debug', false));

// 4) Sessiya (cookie: HttpOnly, SameSite, HTTPS bo'lsa Secure)
App\Core\Session::start();

// 5) Xavfsizlik sarlavhalari
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; media-src 'self'; "
    . "style-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'; "
    . "form-action 'self'; frame-ancestors 'self'");
