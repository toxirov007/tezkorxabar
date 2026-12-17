<?php /** Muallif sahifasi */ use App\Models\News; ?>
<section class="sahifa muallif-bosh">
  <div class="avatar avatar-katta" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($author['full_name'], 0, 1))) ?></div>
  <div>
    <h1><?= e($author['full_name']) ?></h1>
    <p class="vaqt"><?= e($author['position'] ?: 'Muallif') ?></p>
    <?php if ($author['bio']): ?><p><?= e($author['bio']) ?></p><?php endif; ?>
  </div>
</section>

<div class="sarlavha-qator">
  <h2 class="bolim-nomi">Maqolalari (<?= $pager->total ?>)</h2>
  <form method="get" data-auto-submit>
    <label for="a-sort" class="korinmas">Saralash</label>
    <select id="a-sort" name="sort">
      <?php foreach (News::SORTS as $key => [$label]): ?>
        <option value="<?= $key ?>"<?= selected($sort, $key) ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
    <noscript><button type="submit">OK</button></noscript>
  </form>
</div>

<?php if (!$items): ?>
  <div class="sahifa"><p>Bu muallifning nashr qilingan maqolasi hozircha yo‘q.</p></div>
<?php else: ?>
  <div class="kartalar uchta">
    <?php foreach ($items as $n) { require __DIR__ . '/../partials/card.php'; } ?>
  </div>
  <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>
