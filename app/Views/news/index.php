<?php /** Ommaviy "Yangiliklar" bo'limi: qidiruv, filtr, saralash, sahifalash */ ?>
<h1 class="bolim-nomi">
  <?= $filters['q'] !== '' ? '«' . e($filters['q']) . '» bo‘yicha qidiruv natijalari' : 'Barcha yangiliklar' ?>
</h1>

<?php require __DIR__ . '/../partials/public_filters.php'; ?>

<?php if (!$items): ?>
  <div class="sahifa bosh-natija">
    <p><b>Hech narsa topilmadi.</b> Boshqa so‘z bilan qidirib ko‘ring yoki filtrlarni tozalang.</p>
  </div>
<?php else: ?>
  <div class="kartalar uchta">
    <?php foreach ($items as $n) { require __DIR__ . '/../partials/card.php'; } ?>
  </div>
  <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>
