<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Rubric;

/** Ruknlar CRUD — muharrir va administrator uchun */
class RubricController extends Controller
{
    public function index(): void
    {
        $user = $this->requireRole('editor', 'admin');
        $q = mb_substr(Request::str('q'), 0, 100);
        [$items, $pager] = Rubric::paginate($q, Request::int('page', 1));
        $this->adminView('admin/rubrics/index', compact('user', 'items', 'pager', 'q') + ['title' => 'Ruknlar']);
    }

    public function create(): void
    {
        $user = $this->requireRole('editor', 'admin');
        $this->adminView('admin/rubrics/form', ['title' => 'Yangi rukn', 'user' => $user, 'rubric' => null]);
    }

    public function store(): void
    {
        $this->requireRole('editor', 'admin');
        $data = $this->validated(0, '/admin/ruknlar/yangi');
        Rubric::create($data);
        flash('ok', '«' . $data['name'] . '» rukni qo‘shildi.');
        redirect('/admin/ruknlar');
    }

    public function edit(int $id): void
    {
        $user = $this->requireRole('editor', 'admin');
        $rubric = Rubric::find($id) ?? $this->notFound();
        $this->adminView('admin/rubrics/form', ['title' => 'Ruknni tahrirlash', 'user' => $user, 'rubric' => $rubric]);
    }

    public function update(int $id): void
    {
        $this->requireRole('editor', 'admin');
        Rubric::find($id) ?? $this->notFound();
        $data = $this->validated($id, '/admin/ruknlar/' . $id . '/tahrirlash');
        Rubric::update($id, $data);
        flash('ok', 'Rukn saqlandi.');
        redirect('/admin/ruknlar');
    }

    /** Yangiligi bor ruknni o'chirib bo'lmaydi (tashqi kalit RESTRICT) — uni nofaol qilish mumkin */
    public function destroy(int $id): void
    {
        $this->requireRole('editor', 'admin');
        $rubric = Rubric::find($id) ?? $this->notFound();
        if (($count = Rubric::newsCount($id)) > 0) {
            flash('xato', "«{$rubric['name']}» ruknida {$count} ta yangilik bor. Uni o‘chirib bo‘lmaydi — o‘rniga nofaol qiling.");
            redirect('/admin/ruknlar');
        }
        Rubric::delete($id);
        flash('ok', '«' . $rubric['name'] . '» rukni o‘chirildi.');
        redirect('/admin/ruknlar');
    }

    private function validated(int $id, string $back): array
    {
        $data = [
            'name' => Request::str('name'),
            'slug' => Request::str('slug'),
            'description' => Request::str('description'),
            'sort_order' => Request::str('sort_order', '0'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($data['slug'] === '') {
            $data['slug'] = Rubric::slugify($data['name']);
        }
        $v = Validator::make($data, [
            'name' => ['required', 'min:2', 'max:60'],
            'slug' => ['required', 'max:70', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
            'description' => ['max:255'],
            'sort_order' => ['required', 'between:0,999'],
        ], ['name' => 'Nomi', 'slug' => 'Manzil (slug)', 'description' => 'Tavsif', 'sort_order' => 'Tartib raqami']);

        if (!$v->fails() && Rubric::nameTaken($data['name'], $data['slug'], $id)) {
            $v->addError('name', 'Bunday nom yoki manzilli rukn allaqachon mavjud.');
        }
        if ($v->fails()) {
            $this->backWithErrors($v->errors(), $back);
        }
        $data['sort_order'] = (int) $data['sort_order'];
        return $data;
    }
}
