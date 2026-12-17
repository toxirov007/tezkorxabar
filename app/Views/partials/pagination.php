<?php
/** Sahifalash havolalari. @var App\Core\Paginator $pager */
if ($pager->pages <= 1) {
    return;
}
?>
<nav class="sahifalash" aria-label="Sahifalar">
  <?php if ($pager->page > 1): ?>
    <a href="<?= e(url_with(['page' => $pager->page - 1])) ?>" rel="prev">« Oldingi</a>
  <?php endif; ?>
  <?php if (!in_array(1, $pager->window(), true)): ?>
    <a href="<?= e(url_with(['page' => 1])) ?>">1</a><span>…</span>
  <?php endif; ?>
  <?php foreach ($pager->window() as $p): ?>
    <?php if ($p === $pager->page): ?>
      <span class="joriy" aria-current="page"><?= $p ?></span>
    <?php else: ?>
      <a href="<?= e(url_with(['page' => $p])) ?>"><?= $p ?></a>
    <?php endif; ?>
  <?php endforeach; ?>
  <?php if (!in_array($pager->pages, $pager->window(), true)): ?>
    <span>…</span><a href="<?= e(url_with(['page' => $pager->pages])) ?>"><?= $pager->pages ?></a>
  <?php endif; ?>
  <?php if ($pager->page < $pager->pages): ?>
    <a href="<?= e(url_with(['page' => $pager->page + 1])) ?>" rel="next">Keyingi »</a>
  <?php endif; ?>
</nav>
<p class="sahifa-info">Jami <?= $pager->total ?> ta yozuv, <?= $pager->page ?>/<?= $pager->pages ?>-sahifa</p>
