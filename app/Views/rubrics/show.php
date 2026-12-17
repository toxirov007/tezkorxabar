<?php /** Bitta rukn sahifasi */ ?>
<h1 class="bolim-nomi"><?= e($rubric['name']) ?></h1>
<?php if ($rubric['description']): ?><p class="bolim-tavsif"><?= e($rubric['description']) ?></p><?php endif; ?>

<?php $hideRubric = true; require __DIR__ . '/../partials/public_filters.php'; ?>

<?php if (!$items): ?>
  <div class="sahifa bosh-natija"><p>Bu ruknda shartlarga mos yangilik topilmadi.</p></div>
<?php else: ?>
  <div class="kartalar uchta">
    <?php foreach ($items as $n) { require __DIR__ . '/../partials/card.php'; } ?>
  </div>
  <?php require __DIR__ . '/../partials/pagination.php'; ?>
<?php endif; ?>
