<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Review;
use App\Models\Rubric;

/** "Tahrir navbati" bo'limi: muharrir ko'rib chiqishi kerak bo'lgan yangiliklar */
class ReviewController extends Controller
{
    public function index(): void
    {
        $user = $this->requireRole('editor', 'admin');
        $status = Request::str('status');
        $rubric = Request::int('rubric');

        $this->adminView('admin/review/index', [
            'title' => 'Tahrir navbati',
            'user' => $user,
            'queue' => Review::queue($status, $rubric),
            'recent' => Review::recent(15),
            'status' => $status,
            'rubric' => $rubric,
            'rubrics' => Rubric::options(),
        ]);
    }
}
