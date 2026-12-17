<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * MAVZUGA XOS ASOSIY JARAYON: yangilikni qoralamadan nashrgacha olib borish.
 *
 *   draft (qoralama) ──submit──► review (tahrir navbatida) ──approve──► approved ──publish──► published
 *        ▲                          │                                    │                      │
 *        │                       return (izoh majburiy)               return                archive
 *   returned (qaytarilgan) ◄────────┴────────────────────────────────────┘                      ▼
 *        └──────────submit──────► review                               published ◄─restore── archived
 *
 * Har bir o'tish:
 *  - ruxsat etilgan holatdan bo'lishi kerak (masalan, qoralamani to'g'ridan-to'g'ri nashr qilib bo'lmaydi);
 *  - rolga bog'liq (muxbir faqat yuboradi, tasdiqlash va nashr — muharrir/administrator);
 *  - tranzaksiyada bajariladi: yangilik holati va tahrir navbati tarixi birga yoziladi;
 *  - SELECT ... FOR UPDATE va "kutilgan holat" bilan takroriy/bir vaqtdagi so'rov aniqlanadi.
 */
class Workflow
{
    public const ACTIONS = [
        'submit' => ['from' => ['draft', 'returned'], 'to' => 'review', 'label' => 'Tahrirga yuborish', 'roles' => ['reporter', 'editor', 'admin']],
        'approve' => ['from' => ['review'], 'to' => 'approved', 'label' => 'Tasdiqlash', 'roles' => ['editor', 'admin']],
        'return' => ['from' => ['review', 'approved'], 'to' => 'returned', 'label' => 'Tuzatishga qaytarish', 'roles' => ['editor', 'admin']],
        'publish' => ['from' => ['approved'], 'to' => 'published', 'label' => 'Nashr qilish', 'roles' => ['editor', 'admin']],
        'archive' => ['from' => ['published'], 'to' => 'archived', 'label' => 'Arxivlash', 'roles' => ['editor', 'admin']],
        'restore' => ['from' => ['archived'], 'to' => 'published', 'label' => 'Arxivdan qaytarish', 'roles' => ['editor', 'admin']],
    ];

    /** Shu foydalanuvchi shu yangilik ustida bajara oladigan amallar (tugmalarni ko'rsatish uchun) */
    public static function available(array $news, array $user): array
    {
        $result = [];
        foreach (self::ACTIONS as $action => $rule) {
            if (self::deniedReason($action, $news, $user) === null) {
                $result[$action] = $rule['label'];
            }
        }
        return $result;
    }

    /** Amal taqiqlangan bo'lsa sababini qaytaradi, ruxsat bo'lsa null */
    public static function deniedReason(string $action, array $news, array $user): ?string
    {
        $rule = self::ACTIONS[$action] ?? null;
        if ($rule === null) {
            return 'Nomaʼlum amal.';
        }
        if (!in_array($user['role_code'], $rule['roles'], true)) {
            return 'Bu amal sizning rolingiz uchun ruxsat etilmagan.';
        }
        if ($user['role_code'] === 'reporter' && (int) $news['created_by'] !== (int) $user['id']) {
            return 'Faqat o‘zingiz yozgan yangilikni yubora olasiz.';
        }
        if (!in_array($news['status'], $rule['from'], true)) {
            return sprintf('«%s» holatidagi yangilikka «%s» amalini qo‘llab bo‘lmaydi.',
                News::STATUSES[$news['status']], $rule['label']);
        }
        // To'rt ko'z tamoyili: muharrir o'zi yozgan yangilikni o'zi tasdiqlay olmaydi
        if ($action === 'approve' && $user['role_code'] === 'editor' && (int) $news['created_by'] === (int) $user['id']) {
            return 'Muharrir o‘zi yozgan yangilikni tasdiqlay olmaydi — boshqa muharrir ko‘rib chiqishi kerak.';
        }
        return null;
    }

    /** Yuborishdan oldingi boshlanish sharti: yangilik to'liq tayyor bo'lishi kerak */
    public static function readinessProblems(array $news): array
    {
        $problems = [];
        if (mb_strlen(trim($news['body'])) < 300) {
            $problems[] = 'Yangilik matni kamida 300 ta belgidan iborat bo‘lishi kerak.';
        }
        if (empty($news['image_id'])) {
            $problems[] = 'Yangilikka kamida bitta rasm biriktirilishi kerak.';
        }
        return $problems;
    }

    /**
     * Holatni o'zgartirish.
     * @param string $expectedStatus forma ochilgan paytdagi holat (takroriy so'rovni aniqlash uchun)
     * @throws WorkflowException amal bajarilmasa (xabar foydalanuvchiga ko'rsatiladi)
     */
    public static function apply(int $newsId, string $action, array $user, string $comment, string $expectedStatus): string
    {
        $rule = self::ACTIONS[$action] ?? throw new WorkflowException('Nomaʼlum amal.');
        $comment = trim($comment);
        if ($action === 'return' && mb_strlen($comment) < 5) {
            throw new WorkflowException('Qaytarish sababini izohda yozing (kamida 5 ta belgi).');
        }
        if (mb_strlen($comment) > 500) {
            throw new WorkflowException('Izoh 500 ta belgidan oshmasligi kerak.');
        }

        $db = Database::pdo();
        $db->beginTransaction();
        try {
            // Qatorni qulflaymiz: boshqa so'rov tranzaksiya tugaguncha shu yangilikni o'zgartira olmaydi
            $stmt = $db->prepare('SELECT id, status, created_by, body FROM news WHERE id = ? FOR UPDATE');
            $stmt->execute([$newsId]);
            $row = $stmt->fetch();
            if (!$row) {
                throw new WorkflowException('Yangilik topilmadi.');
            }
            if ($row['status'] !== $expectedStatus) {
                throw new WorkflowException(sprintf(
                    'Yangilik holati allaqachon «%s» ga o‘zgargan (takroriy yoki eskirgan so‘rov). Sahifa yangilandi.',
                    News::STATUSES[$row['status']]
                ));
            }

            $news = News::find($newsId);
            $reason = self::deniedReason($action, $news, $user);
            if ($reason !== null) {
                throw new WorkflowException($reason);
            }
            if ($action === 'submit' && ($problems = self::readinessProblems($news))) {
                throw new WorkflowException('Yuborib bo‘lmaydi: ' . implode(' ', $problems));
            }

            $sql = 'UPDATE news SET status = ?' . ($rule['to'] === 'published' ? ', published_at = COALESCE(published_at, NOW())' : '')
                . ' WHERE id = ? AND status = ?';
            $upd = $db->prepare($sql);
            $upd->execute([$rule['to'], $newsId, $row['status']]);
            if ($upd->rowCount() !== 1) {
                throw new WorkflowException('Holatni o‘zgartirib bo‘lmadi, qayta urinib ko‘ring.');
            }

            $log = $db->prepare(
                'INSERT INTO news_reviews (news_id, actor_id, action, from_status, to_status, comment) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $log->execute([$newsId, $user['id'], $action, $row['status'], $rule['to'], $comment !== '' ? $comment : null]);

            $db->commit();
            return $rule['to'];
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
