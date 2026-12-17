<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\AuthController;
use App\Core\Controller;
use App\Core\Request;
use App\Models\User;

/** Hisoblar va rollarni boshqarish — faqat administrator */
class UserController extends Controller
{
    public function index(): void
    {
        $user = $this->requireRole('admin');
        $q = mb_substr(Request::str('q'), 0, 100);
        $role = Request::str('role');
        [$items, $pager] = User::paginate($q, $role, Request::int('page', 1));
        $this->adminView('admin/users/index', compact('user', 'items', 'pager', 'q', 'role') + [
            'title' => 'Foydalanuvchilar', 'roles' => User::roles(),
        ]);
    }

    public function create(): void
    {
        $user = $this->requireRole('admin');
        $this->adminView('admin/users/form', ['title' => 'Yangi hisob', 'user' => $user, 'account' => null, 'roles' => User::roles()]);
    }

    public function store(): void
    {
        $this->requireRole('admin');
        $data = $this->validated(0, '/admin/foydalanuvchilar/yangi', true);
        User::create($data);
        flash('ok', 'Hisob yaratildi: ' . $data['email']);
        redirect('/admin/foydalanuvchilar');
    }

    public function edit(int $id): void
    {
        $user = $this->requireRole('admin');
        $account = User::find($id) ?? $this->notFound();
        $this->adminView('admin/users/form', ['title' => 'Hisobni tahrirlash', 'user' => $user, 'account' => $account, 'roles' => User::roles()]);
    }

    public function update(int $id): void
    {
        $admin = $this->requireRole('admin');
        User::find($id) ?? $this->notFound();
        $data = $this->validated($id, '/admin/foydalanuvchilar/' . $id . '/tahrirlash', false);

        // Administrator o'zini bloklay yoki o'z rolini tushira olmaydi (tizim boshqaruvsiz qolmasligi uchun)
        if ($id === (int) $admin['id'] && ($data['role_id'] !== (int) $admin['role_id'] || !$data['is_active'])) {
            flash('xato', 'O‘z hisobingiz rolini o‘zgartira yoki uni bloklay olmaysiz.');
            redirect('/admin/foydalanuvchilar/' . $id . '/tahrirlash');
        }
        User::update($id, $data);
        if ($data['password'] !== '') {
            User::updatePassword($id, $data['password']);
        }
        flash('ok', 'Hisob saqlandi.');
        redirect('/admin/foydalanuvchilar');
    }

    private function validated(int $id, string $back, bool $passwordRequired): array
    {
        $data = [
            'full_name' => Request::str('full_name'),
            'email' => mb_strtolower(Request::str('email')),
            'role_id' => Request::int('role_id'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ];
        $v = AuthController::validateAccount($data, $passwordRequired, $id);
        if (!in_array($data['role_id'], array_column(User::roles(), 'id'), false)) {
            $v->addError('role_id', 'Rolni tanlang.');
        }
        if ($v->fails()) {
            $this->backWithErrors($v->errors(), $back);
        }
        return $data;
    }
}
