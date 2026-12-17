<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Author;
use App\Models\LoginAttempt;
use App\Models\User;

/** Tizimga kirish, chiqish, ro'yxatdan o'tish va profil */
class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }
        $this->view('auth/login', ['title' => 'Kirish — TezkorXabar', 'noindex' => true]);
    }

    public function login(): void
    {
        $email = mb_strtolower(Request::str('email'));
        $password = (string) ($_POST['password'] ?? '');
        $ip = Request::ip();

        if ($email === '' || $password === '') {
            $this->backWithErrors(['email' => 'Email va parolni kiriting.'], '/kirish');
        }
        if (LoginAttempt::tooMany($ip, $email)) {
            flash('xato', 'Juda ko‘p muvaffaqiyatsiz urinish. 15 daqiqadan keyin qayta urinib ko‘ring.');
            redirect('/kirish');
        }

        $user = User::findByEmail($email);
        // Parol password_verify bilan xeshga solishtiriladi; email yoki parol xatoligi ajratilmaydi
        if ($user === null || !password_verify($password, $user['password_hash']) || !$user['is_active']) {
            LoginAttempt::record($ip, $email, false);
            $this->backWithErrors(['email' => 'Email yoki parol noto‘g‘ri.'], '/kirish');
        }

        LoginAttempt::record($ip, $email, true);
        User::rehashIfNeeded($user, $password);
        User::touchLogin((int) $user['id']);
        Auth::login($user);

        flash('ok', 'Xush kelibsiz, ' . $user['full_name'] . '!');
        redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logout();
        \App\Core\Session::start();
        flash('ok', 'Tizimdan chiqdingiz.');
        redirect('/');
    }

    public function registerForm(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }
        $this->view('auth/register', ['title' => 'Muxbir sifatida ro‘yxatdan o‘tish — TezkorXabar', 'noindex' => true]);
    }

    /**
     * Ro'yxatdan o'tgan foydalanuvchi har doim "muxbir" rolini oladi.
     * Formaga role_id qo'shib yuborilsa ham u e'tiborga olinmaydi.
     */
    public function register(): void
    {
        $data = [
            'full_name' => Request::str('full_name'),
            'email' => mb_strtolower(Request::str('email')),
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ];
        $v = self::validateAccount($data, true);
        if ($v->fails()) {
            $this->backWithErrors($v->errors(), '/royxatdan-otish');
        }

        $db = Database::pdo();
        $db->beginTransaction();
        try {
            $userId = User::create($data + ['role_id' => User::roleId('reporter'), 'is_active' => 1]);
            Author::create(['user_id' => $userId, 'full_name' => $data['full_name'], 'position' => 'Muxbir', 'bio' => '', 'is_active' => 1]);
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }

        Auth::login(User::find($userId));
        flash('ok', 'Hisobingiz yaratildi. Endi birinchi yangiligingizni yozishingiz mumkin.');
        redirect('/admin');
    }

    public function profile(): void
    {
        $user = $this->requireLogin();
        $this->adminView('auth/profile', ['title' => 'Profil', 'user' => $user]);
    }

    public function updateProfile(): void
    {
        $user = $this->requireLogin();
        $data = [
            'full_name' => Request::str('full_name'),
            'current_password' => (string) ($_POST['current_password'] ?? ''),
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ];
        $v = Validator::make($data, ['full_name' => ['required', 'min:3', 'max:100']], ['full_name' => 'F.I.Sh.']);

        if ($data['password'] !== '') {
            if (!password_verify($data['current_password'], $user['password_hash'])) {
                $v->addError('current_password', 'Joriy parol noto‘g‘ri.');
            }
            self::checkPassword($v, $data);
        }
        if ($v->fails()) {
            $this->backWithErrors($v->errors(), '/profil', ['password', 'password_confirm', 'current_password', '_csrf']);
        }

        // Rol bu yerda umuman o'qilmaydi: foydalanuvchi o'ziga admin rolini bera olmaydi
        User::updateName((int) $user['id'], $data['full_name']);
        if ($data['password'] !== '') {
            User::updatePassword((int) $user['id'], $data['password']);
        }
        flash('ok', 'Profil saqlandi.');
        redirect('/profil');
    }

    public static function validateAccount(array $data, bool $passwordRequired, int $exceptId = 0): Validator
    {
        $v = Validator::make($data, [
            'full_name' => ['required', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
        ], ['full_name' => 'F.I.Sh.', 'email' => 'Elektron pochta']);

        if (!isset($v->errors()['email']) && User::emailTaken($data['email'], $exceptId)) {
            $v->addError('email', 'Bu elektron pochta bilan hisob allaqachon mavjud.');
        }
        if ($passwordRequired || ($data['password'] ?? '') !== '') {
            self::checkPassword($v, $data);
        }
        return $v;
    }

    /** Parol: kamida 8 belgi, harf va raqam bo'lishi shart */
    private static function checkPassword(Validator $v, array $data): void
    {
        $p = $data['password'] ?? '';
        if (mb_strlen($p) < 8 || !preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) {
            $v->addError('password', 'Parol kamida 8 ta belgidan iborat bo‘lib, harf va raqam qatnashishi kerak.');
        } elseif (mb_strlen($p) > 72) {
            $v->addError('password', 'Parol 72 ta belgidan oshmasligi kerak.');
        } elseif ($p !== ($data['password_confirm'] ?? '')) {
            $v->addError('password_confirm', 'Parol tasdig‘i mos kelmadi.');
        }
    }
}
