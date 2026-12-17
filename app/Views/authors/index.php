<?php /** Ommaviy "Mualliflar" bo'limi */ ?>
<h1 class="bolim-nomi">Mualliflar</h1>
<div class="muallif-kartalar">
  <?php foreach ($authors as $a): ?>
    <article class="muallif-karta">
      <div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($a['full_name'], 0, 1))) ?></div>
      <div>
        <h2><a href="<?= url('/muallif/' . $a['id']) ?>"><?= e($a['full_name']) ?></a></h2>
        <p class="vaqt"><?= e($a['position'] ?: 'Muallif') ?></p>
        <p class="muallif-son"><?= (int) $a['news_count'] ?> ta maqola · <?= (int) $a['total_views'] ?> marta o‘qilgan</p>
      </div>
    </article>
  <?php endforeach; ?>
</div>
