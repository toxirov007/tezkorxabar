<?php

declare(strict_types=1);

namespace App\Models;

/**
 * YOZUVGA EGALIK VA ROL bo'yicha ruxsatlar. Har bir himoyalangan so'rovda
 * kontroller shu funksiyalarni serverda chaqiradi.
 *
 * | Amal                   | Administrator | Muharrir      | Muxbir                                 |
 * |------------------------|---------------|---------------|----------------------------------------|
 * | Ko'rish (boshqaruvda)  | hammasi       | hammasi       | faqat o'zi yaratgan                     |
 * | Tahrirlash             | arxivdan boshqa| arxivdan boshqa| o'ziniki, faqat qoralama/qaytarilgan  |
 * | O'chirish              | qoralama/qaytarilgan | qoralama/qaytarilgan | o'ziniki, qoralama/qaytarilgan |
 * | Nashr qilinganini      | o'chirilmaydi — arxivlanadi (tarix saqlanadi)                           |
 */
class NewsPolicy
{
    public static function isOwner(array $news, array $user): bool
    {
        return (int) $news['created_by'] === (int) $user['id'];
    }

    public static function canView(array $news, array $user): bool
    {
        return $user['role_code'] !== 'reporter' || self::isOwner($news, $user);
    }

    public static function canEdit(array $news, array $user): bool
    {
        if ($user['role_code'] === 'reporter') {
            return self::isOwner($news, $user) && in_array($news['status'], ['draft', 'returned'], true);
        }
        return $news['status'] !== 'archived';
    }

    public static function canDelete(array $news, array $user): bool
    {
        if (!in_array($news['status'], ['draft', 'returned'], true)) {
            return false;
        }
        return $user['role_code'] !== 'reporter' || self::isOwner($news, $user);
    }

    /** Fayl: nashr qilingan yangilikniki hammaga ochiq, qolganlari — ko'rish huquqi borlarga */
    public static function canViewFile(array $file, ?array $user): bool
    {
        if ($file['news_status'] === 'published') {
            return true;
        }
        if ($user === null) {
            return false;
        }
        return $user['role_code'] !== 'reporter' || (int) $file['news_owner'] === (int) $user['id'];
    }
}
