<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Models\ContactMessage;

/** Aloqa shaklidan kelgan xabarlar — administrator ko'radi */
class MessageController extends Controller
{
    public function index(): void
    {
        $user = $this->requireRole('admin');
        $q = mb_substr(Request::str('q'), 0, 100);
        $status = Request::str('status');
        [$items, $pager] = ContactMessage::paginate($q, $status, Request::int('page', 1));
        $this->adminView('admin/messages/index', compact('user', 'items', 'pager', 'q', 'status') + ['title' => 'Aloqa xabarlari']);
    }

    public function show(int $id): void
    {
        $user = $this->requireRole('admin');
        $message = ContactMessage::find($id) ?? $this->notFound();
        ContactMessage::markRead($id);
        $this->adminView('admin/messages/show', ['title' => 'Xabar #' . $id, 'user' => $user, 'message' => $message]);
    }
}
