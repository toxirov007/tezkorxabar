<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ContactMessage;
use App\Models\News;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $isReporter = $user['role_code'] === 'reporter';

        // "Mening yangiliklarim": rolidan qat'i nazar faqat o'zi yaratganlari
        [$mine] = News::adminSearch(['sort' => 'new'], array_merge($user, ['role_code' => 'reporter']), 1, 6);

        $this->adminView('admin/dashboard', [
            'title' => 'Boshqaruv paneli',
            'user' => $user,
            'counts' => News::countByStatus($isReporter ? (int) $user['id'] : null),
            'mine' => $mine,
            'queue' => $isReporter ? [] : Review::queue('', 0),
            'recent' => $isReporter ? [] : Review::recent(8),
            'unread' => $user['role_code'] === 'admin' ? ContactMessage::unreadCount() : 0,
        ]);
    }
}
