<?php /** Rasmsiz, ro'yxat ko'rinishidagi yangilik. @var array $n */ ?>
<div class="qator">
  <h4><a href="<?= url('/yangilik/' . $n['id'] . '/' . $n['slug']) ?>"><?= e($n['title']) ?></a></h4>
  <a class="kategoriya" href="<?= url('/rukn/' . $n['rubric_slug']) ?>"><?= e($n['rubric_name']) ?></a>
  <span class="vaqt"> | <?= e(format_date($n['published_at'])) ?></span>
</div>
