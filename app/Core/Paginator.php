<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Sahifalash: jami yozuvlar soni va sahifa hajmidan LIMIT/OFFSET ni hisoblaydi.
 */
class Paginator
{
    public readonly int $page;
    public readonly int $pages;
    public readonly int $offset;

    public function __construct(public readonly int $total, public readonly int $perPage, int $page)
    {
        $this->pages = max(1, (int) ceil($total / $perPage));
        $this->page = min(max(1, $page), $this->pages);
        $this->offset = ($this->page - 1) * $perPage;
    }

    /** Ko'rsatiladigan sahifa raqamlari (joriy sahifa atrofida) */
    public function window(int $size = 2): array
    {
        $from = max(1, $this->page - $size);
        $to = min($this->pages, $this->page + $size);
        return range($from, $to);
    }
}
