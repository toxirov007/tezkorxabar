<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Author;
use App\Models\News;

/** Ommaviy "Mualliflar" bo'limi */
class AuthorController extends Controller
{
    public function index(): void
    {
        $this->view('authors/index', [
            'title' => 'Mualliflar — TezkorXabar',
            'description' => 'TezkorXabar muxbirlari va sharhlovchilari, ularning maqolalari soni.',
            'authors' => Author::publicList(),
        ]);
    }

    public function show(int $id): void
    {
        $author = Author::find($id);
        if ($author === null || !$author['is_active']) {
            $this->notFound('Muallif topilmadi.');
        }
        $sort = Request::str('sort', 'new');
        [$items, $pager] = News::publicSearch(
            ['author' => $id, 'sort' => array_key_exists($sort, News::SORTS) ? $sort : 'new'],
            Request::int('page', 1)
        );

        $this->view('authors/show', [
            'title' => $author['full_name'] . ' maqolalari — TezkorXabar',
            'description' => mb_substr((string) ($author['bio'] ?: $author['full_name'] . ' — TezkorXabar muallifi.'), 0, 160),
            'author' => $author,
            'items' => $items,
            'pager' => $pager,
            'sort' => $sort,
        ]);
    }
}
