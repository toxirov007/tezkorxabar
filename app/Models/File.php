<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;
use App\Core\Uploader;

/** Yangiliklarga biriktirilgan fayllar (rasm, PDF, video) metamaʼlumotlari */
class File extends Model
{
    public static function find(int $id): ?array
    {
        return self::one(
            'SELECT f.*, n.status AS news_status, n.created_by AS news_owner, n.title AS news_title
             FROM files f LEFT JOIN news n ON n.id = f.news_id WHERE f.id = ?',
            [$id]
        );
    }

    public static function forNews(int $newsId): array
    {
        return self::all('SELECT * FROM files WHERE news_id = ? ORDER BY kind, id DESC', [$newsId]);
    }

    public static function search(string $q, string $kind, array $user, int $page): array
    {
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(f.original_name LIKE ? OR f.title LIKE ?)';
            $params[] = self::like($q);
            $params[] = self::like($q);
        }
        if (isset(Uploader::KINDS[$kind])) {
            $where[] = 'f.kind = ?';
            $params[] = $kind;
        }
        if ($user['role_code'] === 'reporter') {
            $where[] = 'n.created_by = ?';
            $params[] = (int) $user['id'];
        }
        $from = ' FROM files f LEFT JOIN news n ON n.id = f.news_id WHERE ' . implode(' AND ', $where);
        $total = (int) self::value('SELECT COUNT(*)' . $from, $params);
        $pager = new Paginator($total, 20, $page);
        $rows = self::all(
            'SELECT f.*, n.title AS news_title, n.status AS news_status' . $from
            . " ORDER BY f.id DESC LIMIT {$pager->perPage} OFFSET {$pager->offset}",
            $params
        );
        return [$rows, $pager];
    }

    public static function create(int $newsId, array $stored, string $title, int $userId): int
    {
        return self::insert(
            'INSERT INTO files (news_id, kind, title, original_name, stored_name, mime, size, uploaded_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$newsId, $stored['kind'], $title !== '' ? $title : null, $stored['original_name'],
             $stored['stored_name'], $stored['mime'], $stored['size'], $userId]
        );
    }

    /**
     * Faylni almashtirish: avval bazadagi qayd yangilanadi, so'ng eski fayl diskdan o'chiriladi.
     * Baza xatosi bo'lsa yangi fayl o'chiriladi — baza va disk holati mos qoladi.
     */
    public static function replace(array $old, array $stored, string $title): void
    {
        try {
            self::run(
                'UPDATE files SET kind = ?, title = ?, original_name = ?, stored_name = ?, mime = ?, size = ? WHERE id = ?',
                [$stored['kind'], $title !== '' ? $title : $old['title'], $stored['original_name'],
                 $stored['stored_name'], $stored['mime'], $stored['size'], $old['id']]
            );
        } catch (\Throwable $e) {
            Uploader::delete($stored['stored_name']);
            throw $e;
        }
        Uploader::delete($old['stored_name']);
    }

    public static function delete(array $file): void
    {
        self::run('DELETE FROM files WHERE id = ?', [$file['id']]);
        Uploader::delete($file['stored_name']);
    }
}
