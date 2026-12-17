<?php

declare(strict_types=1);

namespace App\Core;

/**
 * KO'RINISH (View) qatlami. app/Views ichidagi shablonni ma'lumot bilan
 * to'ldirib, umumiy maket (layout) ichiga joylaydi.
 * Shablonlarda SQL so'rovi yozilmaydi — ular faqat tayyor ma'lumotni chiqaradi.
 */
class View
{
    public static function render(string $template, array $data = [], string $layout = 'main'): void
    {
        $content = self::capture($template, $data);
        echo self::capture('layouts/' . $layout, array_merge($data, ['content' => $content]));
    }

    private static function capture(string $template, array $data): string
    {
        $file = ROOT . '/app/Views/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('Ko‘rinish topilmadi: ' . $template);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }

    public static function error(int $code, string $message, ?string $title = null): void
    {
        http_response_code($code);
        $titles = [
            403 => 'Ruxsat yo‘q',
            404 => 'Sahifa topilmadi',
            405 => 'Noto‘g‘ri so‘rov usuli',
            429 => 'Juda ko‘p urinish',
            500 => 'Server xatosi',
        ];
        try {
            self::render('errors/error', [
                'title' => $title ?? $titles[$code] ?? 'Xato',
                'code' => $code,
                'message' => $message,
                'noindex' => true,
            ]);
        } catch (\Throwable) {
            echo e($code . ' — ' . $message);
        }
    }
}
