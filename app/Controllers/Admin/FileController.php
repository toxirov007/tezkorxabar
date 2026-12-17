<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\UploadException;
use App\Core\Uploader;
use App\Models\File;
use App\Models\News;
use App\Models\NewsPolicy;

/** Fayllarni yuklash, almashtirish, olib tashlash va qidirish */
class FileController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $q = mb_substr(Request::str('q'), 0, 100);
        $kind = Request::str('kind');
        [$items, $pager] = File::search($q, $kind, $user, Request::int('page', 1));

        $this->adminView('admin/files/index', [
            'title' => 'Fayllar',
            'user' => $user,
            'items' => $items,
            'pager' => $pager,
            'q' => $q,
            'kind' => $kind,
        ]);
    }

    public function upload(int $newsId): void
    {
        $user = $this->requireLogin();
        $news = News::find($newsId) ?? $this->notFound('Yangilik topilmadi.');
        if (!NewsPolicy::canEdit($news, $user)) {
            $this->deny('Bu yangilikka fayl biriktirish huquqingiz yo‘q.');
        }
        $title = mb_substr(Request::str('title'), 0, 150);
        try {
            $stored = Uploader::store($_FILES['file'] ?? null);
            File::create($newsId, $stored, $title, (int) $user['id']);
            flash('ok', Uploader::KINDS[$stored['kind']]['label'] . ' yuklandi: ' . $stored['original_name']);
        } catch (UploadException $e) {
            flash('xato', $e->getMessage());
        }
        redirect('/admin/yangiliklar/' . $newsId . '#fayllar');
    }

    public function replace(int $id): void
    {
        [$user, $file] = $this->authorize($id);
        try {
            $stored = Uploader::store($_FILES['file'] ?? null);
            if ($stored['kind'] !== $file['kind']) {
                Uploader::delete($stored['stored_name']);
                throw new UploadException('Faylni faqat shu turdagi fayl bilan almashtirish mumkin (' . Uploader::KINDS[$file['kind']]['label'] . ').');
            }
            File::replace($file, $stored, mb_substr(Request::str('title'), 0, 150));
            flash('ok', 'Fayl almashtirildi.');
        } catch (UploadException $e) {
            flash('xato', $e->getMessage());
        }
        redirect('/admin/yangiliklar/' . $file['news_id'] . '#fayllar');
    }

    public function destroy(int $id): void
    {
        [, $file] = $this->authorize($id);
        File::delete($file);
        flash('ok', 'Fayl olib tashlandi: ' . $file['original_name']);
        redirect('/admin/yangiliklar/' . $file['news_id'] . '#fayllar');
    }

    /** Fayl ustida amal: foydalanuvchi shu yangilikni tahrirlay olishi shart */
    private function authorize(int $id): array
    {
        $user = $this->requireLogin();
        $file = File::find($id) ?? $this->notFound('Fayl topilmadi.');
        $news = $file['news_id'] ? News::find((int) $file['news_id']) : null;
        if ($news === null || !NewsPolicy::canEdit($news, $user)) {
            $this->deny('Bu fayl ustida amal bajarish huquqingiz yo‘q.');
        }
        return [$user, $file];
    }
}
