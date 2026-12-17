<?php /** Ommaviy "Ruknlar" bo'limi */ ?>
<h1 class="bolim-nomi">Ruknlar</h1>
<div class="rukn-kartalar">
  <?php foreach ($rubrics as $r): ?>
    <section class="rukn-karta">
      <h2><a href="<?= url('/rukn/' . $r['slug']) ?>"><?= e($r['name']) ?></a></h2>
      <?php if ($r['description']): ?><p class="vaqt"><?= e($r['description']) ?></p><?php endif; ?>
      <p class="rukn-son"><?= (int) $r['news_count'] ?> ta yangilik
        <?php if ($r['last_published']): ?> · oxirgisi <?= e(format_date($r['last_published'], false)) ?><?php endif; ?>
      </p>
      <?php foreach ($r['top'] as $n) { require __DIR__ . '/../partials/row.php'; } ?>
      <a class="tugma tugma-kichik" href="<?= url('/rukn/' . $r['slug']) ?>">Barchasi →</a>
    </section>
  <?php endforeach; ?>
</div>
