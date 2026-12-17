<?php /** Holat belgisi. @var string $s */ ?>
<span class="holat holat-<?= e($s) ?>"><?= e(App\Models\News::STATUSES[$s] ?? $s) ?></span>
