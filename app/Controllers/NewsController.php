<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Author;
use App\Models\File;
use App\Models\News;
use App\Models\Rubric;

/** Ommaviy "Yangiliklar" bo'limi */
class NewsController extends Controller
{
    public function index(): void
    {
        $filters = self::filtersFromRequest();
        [$items, $pager] = News::publicSearch($filters, Request::int('page', 1));

        $this->view('news/index', [
            'title' => ($filters['q'] !== '' ? '«' . $filters['q'] . '» bo‘yicha qidiruv' : 'Barcha yangiliklar') . ' — TezkorXabar',
            'description' => 'TezkorXabar portalidagi barcha yangiliklar: qidiruv, rukn va muallif bo‘yicha saralash.',
            'items' => $items,
            'pager' => $pager,
            'filters' => $filters,
            'rubrics' => Rubric::active(),
            'authors' => Author::options(),
        ]);
    }

    public function show(int $id, string $slug = ''): void
    {
        $news = News::findPublished($id);
        if ($news === null) {
            $this->notFound('Yangilik topilmadi yoki hali nashr qilinmagan.');
        }
        // Bitta sessiyada bir yangilik ko'rishlar soniga bir marta qo'shiladi
        $seen = Session::get('seen', []);
        if (!in_array($id, $seen, true)) {
            News::incrementViews($id);
            $news['views']++;
            $seen[] = $id;
            Session::set('seen', array_slice($seen, -100));
        }

        $files = File::forNews($id);
        $this->view('news/show', [
            'title' => $news['title'] . ' — TezkorXabar',
            'description' => $news['summary'],
            'canonical' => url('/yangilik/' . $id . '/' . $news['slug']),
            'ogImage' => $news['image_id'] ? url('/fayl/' . $news['image_id']) : null,
            'ogType' => 'article',
            'news' => $news,
            'pdfs' => array_filter($files, fn($f) => $f['kind'] === 'pdf'),
            'videos' => array_filter($files, fn($f) => $f['kind'] === 'video'),
            'related' => News::related((int) $news['rubric_id'], $id),
            'minutes' => News::readingMinutes($news['body']),
        ]);
    }

    /** JavaScript tezkor qidiruvi uchun JSON javob */
    public function suggest(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $q = mb_substr(Request::str('q'), 0, 60);
        $items = mb_strlen($q) >= 2 ? News::suggest($q) : [];
        $result = array_map(fn($n) => [
            'title' => $n['title'],
            'rubric' => $n['rubric_name'],
            'url' => url('/yangilik/' . $n['id']),
        ], $items);
        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }

    public static function filtersFromRequest(): array
    {
        $sort = Request::str('sort', 'new');
        $from = Request::str('from');
        $to = Request::str('to');
        $isDate = fn(string $d) => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
        return [
            'q' => mb_substr(Request::str('q'), 0, 100),
            'rubric' => Request::int('rubric'),
            'author' => Request::int('author'),
            'status' => Request::str('status'),
            'from' => $isDate($from) ? $from : '',
            'to' => $isDate($to) ? $to : '',
            'sort' => array_key_exists($sort, News::SORTS) ? $sort : 'new',
        ];
    }
}
