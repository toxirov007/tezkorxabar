<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;

/**
 * Yangiliklar modeli: ro'yxat, qidiruv, filtr, saralash, sahifalash va CRUD.
 */
class News extends Model
{
    public const STATUSES = [
        'draft' => 'Qoralama',
        'review' => 'Tahrir navbatida',
        'returned' => 'Qaytarilgan',
        'approved' => 'Tasdiqlangan',
        'published' => 'Nashr qilingan',
        'archived' => 'Arxivda',
    ];

    /**
     * Saralash: foydalanuvchi faqat kalitni tanlaydi, SQL qismi shu ro'yxatdan olinadi.
     * Shu sababli "ORDER BY" ga begona ifoda kiritib bo'lmaydi.
     */
    public const SORTS = [
        'new' => ['Avval yangilari', 'COALESCE(n.published_at, n.created_at) DESC, n.id DESC'],
        'old' => ['Avval eskilari', 'COALESCE(n.published_at, n.created_at) ASC, n.id ASC'],
        'popular' => ['Ko‘p o‘qilgan', 'n.views DESC, n.id DESC'],
        'title' => ['Sarlavha (A–Z)', 'n.title ASC'],
    ];

    private const SELECT = "SELECT n.*, r.name AS rubric_name, r.slug AS rubric_slug,
                                   a.full_name AS author_name, u.full_name AS creator_name,
                                   (SELECT f.id FROM files f WHERE f.news_id = n.id AND f.kind = 'image'
                                    ORDER BY f.id DESC LIMIT 1) AS image_id
                            FROM news n
                            JOIN rubrics r ON r.id = n.rubric_id
                            JOIN authors a ON a.id = n.author_id
                            JOIN users u ON u.id = n.created_by";

    // ------------------------------------------------------------------
    // Ommaviy sahifalar uchun (faqat nashr qilingan yangiliklar)
    // ------------------------------------------------------------------

    public static function latest(int $limit, int $offset = 0): array
    {
        return self::all(self::SELECT . " WHERE n.status = 'published'
            ORDER BY n.published_at DESC, n.id DESC LIMIT {$limit} OFFSET {$offset}");
    }

    public static function featured(int $limit): array
    {
        return self::all(self::SELECT . " WHERE n.status = 'published' AND n.is_featured = 1
            ORDER BY n.published_at DESC LIMIT {$limit}");
    }

    public static function popular(int $limit): array
    {
        return self::all(self::SELECT . " WHERE n.status = 'published'
            ORDER BY n.views DESC LIMIT {$limit}");
    }

    public static function related(int $rubricId, int $excludeId, int $limit = 5): array
    {
        return self::all(self::SELECT . " WHERE n.status = 'published' AND n.rubric_id = ? AND n.id <> ?
            ORDER BY n.published_at DESC LIMIT {$limit}", [$rubricId, $excludeId]);
    }

    /**
     * Ommaviy ro'yxat: matnli qidiruv + 2 ta filtr (rukn, muallif) + saralash + sahifalash.
     */
    public static function publicSearch(array $f, int $page, int $perPage = 9): array
    {
        [$where, $params] = self::filters($f);
        $where[] = "n.status = 'published'";
        return self::paginateWhere($where, $params, $f['sort'] ?? 'new', $page, $perPage);
    }

    /** Sarlavha bo'yicha tezkor takliflar (JavaScript qidiruvi uchun) */
    public static function suggest(string $q, int $limit = 6): array
    {
        return self::all(
            "SELECT n.id, n.title, r.name AS rubric_name FROM news n JOIN rubrics r ON r.id = n.rubric_id
             WHERE n.status = 'published' AND n.title LIKE ?
             ORDER BY n.published_at DESC LIMIT {$limit}",
            [self::like($q)]
        );
    }

    public static function findPublished(int $id): ?array
    {
        return self::one(self::SELECT . " WHERE n.id = ? AND n.status = 'published'", [$id]);
    }

    public static function incrementViews(int $id): void
    {
        self::run('UPDATE news SET views = views + 1 WHERE id = ?', [$id]);
    }

    // ------------------------------------------------------------------
    // Boshqaruv paneli uchun
    // ------------------------------------------------------------------

    /**
     * Boshqaruv ro'yxati. Muxbir faqat o'zi yaratgan yangiliklarni ko'radi —
     * bu shart SQL so'roviga serverda qo'shiladi.
     */
    public static function adminSearch(array $f, array $user, int $page, int $perPage = 15): array
    {
        [$where, $params] = self::adminWhere($f, $user);
        return self::paginateWhere($where, $params, $f['sort'] ?? 'new', $page, $perPage);
    }

    /** CSV eksport: joriy filtrga mos BARCHA yozuvlar (faqat joriy sahifa emas) */
    public static function adminExport(array $f, array $user): array
    {
        [$where, $params] = self::adminWhere($f, $user);
        $order = self::SORTS[$f['sort'] ?? 'new'][1] ?? self::SORTS['new'][1];
        return self::all(self::SELECT . ' WHERE ' . implode(' AND ', $where) . " ORDER BY {$order}", $params);
    }

    private static function adminWhere(array $f, array $user): array
    {
        [$where, $params] = self::filters($f);
        if (($f['status'] ?? '') !== '' && isset(self::STATUSES[$f['status']])) {
            $where[] = 'n.status = ?';
            $params[] = $f['status'];
        }
        if ($user['role_code'] === 'reporter') {
            $where[] = 'n.created_by = ?';
            $params[] = (int) $user['id'];
        }
        return [$where, $params];
    }

    /** Umumiy filtrlar: matn, rukn, muallif, sana oralig'i */
    private static function filters(array $f): array
    {
        $where = ['1=1'];
        $params = [];
        $q = trim((string) ($f['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(n.title LIKE ? OR n.summary LIKE ?)';
            $params[] = self::like($q);
            $params[] = self::like($q);
        }
        if (!empty($f['rubric'])) {
            $where[] = 'n.rubric_id = ?';
            $params[] = (int) $f['rubric'];
        }
        if (!empty($f['author'])) {
            $where[] = 'n.author_id = ?';
            $params[] = (int) $f['author'];
        }
        if (!empty($f['from'])) {
            $where[] = 'DATE(COALESCE(n.published_at, n.created_at)) >= ?';
            $params[] = $f['from'];
        }
        if (!empty($f['to'])) {
            $where[] = 'DATE(COALESCE(n.published_at, n.created_at)) <= ?';
            $params[] = $f['to'];
        }
        return [$where, $params];
    }

    private static function paginateWhere(array $where, array $params, string $sort, int $page, int $perPage): array
    {
        $sqlWhere = ' WHERE ' . implode(' AND ', $where);
        $total = (int) self::value(
            'SELECT COUNT(*) FROM news n JOIN rubrics r ON r.id = n.rubric_id JOIN authors a ON a.id = n.author_id'
            . $sqlWhere,
            $params
        );
        $pager = new Paginator($total, $perPage, $page);
        $order = (self::SORTS[$sort] ?? self::SORTS['new'])[1];
        $rows = self::all(
            self::SELECT . $sqlWhere . " ORDER BY {$order} LIMIT {$pager->perPage} OFFSET {$pager->offset}",
            $params
        );
        return [$rows, $pager];
    }

    public static function find(int $id): ?array
    {
        return self::one(self::SELECT . ' WHERE n.id = ?', [$id]);
    }

    public static function countByStatus(?int $userId = null): array
    {
        $sql = 'SELECT status, COUNT(*) AS c FROM news';
        $params = [];
        if ($userId !== null) {
            $sql .= ' WHERE created_by = ?';
            $params[] = $userId;
        }
        $rows = self::all($sql . ' GROUP BY status', $params);
        $result = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($rows as $row) {
            $result[$row['status']] = (int) $row['c'];
        }
        return $result;
    }

    public static function create(array $d, int $userId): int
    {
        $id = self::insert(
            'INSERT INTO news (rubric_id, author_id, created_by, title, slug, summary, body, is_featured)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$d['rubric_id'], $d['author_id'], $userId, $d['title'], 'tmp-' . bin2hex(random_bytes(8)),
             $d['summary'], $d['body'], $d['is_featured'] ?? 0]
        );
        self::run('UPDATE news SET slug = ? WHERE id = ?', [self::uniqueSlug($d['title'], $id), $id]);
        return $id;
    }

    public static function update(int $id, array $d): void
    {
        self::run(
            'UPDATE news SET rubric_id = ?, author_id = ?, title = ?, slug = ?, summary = ?, body = ?, is_featured = ?
             WHERE id = ?',
            [$d['rubric_id'], $d['author_id'], $d['title'], self::uniqueSlug($d['title'], $id),
             $d['summary'], $d['body'], $d['is_featured'] ?? 0, $id]
        );
    }

    /** O'chirish: avval diskdagi fayllar, keyin bazadagi yozuv (fayl qaydlari CASCADE bilan o'chadi) */
    public static function delete(int $id): void
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $files = File::forNews($id);
            self::run('DELETE FROM news WHERE id = ?', [$id]);
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        foreach ($files as $file) {
            \App\Core\Uploader::delete($file['stored_name']);
        }
    }

    private static function uniqueSlug(string $title, int $id): string
    {
        $slug = self::slugify($title);
        $taken = self::value('SELECT 1 FROM news WHERE slug = ? AND id <> ?', [$slug, $id]);
        return $taken ? $slug . '-' . $id : $slug;
    }

    public static function readingMinutes(string $body): int
    {
        $words = count(preg_split('/\s+/u', trim($body)) ?: []);
        return max(1, (int) ceil($words / 180));
    }
}
