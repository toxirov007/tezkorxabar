<?php

declare(strict_types=1);

namespace App\Models;

/** Tahrir navbati va holat o'zgarishlari tarixi */
class Review extends Model
{
    public const ACTION_LABELS = [
        'submit' => 'Tahrirga yuborildi',
        'approve' => 'Tasdiqlandi',
        'return' => 'Tuzatishga qaytarildi',
        'publish' => 'Nashr qilindi',
        'archive' => 'Arxivlandi',
        'restore' => 'Arxivdan qaytarildi',
    ];

    public static function history(int $newsId): array
    {
        return self::all(
            'SELECT nr.*, u.full_name AS actor_name, r.name AS actor_role
             FROM news_reviews nr JOIN users u ON u.id = nr.actor_id JOIN roles r ON r.id = u.role_id
             WHERE nr.news_id = ? ORDER BY nr.created_at DESC, nr.id DESC',
            [$newsId]
        );
    }

    /**
     * Navbat: ko'rib chiqilishi kerak (review) va nashrga tayyor (approved) yangiliklar.
     * Eng uzoq kutganlari birinchi turadi; kutish vaqti soatlarda hisoblanadi.
     */
    public static function queue(string $status, int $rubricId): array
    {
        $where = "n.status IN ('review','approved')";
        $params = [];
        if ($status === 'review' || $status === 'approved') {
            $where = 'n.status = ?';
            $params[] = $status;
        }
        if ($rubricId > 0) {
            $where .= ' AND n.rubric_id = ?';
            $params[] = $rubricId;
        }
        return self::all(
            "SELECT n.id, n.title, n.status, n.created_by, r.name AS rubric_name, a.full_name AS author_name,
                    sub.sent_at, TIMESTAMPDIFF(HOUR, sub.sent_at, NOW()) AS waiting_hours
             FROM news n
             JOIN rubrics r ON r.id = n.rubric_id
             JOIN authors a ON a.id = n.author_id
             JOIN (SELECT news_id, MAX(created_at) AS sent_at FROM news_reviews GROUP BY news_id) sub ON sub.news_id = n.id
             WHERE {$where}
             ORDER BY sub.sent_at ASC",
            $params
        );
    }

    public static function recent(int $limit = 10): array
    {
        return self::all(
            "SELECT nr.*, n.title, u.full_name AS actor_name
             FROM news_reviews nr JOIN news n ON n.id = nr.news_id JOIN users u ON u.id = nr.actor_id
             ORDER BY nr.created_at DESC, nr.id DESC LIMIT {$limit}"
        );
    }
}
