<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;

/** Aloqa shaklidan kelgan xabarlar */
class ContactMessage extends Model
{
    public static function create(array $d, string $ip): int
    {
        return self::insert(
            'INSERT INTO contact_messages (name, email, message, ip) VALUES (?, ?, ?, ?)',
            [$d['name'], $d['email'], $d['message'], $ip]
        );
    }

    public static function setMailStatus(int $id, bool $ok, ?string $error): void
    {
        self::run(
            'UPDATE contact_messages SET mail_status = ?, mail_error = ? WHERE id = ?',
            [$ok ? 'sent' : 'failed', $error, $id]
        );
    }

    /** Yuborish tezligini cheklash uchun: shu IP dan oxirgi N daqiqadagi xabarlar soni */
    public static function recentCount(string $ip, int $minutes): int
    {
        return (int) self::value(
            'SELECT COUNT(*) FROM contact_messages WHERE ip = ? AND created_at > ?',
            [$ip, date('Y-m-d H:i:s', time() - $minutes * 60)]
        );
    }

    public static function paginate(string $q, string $status, int $page): array
    {
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(name LIKE ? OR email LIKE ? OR message LIKE ?)';
            array_push($params, self::like($q), self::like($q), self::like($q));
        }
        if (in_array($status, ['pending', 'sent', 'failed'], true)) {
            $where[] = 'mail_status = ?';
            $params[] = $status;
        }
        $sqlWhere = ' WHERE ' . implode(' AND ', $where);
        $total = (int) self::value('SELECT COUNT(*) FROM contact_messages' . $sqlWhere, $params);
        $pager = new Paginator($total, 15, $page);
        $rows = self::all(
            'SELECT * FROM contact_messages' . $sqlWhere . " ORDER BY id DESC LIMIT {$pager->perPage} OFFSET {$pager->offset}",
            $params
        );
        return [$rows, $pager];
    }

    public static function find(int $id): ?array
    {
        return self::one('SELECT * FROM contact_messages WHERE id = ?', [$id]);
    }

    public static function markRead(int $id): void
    {
        self::run('UPDATE contact_messages SET is_read = 1 WHERE id = ?', [$id]);
    }

    public static function unreadCount(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
    }
}
