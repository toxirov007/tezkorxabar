<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;

/** Ruknlar (yangilik kategoriyalari) */
class Rubric extends Model
{
    public static function active(): array
    {
        return self::all('SELECT * FROM rubrics WHERE is_active = 1 ORDER BY sort_order, name');
    }

    public static function options(): array
    {
        return self::all('SELECT id, name FROM rubrics ORDER BY sort_order, name');
    }

    /** Ommaviy "Ruknlar" bo'limi: har bir ruknda nechta nashr qilingan yangilik borligi */
    public static function withCounts(): array
    {
        return self::all(
            "SELECT r.*, COUNT(n.id) AS news_count, MAX(n.published_at) AS last_published
             FROM rubrics r
             LEFT JOIN news n ON n.rubric_id = r.id AND n.status = 'published'
             WHERE r.is_active = 1
             GROUP BY r.id
             ORDER BY r.sort_order, r.name"
        );
    }

    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM rubrics WHERE id = ?', [$id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return self::one('SELECT * FROM rubrics WHERE slug = ? AND is_active = 1', [$slug]);
    }

    public static function paginate(string $q, int $page): array
    {
        $params = [];
        $where = '';
        if ($q !== '') {
            $where = ' WHERE r.name LIKE ? OR r.description LIKE ?';
            $params = [self::like($q), self::like($q)];
        }
        $total = (int) self::value('SELECT COUNT(*) FROM rubrics r' . $where, $params);
        $pager = new Paginator($total, 15, $page);
        $rows = self::all(
            'SELECT r.*, (SELECT COUNT(*) FROM news n WHERE n.rubric_id = r.id) AS news_count
             FROM rubrics r' . $where . " ORDER BY r.sort_order, r.name LIMIT {$pager->perPage} OFFSET {$pager->offset}",
            $params
        );
        return [$rows, $pager];
    }

    public static function nameTaken(string $name, string $slug, int $exceptId = 0): bool
    {
        return (bool) self::value('SELECT 1 FROM rubrics WHERE (name = ? OR slug = ?) AND id <> ?', [$name, $slug, $exceptId]);
    }

    public static function create(array $d): int
    {
        return self::insert(
            'INSERT INTO rubrics (name, slug, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)',
            [$d['name'], $d['slug'], $d['description'] ?: null, $d['sort_order'], $d['is_active']]
        );
    }

    public static function update(int $id, array $d): void
    {
        self::run(
            'UPDATE rubrics SET name = ?, slug = ?, description = ?, sort_order = ?, is_active = ? WHERE id = ?',
            [$d['name'], $d['slug'], $d['description'] ?: null, $d['sort_order'], $d['is_active'], $id]
        );
    }

    public static function newsCount(int $id): int
    {
        return (int) self::value('SELECT COUNT(*) FROM news WHERE rubric_id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM rubrics WHERE id = ?', [$id]);
    }
}
