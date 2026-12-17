<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Barcha kontrollerlar uchun umumiy amallar: ko'rinishni chiqarish,
 * kirish va rolni tekshirish, xato bilan formaga qaytarish.
 */
abstract class Controller
{
    protected function view(string $template, array $data = [], string $layout = 'main'): void
    {
        // Menyu uchun ruknlar ro'yxati barcha ommaviy sahifalarga uzatiladi
        $data['menuRubrics'] ??= \App\Models\Rubric::active();
        View::render($template, $data, $layout);
    }

    protected function adminView(string $template, array $data = []): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        View::render($template, $data + ['noindex' => true], 'admin');
    }

    /** Tizimga kirmagan foydalanuvchi kirish sahifasiga yuboriladi */
    protected function requireLogin(): array
    {
        $user = Auth::user();
        if ($user === null) {
            flash('xato', 'Davom etish uchun tizimga kiring.');
            redirect('/kirish');
        }
        return $user;
    }

    /** Rol serverda tekshiriladi. Tugmani yashirish himoya hisoblanmaydi. */
    protected function requireRole(string ...$roles): array
    {
        $user = $this->requireLogin();
        if (!in_array($user['role_code'], $roles, true)) {
            $this->deny();
        }
        return $user;
    }

    protected function deny(string $message = 'Bu amalni bajarish uchun huquqingiz yetarli emas.'): never
    {
        View::error(403, $message);
        exit;
    }

    protected function notFound(string $message = 'Soʻralgan yozuv topilmadi.'): never
    {
        View::error(404, $message);
        exit;
    }

    /** Validatsiya xatolari bo'lsa: xatolar va kiritilgan qiymatlar bilan formaga qaytish */
    protected function backWithErrors(array $errors, string $fallback, array $except = ['password', 'password_confirm', '_csrf']): never
    {
        Session::set('_errors', $errors);
        Session::set('_old', array_diff_key($_POST, array_flip($except)));
        flash('xato', 'Formada xatolar bor. Belgilangan maydonlarni tekshiring.');
        back($fallback);
    }
}
