<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;

/** Mualliflar */
class Author extends Model
{
    /** Ommaviy "Mualliflar" bo'limi */
    public static function publicList(): array
    {
        return self::all(
            "SELECT a.*, COUNT(n.id) AS news_count, COALESCE(SUM(n.views), 0) AS total_views
             FROM authors a
             LEFT JOIN news n ON n.author_id = a.id AND n.status = 'published'
             WHERE a.is_active = 1
             GROUP BY a.id
             ORDER BY news_count DESC, a.full_name"
        );
    }

    public static function options(): array
    {
        return self::all('SELECT id, full_name FROM authors WHERE is_active = 1 ORDER BY full_name');
    }

    public static function find(int $id): ?array
    {
        return self::one(
            'SELECT a.*, u.email AS user_email FROM authors a LEFT JOIN users u ON u.id = a.user_id WHERE a.id = ?',
            [$id]
        );
    }

    public static function findByUser(int $userId): ?array
    {
        return self::one('SELECT * FROM authors WHERE user_id = ?', [$userId]);
    }

    public static function paginate(string $q, string $active, int $page): array
    {
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(a.full_name LIKE ? OR a.position LIKE ?)';
            $params[] = self::like($q);
            $params[] = self::like($q);
        }
        if ($active === '1' || $active === '0') {
            $where[] = 'a.is_active = ?';
            $params[] = (int) $active;
        }
        $sqlWhere = ' WHERE ' . implode(' AND ', $where);
        $total = (int) self::value('SELECT COUNT(*) FROM authors a' . $sqlWhere, $params);
        $pager = new Paginator($total, 15, $page);
        $rows = self::all(
            'SELECT a.*, u.email AS user_email, (SELECT COUNT(*) FROM news n WHERE n.author_id = a.id) AS news_count
             FROM authors a LEFT JOIN users u ON u.id = a.user_id' . $sqlWhere .
            " ORDER BY a.full_name LIMIT {$pager->perPage} OFFSET {$pager->offset}",
            $params
        );
        return [$rows, $pager];
    }

    /** Hali muallif profiliga bog'lanmagan muxbir hisoblari */
    public static function freeReporters(int $includeUserId = 0): array
    {
        return self::all(
            "SELECT u.id, u.full_name, u.email FROM users u JOIN roles r ON r.id = u.role_id
             WHERE r.code IN ('reporter','editor')
               AND (u.id NOT IN (SELECT user_id FROM authors WHERE user_id IS NOT NULL) OR u.id = ?)
             ORDER BY u.full_name",
            [$includeUserId]
        );
    }

    public static function userTaken(int $userId, int $exceptId = 0): bool
    {
        return (bool) self::value('SELECT 1 FROM authors WHERE user_id = ? AND id <> ?', [$userId, $exceptId]);
    }

    public static function create(array $d): int
    {
        return self::insert(
            'INSERT INTO authors (user_id, full_name, position, bio, is_active) VALUES (?, ?, ?, ?, ?)',
            [$d['user_id'] ?: null, $d['full_name'], $d['position'] ?: null, $d['bio'] ?: null, $d['is_active']]
        );
    }

    public static function update(int $id, array $d): void
    {
        self::run(
            'UPDATE authors SET user_id = ?, full_name = ?, position = ?, bio = ?, is_active = ? WHERE id = ?',
            [$d['user_id'] ?: null, $d['full_name'], $d['position'] ?: null, $d['bio'] ?: null, $d['is_active'], $id]
        );
    }

    public static function newsCount(int $id): int
    {
        return (int) self::value('SELECT COUNT(*) FROM news WHERE author_id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM authors WHERE id = ?', [$id]);
    }
}
