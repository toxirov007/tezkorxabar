<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Author;

/** Mualliflar CRUD — muharrir va administrator uchun */
class AuthorController extends Controller
{
    public function index(): void
    {
        $user = $this->requireRole('editor', 'admin');
        $q = mb_substr(Request::str('q'), 0, 100);
        $active = Request::str('active');
        [$items, $pager] = Author::paginate($q, $active, Request::int('page', 1));
        $this->adminView('admin/authors/index', compact('user', 'items', 'pager', 'q', 'active') + ['title' => 'Mualliflar']);
    }

    public function create(): void
    {
        $user = $this->requireRole('editor', 'admin');
        $this->adminView('admin/authors/form', [
            'title' => 'Yangi muallif', 'user' => $user, 'author' => null,
            'accounts' => Author::freeReporters(),
        ]);
    }

    public function store(): void
    {
        $this->requireRole('editor', 'admin');
        $data = $this->validated(0, '/admin/mualliflar/yangi');
        Author::create($data);
        flash('ok', 'Muallif qo‘shildi: ' . $data['full_name']);
        redirect('/admin/mualliflar');
    }

    public function edit(int $id): void
    {
        $user = $this->requireRole('editor', 'admin');
        $author = Author::find($id) ?? $this->notFound();
        $this->adminView('admin/authors/form', [
            'title' => 'Muallifni tahrirlash', 'user' => $user, 'author' => $author,
            'accounts' => Author::freeReporters((int) $author['user_id']),
        ]);
    }

    public function update(int $id): void
    {
        $this->requireRole('editor', 'admin');
        Author::find($id) ?? $this->notFound();
        $data = $this->validated($id, '/admin/mualliflar/' . $id . '/tahrirlash');
        Author::update($id, $data);
        flash('ok', 'Muallif maʼlumotlari saqlandi.');
        redirect('/admin/mualliflar');
    }

    public function destroy(int $id): void
    {
        $this->requireRole('editor', 'admin');
        $author = Author::find($id) ?? $this->notFound();
        if (($count = Author::newsCount($id)) > 0) {
            flash('xato', "{$author['full_name']} nomida {$count} ta yangilik bor. O‘chirish o‘rniga nofaol qiling — maqolalar muallifsiz qolmaydi.");
            redirect('/admin/mualliflar');
        }
        Author::delete($id);
        flash('ok', 'Muallif o‘chirildi.');
        redirect('/admin/mualliflar');
    }

    private function validated(int $id, string $back): array
    {
        $data = [
            'full_name' => Request::str('full_name'),
            'position' => Request::str('position'),
            'bio' => Request::str('bio'),
            'user_id' => Request::str('user_id'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        $v = Validator::make($data, [
            'full_name' => ['required', 'min:3', 'max:100'],
            'position' => ['max:100'],
            'bio' => ['max:2000'],
            'user_id' => ['int', 'exists:users'],
        ], ['full_name' => 'F.I.Sh.', 'position' => 'Lavozim', 'bio' => 'Qisqacha maʼlumot', 'user_id' => 'Hisob']);

        if ($data['user_id'] !== '' && !$v->fails() && Author::userTaken((int) $data['user_id'], $id)) {
            $v->addError('user_id', 'Bu hisob boshqa muallifga biriktirilgan.');
        }
        if ($v->fails()) {
            $this->backWithErrors($v->errors(), $back);
        }
        $data['user_id'] = $data['user_id'] === '' ? null : (int) $data['user_id'];
        return $data;
    }
}
