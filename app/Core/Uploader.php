<?php

declare(strict_types=1);

namespace App\Core;

/**
 * FAYL YUKLASH XAVFSIZLIGI.
 * 1) hajm, 2) kengaytma, 3) server aniqlagan MIME turi tekshiriladi;
 * 4) server tasodifiy nom beradi (foydalanuvchi nomi faqat ma'lumot sifatida saqlanadi);
 * 5) fayl public/ dan tashqaridagi storage/uploads ga joylanadi — u to'g'ridan-to'g'ri
 *    ochilmaydi va bajarilmaydi, faqat huquq tekshirilgandan keyin beriladi.
 */
class Uploader
{
    /** Fayl toifalari: ruxsat etilgan kengaytma => MIME turi, hajm chegarasi */
    public const KINDS = [
        'image' => ['ext' => ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'], 'max' => 2 * 1024 * 1024, 'label' => 'Rasm'],
        'pdf' => ['ext' => ['pdf' => 'application/pdf'], 'max' => 5 * 1024 * 1024, 'label' => 'PDF hujjat'],
        'video' => ['ext' => ['mp4' => 'video/mp4'], 'max' => 20 * 1024 * 1024, 'label' => 'Video'],
    ];

    public static function dir(): string
    {
        return ROOT . '/storage/uploads';
    }

    /**
     * Yuklangan faylni tekshiradi va saqlaydi.
     * @return array{kind:string, original_name:string, stored_name:string, mime:string, size:int}
     * @throws UploadException tekshiruvdan o'tmasa
     */
    public static function store(?array $file): array
    {
        if ($file === null || !isset($file['error']) || is_array($file['error'])) {
            throw new UploadException('Fayl tanlanmagan.');
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new UploadException('Fayl tanlanmagan.');
        }
        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new UploadException('Fayl hajmi server chegarasidan katta.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new UploadException('Faylni yuklashda xatolik yuz berdi.');
        }

        $original = self::cleanName((string) $file['name']);
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $kind = self::kindByExtension($ext);
        if ($kind === null) {
            throw new UploadException('Ruxsat etilmagan fayl turi. Faqat JPG, PNG, WEBP, PDF va MP4 qabul qilinadi.');
        }

        $rule = self::KINDS[$kind];
        $size = (int) $file['size'];
        if ($size <= 0 || $size > $rule['max']) {
            throw new UploadException(sprintf('%s hajmi %s dan oshmasligi kerak.', $rule['label'], format_size($rule['max'])));
        }

        // Kengaytma o'zgartirilgan bo'lishi mumkin — fayl mazmuni bo'yicha turini aniqlaymiz
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '';
        if ($mime !== $rule['ext'][$ext]) {
            throw new UploadException('Fayl mazmuni kengaytmasiga mos kelmadi (aniqlangan tur: ' . $mime . ').');
        }

        $stored = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!is_dir(self::dir())) {
            mkdir(self::dir(), 0750, true);
        }
        if (!move_uploaded_file($file['tmp_name'], self::dir() . '/' . $stored)) {
            throw new UploadException('Faylni saqlab bo‘lmadi.');
        }
        @chmod(self::dir() . '/' . $stored, 0640);

        return ['kind' => $kind, 'original_name' => $original, 'stored_name' => $stored, 'mime' => $mime, 'size' => $size];
    }

    public static function kindByExtension(string $ext): ?string
    {
        foreach (self::KINDS as $kind => $rule) {
            if (isset($rule['ext'][$ext])) {
                return $kind;
            }
        }
        return null;
    }

    public static function delete(string $storedName): void
    {
        // Faqat tasodifiy nom shakli: "../" kabi yo'l bilan boshqa faylni o'chirib bo'lmaydi
        if (preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|webp|pdf|mp4)$/', $storedName)) {
            $path = self::dir() . '/' . $storedName;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    private static function cleanName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        $name = preg_replace('/[\x00-\x1F\x7F]/u', '', $name) ?? '';
        return mb_substr($name, 0, 200) ?: 'fayl';
    }
}
