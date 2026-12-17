<?php use App\Models\Review; ?>
<h1>Tahrir navbati</h1>
<p class="izoh">Muxbirlar yuborgan yangiliklar. Eng uzoq kutayotganlari birinchi turadi.</p>

<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon">
    <label for="r-status">Bosqich</label>
    <select id="r-status" name="status">
      <option value="">Barchasi</option>
      <option value="review"<?= selected($status, 'review') ?>>Ko‘rib chiqilishi kerak</option>
      <option value="approved"<?= selected($status, 'approved') ?>>Nashrga tayyor</option>
    </select>
  </div>
  <div class="filtr-maydon">
    <label for="r-rubric">Rukn</label>
    <select id="r-rubric" name="rubric">
      <option value="">Barchasi</option>
      <?php foreach ($rubrics as $r): ?>
        <option value="<?= $r['id'] ?>"<?= selected($rubric, $r['id']) ?>><?= e($r['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-maydon filtr-keng">
    <label for="r-live">Ro‘yxat ichida tez qidirish</label>
    <input type="search" id="r-live" placeholder="Sarlavha yoki muallif..." data-live-filter="navbat-jadvali">
  </div>
  <div class="filtr-tugmalar"><button type="submit" class="tugma">Qo‘llash</button></div>
</form>

<?php if (!$queue): ?>
  <p class="bosh-natija">Navbat bo‘sh — ko‘rib chiqiladigan yangilik yo‘q.</p>
<?php else: ?>
  <div class="jadval-ora">
  <table class="jadval" id="navbat-jadvali">
    <thead><tr><th>Sarlavha</th><th>Rukn</th><th>Muallif</th><th>Bosqich</th><th>Yuborilgan</th><th>Kutmoqda</th></tr></thead>
    <tbody>
      <?php foreach ($queue as $q): ?>
        <tr class="<?= $q['waiting_hours'] >= 24 ? 'kechikkan' : '' ?>">
          <td><a href="<?= url('/admin/yangiliklar/' . $q['id']) ?>#jarayon"><?= e($q['title']) ?></a></td>
          <td><?= e($q['rubric_name']) ?></td>
          <td><?= e($q['author_name']) ?></td>
          <td><?php $s = $q['status']; require __DIR__ . '/../../partials/status.php'; ?></td>
          <td class="vaqt"><?= e(format_date($q['sent_at'])) ?></td>
          <td><?= (int) $q['waiting_hours'] ?> soat</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <p class="izoh">Qizil rang bilan belgilangan qatorlar 24 soatdan ortiq kutmoqda.</p>
<?php endif; ?>

<h2>So‘nggi harakatlar</h2>
<div class="jadval-ora">
<table class="jadval">
  <thead><tr><th>Vaqt</th><th>Kim</th><th>Amal</th><th>Yangilik</th><th>Izoh</th></tr></thead>
  <tbody>
    <?php foreach ($recent as $r): ?>
      <tr>
        <td class="vaqt"><?= e(format_date($r['created_at'])) ?></td>
        <td><?= e($r['actor_name']) ?></td>
        <td><?= e(Review::ACTION_LABELS[$r['action']]) ?></td>
        <td><a href="<?= url('/admin/yangiliklar/' . $r['news_id']) ?>"><?= e($r['title']) ?></a></td>
        <td><?= e($r['comment'] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
