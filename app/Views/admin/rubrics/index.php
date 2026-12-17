<div class="sarlavha-qator">
  <h1>Ruknlar</h1>
  <a class="tugma" href="<?= url('/admin/ruknlar/yangi') ?>">+ Yangi rukn</a>
</div>
<form class="filtr" method="get">
  <div class="filtr-maydon filtr-keng">
    <label for="rb-q">Qidiruv</label>
    <input type="search" id="rb-q" name="q" value="<?= e($q) ?>" maxlength="100" data-live-filter="rukn-jadvali">
  </div>
  <div class="filtr-tugmalar"><button type="submit" class="tugma">Qidirish</button></div>
</form>

<?php if (!$items): ?>
  <p class="bosh-natija">Rukn topilmadi.</p>
<?php else: ?>
<div class="jadval-ora">
<table class="jadval" id="rukn-jadvali">
  <thead><tr><th>Tartib</th><th>Nomi</th><th>Manzil</th><th>Yangiliklar</th><th>Faol</th><th>Amallar</th></tr></thead>
  <tbody>
    <?php foreach ($items as $r): ?>
      <tr>
        <td><?= (int) $r['sort_order'] ?></td>
        <td><b><?= e($r['name']) ?></b><br><span class="vaqt"><?= e($r['description'] ?? '') ?></span></td>
        <td><code>/rukn/<?= e($r['slug']) ?></code></td>
        <td><?= (int) $r['news_count'] ?></td>
        <td><?= $r['is_active'] ? 'Ha' : 'Yo‘q' ?></td>
        <td class="amallar">
          <a class="tugma tugma-kichik" href="<?= url('/admin/ruknlar/' . $r['id'] . '/tahrirlash') ?>">Tahrirlash</a>
          <form method="post" action="<?= url('/admin/ruknlar/' . $r['id'] . '/ochirish') ?>" class="ichki-forma" data-confirm="«<?= e($r['name']) ?>» rukni o‘chirilsinmi?">
            <?= csrf_field() ?>
            <button type="submit" class="tugma tugma-kichik tugma-xavf">O‘chirish</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require __DIR__ . '/../../partials/pagination.php'; ?>
<?php endif; ?>
