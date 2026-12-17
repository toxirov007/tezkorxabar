<div class="sarlavha-qator">
  <h1>Mualliflar</h1>
  <a class="tugma" href="<?= url('/admin/mualliflar/yangi') ?>">+ Yangi muallif</a>
</div>
<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon filtr-keng">
    <label for="au-q">Qidiruv</label>
    <input type="search" id="au-q" name="q" value="<?= e($q) ?>" maxlength="100">
  </div>
  <div class="filtr-maydon">
    <label for="au-active">Holati</label>
    <select id="au-active" name="active">
      <option value="">Barchasi</option>
      <option value="1"<?= selected($active, '1') ?>>Faol</option>
      <option value="0"<?= selected($active, '0') ?>>Nofaol</option>
    </select>
  </div>
  <div class="filtr-tugmalar"><button type="submit" class="tugma">Qidirish</button></div>
</form>

<?php if (!$items): ?>
  <p class="bosh-natija">Muallif topilmadi.</p>
<?php else: ?>
<div class="jadval-ora">
<table class="jadval">
  <thead><tr><th>F.I.Sh.</th><th>Lavozim</th><th>Tizimdagi hisob</th><th>Yangiliklar</th><th>Faol</th><th>Amallar</th></tr></thead>
  <tbody>
    <?php foreach ($items as $a): ?>
      <tr>
        <td><b><?= e($a['full_name']) ?></b></td>
        <td><?= e($a['position'] ?? '') ?></td>
        <td><?= e($a['user_email'] ?? '—') ?></td>
        <td><?= (int) $a['news_count'] ?></td>
        <td><?= $a['is_active'] ? 'Ha' : 'Yo‘q' ?></td>
        <td class="amallar">
          <a class="tugma tugma-kichik" href="<?= url('/admin/mualliflar/' . $a['id'] . '/tahrirlash') ?>">Tahrirlash</a>
          <form method="post" action="<?= url('/admin/mualliflar/' . $a['id'] . '/ochirish') ?>" class="ichki-forma" data-confirm="<?= e($a['full_name']) ?> o‘chirilsinmi?">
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
