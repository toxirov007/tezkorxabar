<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * MODEL qatlami uchun asos. Barcha SQL so'rovlar faqat modellarda yoziladi
 * va har doim tayyorlangan (prepared) so'rov + parametrlar orqali bajariladi.
 */
abstract class Model
{
    protected static function db(): PDO
    {
        return Database::pdo();
    }

    protected static function one(string $sql, array $params = []): ?array
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    protected static function all(string $sql, array $params = []): array
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected static function value(string $sql, array $params = []): mixed
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    protected static function run(string $sql, array $params = []): int
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    protected static function insert(string $sql, array $params = []): int
    {
        self::run($sql, $params);
        return (int) self::db()->lastInsertId();
    }

    /** LIKE uchun % va _ belgilarini oddiy matn sifatida qidirish */
    protected static function like(string $text): string
    {
        return '%' . addcslashes($text, '%_\\') . '%';
    }

    /**
     * Lotin harfli manzil qismi (slug) yasash: "O'zbekiston bo'ylab" -> "ozbekiston-boylab"
     */
    public static function slugify(string $text): string
    {
        $map = [
            'oʻ' => 'o', 'gʻ' => 'g', "o'" => 'o', "g'" => 'g', 'o‘' => 'o', 'g‘' => 'g', 'o’' => 'o', 'g’' => 'g',
            'sh' => 'sh', 'ch' => 'ch',
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'j',
            'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
            'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'x', 'ц' => 's',
            'ч' => 'ch', 'ш' => 'sh', 'ъ' => '', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'ў' => 'o', 'қ' => 'q', 'ғ' => 'g', 'ҳ' => 'h',
        ];
        $text = mb_strtolower($text);
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        $text = trim($text, '-');
        return mb_substr($text, 0, 180) ?: 'yangilik';
    }
}
