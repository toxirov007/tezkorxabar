<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Paginator;

class User extends Model
{
    private const SELECT = 'SELECT u.*, r.code AS role_code, r.name AS role_name
                            FROM users u JOIN roles r ON r.id = u.role_id';

    public static function find(int $id): ?array
    {
        return self::one(self::SELECT . ' WHERE u.id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return self::one(self::SELECT . ' WHERE u.email = ?', [mb_strtolower($email)]);
    }

    public static function emailTaken(string $email, int $exceptId = 0): bool
    {
        return (bool) self::value('SELECT 1 FROM users WHERE email = ? AND id <> ?', [mb_strtolower($email), $exceptId]);
    }

    public static function roles(): array
    {
        return self::all('SELECT * FROM roles ORDER BY id');
    }

    public static function roleId(string $code): int
    {
        return (int) self::value('SELECT id FROM roles WHERE code = ?', [$code]);
    }

    public static function paginate(string $q, string $role, int $page): array
    {
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(u.full_name LIKE ? OR u.email LIKE ?)';
            $params[] = self::like($q);
            $params[] = self::like($q);
        }
        if ($role !== '') {
            $where[] = 'r.code = ?';
            $params[] = $role;
        }
        $sqlWhere = ' WHERE ' . implode(' AND ', $where);
        $total = (int) self::value('SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id' . $sqlWhere, $params);
        $pager = new Paginator($total, 15, $page);
        $rows = self::all(self::SELECT . $sqlWhere . " ORDER BY u.id LIMIT {$pager->perPage} OFFSET {$pager->offset}", $params);
        return [$rows, $pager];
    }

    public static function create(array $data): int
    {
        return self::insert(
            'INSERT INTO users (role_id, full_name, email, password_hash, is_active) VALUES (?, ?, ?, ?, ?)',
            [
                $data['role_id'],
                $data['full_name'],
                mb_strtolower($data['email']),
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['is_active'] ?? 1,
            ]
        );
    }

    public static function update(int $id, array $data): void
    {
        self::run(
            'UPDATE users SET role_id = ?, full_name = ?, email = ?, is_active = ? WHERE id = ?',
            [$data['role_id'], $data['full_name'], mb_strtolower($data['email']), $data['is_active'], $id]
        );
    }

    /** Profil: foydalanuvchi faqat ismini o'zgartira oladi (rolini emas) */
    public static function updateName(int $id, string $name): void
    {
        self::run('UPDATE users SET full_name = ? WHERE id = ?', [$name, $id]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        self::run('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function touchLogin(int $id): void
    {
        self::run('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$id]);
    }

    /** Parol algoritmi yangilangan bo'lsa xeshni qayta hisoblash */
    public static function rehashIfNeeded(array $user, string $password): void
    {
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            self::updatePassword((int) $user['id'], $password);
        }
    }
}
