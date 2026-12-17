<?php

declare(strict_types=1);

namespace App\Core;

/**
 * CSV eksport.
 * - UTF-8 BOM: Excel o'zbekcha harflarni (o‘, g‘, ʼ) to'g'ri ko'rsatadi;
 * - ajratgich, qo'shtirnoq va yangi qatorlar fputcsv orqali qoidaga mos yoziladi;
 * - "=", "+", "-", "@" bilan boshlangan qiymat oldiga ' qo'yiladi:
 *   elektron jadval uni formula sifatida bajarmaydi (CSV inyeksiyasiga qarshi).
 */
class Csv
{
    public static function download(string $filename, array $headers, iterable $rows): never
    {
        $delimiter = (string) config('app.csv_delimiter', ';');

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $headers, $delimiter, '"', '', "\r\n");
        foreach ($rows as $row) {
            fputcsv($out, array_map([self::class, 'safe'], $row), $delimiter, '"', '', "\r\n");
        }
        fclose($out);
        exit;
    }

    public static function safe(mixed $value): string
    {
        $value = (string) $value;
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }
        return $value;
    }
}
