<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ErrorHandler;
use App\Core\Mailer;
use App\Core\Request;
use App\Core\Validator;
use App\Models\ContactMessage;

/**
 * ALOQA SHAKLI: xabar avval bazaga yoziladi, keyin SMTP orqali yuboriladi.
 * Pochta ishlamasa ham xabar yo'qolmaydi (holati "failed" bo'lib qoladi).
 */
class ContactController extends Controller
{
    private const LIMIT = 3;          // 10 daqiqada bitta IP dan ko'pi bilan 3 ta xabar
    private const WINDOW_MINUTES = 10;

    public function form(): void
    {
        $this->view('pages/contact', [
            'title' => 'Aloqa — TezkorXabar',
            'description' => 'TezkorXabar tahririyatiga taklif, fikr va yangilik yuborish.',
        ]);
    }

    public function send(): void
    {
        $data = [
            'name' => Request::str('name'),
            'email' => Request::str('email'),
            'message' => Request::str('message'),
        ];
        $v = Validator::make($data, [
            'name' => ['required', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'min:10', 'max:3000'],
        ], ['name' => 'Ism', 'email' => 'Elektron pochta', 'message' => 'Xabar']);

        if ($v->fails()) {
            $this->backWithErrors($v->errors(), '/aloqa');
        }

        $ip = Request::ip();
        if (ContactMessage::recentCount($ip, self::WINDOW_MINUTES) >= self::LIMIT) {
            flash('xato', 'Siz juda ko‘p xabar yubordingiz. Iltimos, 10 daqiqadan keyin qayta urinib ko‘ring.');
            redirect('/aloqa');
        }

        $id = ContactMessage::create($data, $ip);

        // Qabul qiluvchi manzil faqat server sozlamasidan olinadi — foydalanuvchi uni o'zgartira olmaydi
        $result = (new Mailer())->send(
            (string) config('mail.admin_to'),
            'Saytdan yangi xabar: ' . $data['name'],
            "Ism: {$data['name']}\nEmail: {$data['email']}\nIP: {$ip}\nVaqt: " . date('d.m.Y H:i') .
            "\n\n{$data['message']}\n\n— TezkorXabar aloqa shakli (xabar #{$id})",
            $data['email']
        );
        ContactMessage::setMailStatus($id, $result['ok'], $result['error']);
        if (!$result['ok']) {
            ErrorHandler::log('SMTP xatosi (xabar #' . $id . '): ' . $result['error']);
        }

        flash('ok', 'Rahmat! Xabaringiz qabul qilindi. Tahririyat tez orada javob beradi.');
        redirect('/aloqa');
    }
}
