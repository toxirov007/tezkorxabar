<?php /** Rasmli yangilik kartasi. @var array $n */ ?>
<article class="karta">
  <a href="<?= url('/yangilik/' . $n['id'] . '/' . $n['slug']) ?>" tabindex="-1" aria-hidden="true">
    <?php if ($n['image_id']): ?>
      <img src="<?= url('/fayl/' . $n['image_id']) ?>" alt="" loading="lazy" width="800" height="450">
    <?php else: ?>
      <div class="rasm-yoq"><?= e($n['rubric_name']) ?></div>
    <?php endif; ?>
  </a>
  <div class="karta-ichi">
    <a class="kategoriya" href="<?= url('/rukn/' . $n['rubric_slug']) ?>"><?= e($n['rubric_name']) ?></a>
    <span class="vaqt"> | <time datetime="<?= e($n['published_at']) ?>"><?= e(format_date($n['published_at'])) ?></time></span>
    <h3><a href="<?= url('/yangilik/' . $n['id'] . '/' . $n['slug']) ?>"><?= e($n['title']) ?></a></h3>
  </div>
</article>
