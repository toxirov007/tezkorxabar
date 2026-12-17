<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Author;
use App\Models\News;
use App\Models\Rubric;

/** Ommaviy "Ruknlar" bo'limi */
class RubricController extends Controller
{
    public function index(): void
    {
        $rubrics = Rubric::withCounts();
        foreach ($rubrics as &$r) {
            [$r['top'],] = News::publicSearch(['rubric' => $r['id']], 1, 3);
        }
        unset($r);

        $this->view('rubrics/index', [
            'title' => 'Ruknlar — TezkorXabar',
            'description' => 'TezkorXabar portalining barcha ruknlari va ulardagi so‘nggi yangiliklar.',
            'rubrics' => $rubrics,
        ]);
    }

    public function show(string $slug): void
    {
        $rubric = Rubric::findBySlug($slug);
        if ($rubric === null) {
            $this->notFound('Bunday rukn mavjud emas.');
        }
        $filters = NewsController::filtersFromRequest();
        $filters['rubric'] = (int) $rubric['id'];
        [$items, $pager] = News::publicSearch($filters, Request::int('page', 1));

        $this->view('rubrics/show', [
            'title' => $rubric['name'] . ' yangiliklari — TezkorXabar',
            'description' => $rubric['description'] ?: $rubric['name'] . ' rukni bo‘yicha so‘nggi yangiliklar.',
            'rubric' => $rubric,
            'items' => $items,
            'pager' => $pager,
            'filters' => $filters,
            'authors' => Author::options(),
        ]);
    }
}
