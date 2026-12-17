<?php
/**
 * YAGONA KIRISH NUQTASI (Front Controller).
 * Brauzerdan kelgan barcha so'rovlar shu faylga keladi (.htaccess orqali).
 * Bu yerda: sozlamalar yuklanadi, sessiya boshlanadi, xavfsizlik sarlavhalari
 * qo'yiladi va so'rov yo'naltiruvchiga (Router) uzatiladi.
 */

declare(strict_types=1);

define('ROOT', dirname(__DIR__));

// PHP o'rnatilgan serveri (php -S) uchun: mavjud statik faylni o'zi beradi
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && basename($file) !== 'index.php') {
        return false;
    }
}

require ROOT . '/app/Core/bootstrap.php';

$router = new App\Core\Router();
require ROOT . '/app/routes.php';

$router->dispatch($_SERVER['REQUEST_METHOD'], App\Core\Request::path());
