<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Uploader;
use App\Models\File;
use App\Models\NewsPolicy;

/**
 * Fayllarni berish. Fayllar public/ dan tashqarida saqlanadi, shuning uchun
 * ularga faqat shu kontroller orqali — huquq tekshirilgandan keyin murojaat qilinadi.
 */
class FileController extends Controller
{
    public function show(int $id): void
    {
        $file = File::find($id);
        if ($file === null) {
            $this->notFound('Fayl topilmadi.');
        }
        if (!NewsPolicy::canViewFile($file, Auth::user())) {
            $this->deny('Bu faylni ko‘rish uchun ruxsatingiz yo‘q.');
        }
        $path = Uploader::dir() . '/' . $file['stored_name'];
        if (!is_file($path)) {
            $this->notFound('Fayl diskda topilmadi.');
        }

        $size = filesize($path);
        $start = 0;
        $end = $size - 1;

        header('Content-Type: ' . $file['mime']);
        header('X-Content-Type-Options: nosniff');
        header("Content-Disposition: inline; filename*=UTF-8''" . rawurlencode($file['original_name']));
        header('Accept-Ranges: bytes');
        header('Cache-Control: ' . ($file['news_status'] === 'published' ? 'public, max-age=86400' : 'private, no-store'));

        // Video ichida oldinga o'tish uchun qisman yuklash (HTTP Range)
        if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
            if ($m[1] !== '') {
                $start = (int) $m[1];
                $end = $m[2] !== '' ? min((int) $m[2], $size - 1) : $size - 1;
            } elseif ($m[2] !== '') {
                $start = max(0, $size - (int) $m[2]);
            }
            if ($start > $end || $start >= $size) {
                http_response_code(416);
                header("Content-Range: bytes */{$size}");
                return;
            }
            http_response_code(206);
            header("Content-Range: bytes {$start}-{$end}/{$size}");
        }
        header('Content-Length: ' . ($end - $start + 1));

        $fh = fopen($path, 'rb');
        fseek($fh, $start);
        $left = $end - $start + 1;
        while ($left > 0 && !feof($fh)) {
            $chunk = fread($fh, (int) min(65536, $left));
            echo $chunk;
            $left -= strlen($chunk);
            flush();
        }
        fclose($fh);
    }
}
