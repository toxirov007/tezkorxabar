<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\NewsController as PublicNews;
use App\Core\Controller;
use App\Core\Csv;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Author;
use App\Models\File;
use App\Models\News;
use App\Models\NewsPolicy;
use App\Models\Review;
use App\Models\Rubric;
use App\Models\Workflow;
use App\Models\WorkflowException;

/**
 * Yangiliklar CRUD (yaratish, ko'rish, tahrirlash, o'chirish), CSV eksport va holat o'zgartirish.
 * Barcha rollar kiradi, lekin muxbir faqat o'z yozuvlari bilan ishlaydi.
 */
class NewsController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $filters = PublicNews::filtersFromRequest();
        [$items, $pager] = News::adminSearch($filters, $user, Request::int('page', 1));

        $this->adminView('admin/news/index', [
            'title' => 'Yangiliklar',
            'user' => $user,
            'items' => $items,
            'pager' => $pager,
            'filters' => $filters,
            'rubrics' => Rubric::options(),
            'authors' => Author::options(),
        ]);
    }

    /** Joriy qidiruv, filtr va saralashga mos barcha ruxsat etilgan yozuvlar CSV faylga */
    public function export(): void
    {
        $user = $this->requireLogin();
        $rows = News::adminExport(PublicNews::filtersFromRequest(), $user);

        Csv::download(
            'yangiliklar_' . date('Y-m-d_H-i') . '.csv',
            ['ID', 'Sarlavha', 'Rukn', 'Muallif', 'Holat', 'Nashr sanasi', 'Ko‘rishlar', 'Yaratilgan'],
            array_map(fn($n) => [
                $n['id'], $n['title'], $n['rubric_name'], $n['author_name'], News::STATUSES[$n['status']],
                $n['published_at'] ? date('d.m.Y H:i', strtotime($n['published_at'])) : '',
                $n['views'], date('d.m.Y H:i', strtotime($n['created_at'])),
            ], $rows)
        );
    }

    public function create(): void
    {
        $user = $this->requireLogin();
        $this->ensureAuthorProfile($user);
        $this->adminView('admin/news/form', [
            'title' => 'Yangi yangilik',
            'user' => $user,
            'news' => null,
            'rubrics' => Rubric::options(),
            'authors' => Author::options(),
        ]);
    }

    public function store(): void
    {
        $user = $this->requireLogin();
        $data = $this->validated($user, '/admin/yangiliklar/yangi');
        $id = News::create($data, (int) $user['id']);
        flash('ok', 'Yangilik qoralama sifatida saqlandi. Endi rasm biriktiring va tahrirga yuboring.');
        redirect('/admin/yangiliklar/' . $id);
    }

    public function show(int $id): void
    {
        $user = $this->requireLogin();
        $news = $this->findOrFail($id);
        if (!NewsPolicy::canView($news, $user)) {
            $this->deny('Bu yangilik sizga tegishli emas.');
        }
        $this->adminView('admin/news/show', [
            'title' => $news['title'],
            'user' => $user,
            'news' => $news,
            'files' => File::forNews($id),
            'history' => Review::history($id),
            'actions' => Workflow::available($news, $user),
            'problems' => Workflow::readinessProblems($news),
            'canEdit' => NewsPolicy::canEdit($news, $user),
            'canDelete' => NewsPolicy::canDelete($news, $user),
            'minutes' => News::readingMinutes($news['body']),
        ]);
    }

    public function edit(int $id): void
    {
        $user = $this->requireLogin();
        $news = $this->findOrFail($id);
        if (!NewsPolicy::canEdit($news, $user)) {
            $this->deny('Bu yangilikni hozirgi holatida tahrirlash mumkin emas yoki u sizga tegishli emas.');
        }
        $this->adminView('admin/news/form', [
            'title' => 'Tahrirlash: ' . $news['title'],
            'user' => $user,
            'news' => $news,
            'rubrics' => Rubric::options(),
            'authors' => Author::options(),
        ]);
    }

    public function update(int $id): void
    {
        $user = $this->requireLogin();
        $news = $this->findOrFail($id);
        if (!NewsPolicy::canEdit($news, $user)) {
            $this->deny('Bu yangilikni hozirgi holatida tahrirlash mumkin emas yoki u sizga tegishli emas.');
        }
        $data = $this->validated($user, '/admin/yangiliklar/' . $id . '/tahrirlash', $news);
        News::update($id, $data);
        flash('ok', 'O‘zgarishlar saqlandi.');
        redirect('/admin/yangiliklar/' . $id);
    }

    /**
     * O'chirish faqat qoralama va qaytarilgan yangiliklar uchun.
     * Nashr qilingan yangilik o'chirilmaydi — arxivlanadi: unga havolalar va tahrir tarixi saqlanadi.
     */
    public function destroy(int $id): void
    {
        $user = $this->requireLogin();
        $news = $this->findOrFail($id);
        if (!NewsPolicy::canDelete($news, $user)) {
            $this->deny('Faqat qoralama yoki qaytarilgan yangilikni o‘chirish mumkin. Nashr qilinganini arxivlang.');
        }
        News::delete($id);
        flash('ok', '«' . $news['title'] . '» o‘chirildi.');
        redirect('/admin/yangiliklar');
    }

    /** Asosiy jarayon: holatni o'zgartirish (yuborish, tasdiqlash, qaytarish, nashr, arxiv) */
    public function transition(int $id): void
    {
        $user = $this->requireLogin();
        $news = $this->findOrFail($id);
        if (!NewsPolicy::canView($news, $user)) {
            $this->deny('Bu yangilik sizga tegishli emas.');
        }
        $action = Request::str('action');
        try {
            $to = Workflow::apply($id, $action, $user, Request::str('comment'), Request::str('expected_status'));
            flash('ok', 'Holat o‘zgartirildi: «' . News::STATUSES[$to] . '».');
        } catch (WorkflowException $e) {
            flash('xato', $e->getMessage());
        }
        redirect('/admin/yangiliklar/' . $id);
    }

    private function findOrFail(int $id): array
    {
        return News::find($id) ?? $this->notFound('Yangilik topilmadi.');
    }

    /** Muxbirning muallif profili bo'lmasa yangilik yozib bo'lmaydi */
    private function ensureAuthorProfile(array $user): void
    {
        if ($user['role_code'] === 'reporter' && Author::findByUser((int) $user['id']) === null) {
            flash('xato', 'Sizning hisobingizga muallif profili biriktirilmagan. Administratorga murojaat qiling.');
            redirect('/admin');
        }
    }

    private function validated(array $user, string $back, ?array $news = null): array
    {
        $data = [
            'title' => Request::str('title'),
            'summary' => Request::str('summary'),
            'body' => str_replace("\r\n", "\n", Request::str('body')),
            'rubric_id' => Request::str('rubric_id'),
            'author_id' => Request::str('author_id'),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        ];

        // Muxbir muallifni tanlamaydi — u har doim o'zining muallif profili bo'ladi
        if ($user['role_code'] === 'reporter') {
            $this->ensureAuthorProfile($user);
            $data['author_id'] = (string) Author::findByUser((int) $user['id'])['id'];
            $data['is_featured'] = (int) ($news['is_featured'] ?? 0);
        }

        $v = Validator::make($data, [
            'title' => ['required', 'min:10', 'max:200'],
            'summary' => ['required', 'min:20', 'max:300'],
            'body' => ['required', 'min:100', 'max:60000'],
            'rubric_id' => ['required', 'int', 'exists:rubrics'],
            'author_id' => ['required', 'int', 'exists:authors'],
        ], [
            'title' => 'Sarlavha', 'summary' => 'Qisqa mazmun', 'body' => 'Matn',
            'rubric_id' => 'Rukn', 'author_id' => 'Muallif',
        ]);
        if ($v->fails()) {
            $this->backWithErrors($v->errors(), $back);
        }
        $data['rubric_id'] = (int) $data['rubric_id'];
        $data['author_id'] = (int) $data['author_id'];
        return $data;
    }
}
