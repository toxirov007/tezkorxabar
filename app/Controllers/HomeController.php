<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\News;
use App\Models\Rubric;

class HomeController extends Controller
{
    public function index(): void
    {
        $latest = News::latest(20);
        $featured = News::featured(2);
        $featuredIds = array_column($featured, 'id');
        $this->view('home/index', [
            'title' => 'TezkorXabar — onlayn yangiliklar portali',
            'description' => 'O‘zbekiston va jahon yangiliklari: iqtisodiyot, jamiyat, sport va texnologiya bo‘yicha tezkor xabarlar.',
            'lead' => $latest[0] ?? null,
            'headlines' => array_slice($latest, 1, 5),
            'featured' => $featured,
            // "Boshqa yangiliklar": muharrir tanlovidagilar takrorlanmaydi
            'others' => array_slice(array_values(array_filter(
                array_slice($latest, 6),
                fn($n) => !in_array($n['id'], $featuredIds, true)
            )), 0, 8),
            'popular' => News::popular(6),
            'rubrics' => Rubric::withCounts(),
        ]);
    }

    public function about(): void
    {
        $this->view('pages/about', [
            'title' => 'Sayt haqida — TezkorXabar',
            'description' => 'TezkorXabar onlayn matbuot portali haqida maʼlumot.',
            'rubrics' => Rubric::active(),
        ]);
    }

    /** Qidiruv tizimlari uchun ommaviy sahifalar ro'yxati */
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $base = Request::scheme() . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $urls = [url('/'), url('/yangiliklar'), url('/ruknlar'), url('/mualliflar'), url('/haqida'), url('/aloqa')];
        foreach (Rubric::active() as $r) {
            $urls[] = url('/rukn/' . $r['slug']);
        }
        foreach (News::latest(500) as $n) {
            $urls[] = url('/yangilik/' . $n['id'] . '/' . $n['slug']);
        }
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            echo '  <url><loc>' . e($base . $u) . "</loc></url>\n";
        }
        echo '</urlset>';
    }
}
