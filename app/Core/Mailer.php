<?php

declare(strict_types=1);

namespace App\Core;

/**
 * SMTP protokoli orqali xat yuboruvchi sodda mijoz (tashqi kutubxonasiz).
 * Qo'llab-quvvatlanadi: shifrlashsiz (lokal sinov), STARTTLS (587), SSL (465), AUTH LOGIN.
 * Har bir server javobi kodi tekshiriladi: masalan 250 — qabul qilindi.
 */
class Mailer
{
    /** @var resource|null */
    private $socket = null;

    /**
     * @return array{ok:bool, error:?string}
     */
    public function send(string $to, string $subject, string $body, ?string $replyTo = null): array
    {
        try {
            $this->connect();
            $this->dialog($to, $subject, $body, $replyTo);
            return ['ok' => true, 'error' => null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => mb_substr($e->getMessage(), 0, 250)];
        } finally {
            if (is_resource($this->socket)) {
                @fwrite($this->socket, "QUIT\r\n");
                fclose($this->socket);
            }
            $this->socket = null;
        }
    }

    private function connect(): void
    {
        $host = (string) config('mail.host', '127.0.0.1');
        $port = (int) config('mail.port', 1025);
        $enc = (string) config('mail.encryption', 'none');
        $remote = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;

        $socket = @stream_socket_client($remote, $errno, $errstr, 10);
        if ($socket === false) {
            throw new \RuntimeException("SMTP serverga ulanib bo‘lmadi ({$host}:{$port}): {$errstr}");
        }
        stream_set_timeout($socket, 10);
        $this->socket = $socket;
        $this->expect(220);

        $this->command('EHLO ' . $this->hostname(), 250);
        if ($enc === 'tls') {
            $this->command('STARTTLS', 220);
            if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new \RuntimeException('TLS shifrlashni yoqib bo‘lmadi.');
            }
            $this->command('EHLO ' . $this->hostname(), 250);
        }

        $user = (string) config('mail.username', '');
        if ($user !== '') {
            $this->command('AUTH LOGIN', 334);
            $this->command(base64_encode($user), 334);
            $this->command(base64_encode((string) config('mail.password', '')), 235, 'AUTH parol');
        }
    }

    private function dialog(string $to, string $subject, string $body, ?string $replyTo): void
    {
        $from = (string) config('mail.from_email');
        $fromName = $this->clean((string) config('mail.from_name', 'TezkorXabar'));

        $this->command('MAIL FROM:<' . $from . '>', 250);
        $this->command('RCPT TO:<' . $to . '>', [250, 251]);
        $this->command('DATA', 354);

        $headers = [
            'Date: ' . date('r'),
            'From: ' . $this->encode($fromName) . ' <' . $from . '>',
            'To: <' . $to . '>',
            'Subject: ' . $this->encode($this->clean($subject)),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $this->hostname() . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        // Javob manzili oldindan tekshirilgan bo'lishi shart (sarlavha inyeksiyasiga qarshi)
        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: <' . $replyTo . '>';
        }

        $data = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body)) . "\r\n.";
        $this->command($data, 250);
    }

    private function command(string $line, int|array $expected, ?string $hide = null): string
    {
        fwrite($this->socket, $line . "\r\n");
        return $this->expect($expected, $hide);
    }

    private function expect(int|array $codes, ?string $hide = null): string
    {
        $response = '';
        while (($line = fgets($this->socket, 515)) !== false) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        $code = (int) substr($response, 0, 3);
        if (!in_array($code, (array) $codes, true)) {
            $what = $hide ?? 'SMTP';
            throw new \RuntimeException("{$what} javobi kutilmagan: " . trim($response ?: 'javob yo‘q'));
        }
        return $response;
    }

    private function encode(string $text): string
    {
        return '=?UTF-8?B?' . base64_encode($text) . '?=';
    }

    /** Sarlavhalarga yangi qator belgisi tushmasligi kerak */
    private function clean(string $text): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $text));
    }

    private function hostname(): string
    {
        return preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['SERVER_NAME'] ?? 'localhost') ?: 'localhost';
    }
}
