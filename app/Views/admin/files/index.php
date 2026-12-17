<?php use App\Core\Uploader; ?>
<h1>Fayllar</h1>
<p class="izoh">Fayl yuklash va almashtirish yangilik sahifasida bajariladi. Bu yerda fayllarni nomi yoki tavsifi bo‘yicha qidirish mumkin.</p>

<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon filtr-keng">
    <label for="fl-q">Nomi yoki tavsifi</label>
    <input type="search" id="fl-q" name="q" value="<?= e($q) ?>" maxlength="100">
  </div>
  <div class="filtr-maydon">
    <label for="fl-kind">Turi</label>
    <select id="fl-kind" name="kind">
      <option value="">Barchasi</option>
      <?php foreach (Uploader::KINDS as $k => $rule): ?>
        <option value="<?= $k ?>"<?= selected($kind, $k) ?>><?= e($rule['label']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-tugmalar"><button type="submit" class="tugma">Qidirish</button></div>
</form>

<?php if (!$items): ?>
  <p class="bosh-natija">Fayl topilmadi.</p>
<?php else: ?>
  <div class="jadval-ora">
  <table class="jadval">
    <thead><tr><th>Ko‘rinish</th><th>Nomi / tavsif</th><th>Turi</th><th>Hajmi</th><th>Yangilik</th><th>Yuklangan</th></tr></thead>
    <tbody>
      <?php foreach ($items as $f): ?>
        <tr>
          <td><?php if ($f['kind'] === 'image'): ?><img class="kichik-rasm" src="<?= url('/fayl/' . $f['id']) ?>" alt="" loading="lazy"><?php else: ?><a href="<?= url('/fayl/' . $f['id']) ?>" target="_blank" rel="noopener">ochish</a><?php endif; ?></td>
          <td><?= e($f['title'] ?: '—') ?><br><span class="vaqt"><?= e($f['original_name']) ?></span></td>
          <td><?= e(Uploader::KINDS[$f['kind']]['label']) ?></td>
          <td><?= format_size((int) $f['size']) ?></td>
          <td><?php if ($f['news_id']): ?><a href="<?= url('/admin/yangiliklar/' . $f['news_id']) ?>#fayllar"><?= e($f['news_title']) ?></a><?php endif; ?></td>
          <td class="vaqt"><?= e(format_date($f['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php require __DIR__ . '/../../partials/pagination.php'; ?>
<?php endif; ?>
