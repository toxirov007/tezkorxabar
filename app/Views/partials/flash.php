<?php foreach (flashes() as $f): ?>
  <div class="bildirish bildirish-<?= e($f['type']) ?>" role="<?= $f['type'] === 'xato' ? 'alert' : 'status' ?>">
    <?= e($f['message']) ?>
    <button type="button" class="bildirish-yop" aria-label="Yopish">×</button>
  </div>
<?php endforeach; ?>
