<?php

declare(strict_types=1);

namespace App\Core;

/**
 * YO'NALTIRUVCHI (Router).
 * So'rov usuli (GET/POST) va manzilga qarab mos kontroller amalini tanlaydi.
 * Masalan: GET /yangilik/5  ->  NewsController::show(5)
 */
class Router
{
    /** @var array<int, array{method:string, pattern:string, handler:array}> */
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, array $handler): void
    {
        // {id} -> faqat raqam, {slug} -> lotin harflari, raqam va chiziqcha
        $pattern = preg_replace(
            ['/\{id\}/', '/\{slug\}/'],
            ['(\d+)', '([a-z0-9-]+)'],
            $path
        );
        $this->routes[] = [
            'method' => $method,
            'pattern' => '#^' . $pattern . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $methodMismatch = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }
            if ($route['method'] !== $method) {
                $methodMismatch = true;
                continue;
            }

            // Holatni o'zgartiruvchi har bir POST so'rovda CSRF token tekshiriladi
            if ($method === 'POST') {
                $this->guardPost();
            }

            array_shift($matches);
            [$class, $action] = $route['handler'];
            $controller = new $class();
            // Raqamli parametrlar (id) butun songa aylantiriladi
            $params = array_map(fn(string $m) => ctype_digit($m) ? (int) $m : $m, $matches);
            $controller->$action(...$params);
            return;
        }

        if ($methodMismatch) {
            // Masalan, o'chirish amalini GET orqali bajarishga urinish
            View::error(405, 'Bu amal faqat forma orqali (POST) bajariladi.');
            return;
        }
        View::error(404, 'Siz qidirgan sahifa topilmadi.');
    }

    private function guardPost(): void
    {
        // Fayl post_max_size dan katta bo'lsa PHP $_POST ni bo'sh qoldiradi
        $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($length > 0 && empty($_POST) && empty($_FILES)) {
            flash('xato', 'Yuborilgan maʼlumot hajmi ruxsat etilgan chegaradan katta.');
            back('/');
        }
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            // 403: standart kod (419 ni Apache tanimaydi va 500 ga aylantiradi)
            View::error(403, 'Forma muddati o‘tgan yoki so‘rov haqiqiy emas (CSRF token mos kelmadi). Sahifani yangilab, qayta urinib ko‘ring.', 'So‘rov tasdiqlanmadi');
            exit;
        }
    }
}
