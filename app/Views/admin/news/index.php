<?php use App\Models\News; ?>
<div class="sarlavha-qator">
  <h1><?= $user['role_code'] === 'reporter' ? 'Mening yangiliklarim' : 'Yangiliklar' ?></h1>
  <div>
    <a class="tugma" href="<?= url('/admin/yangiliklar/yangi') ?>">+ Yangi yangilik</a>
    <a class="tugma tugma-oddiy" href="<?= e(url('/admin/yangiliklar/eksport') . ($_GET ? '?' . http_build_query(array_diff_key($_GET, ['page' => 1])) : '')) ?>">⬇ CSV eksport</a>
  </div>
</div>

<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon filtr-keng">
    <label for="a-q">Qidiruv</label>
    <input type="search" id="a-q" name="q" value="<?= e($filters['q']) ?>" placeholder="Sarlavha yoki qisqa mazmun" maxlength="100">
  </div>
  <div class="filtr-maydon">
    <label for="a-status">Holat</label>
    <select id="a-status" name="status">
      <option value="">Barchasi</option>
      <?php foreach (News::STATUSES as $k => $label): ?>
        <option value="<?= $k ?>"<?= selected($filters['status'], $k) ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-maydon">
    <label for="a-rubric">Rukn</label>
    <select id="a-rubric" name="rubric">
      <option value="">Barchasi</option>
      <?php foreach ($rubrics as $r): ?>
        <option value="<?= $r['id'] ?>"<?= selected($filters['rubric'], $r['id']) ?>><?= e($r['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php if ($user['role_code'] !== 'reporter'): ?>
  <div class="filtr-maydon">
    <label for="a-author">Muallif</label>
    <select id="a-author" name="author">
      <option value="">Barchasi</option>
      <?php foreach ($authors as $a): ?>
        <option value="<?= $a['id'] ?>"<?= selected($filters['author'], $a['id']) ?>><?= e($a['full_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php endif; ?>
  <div class="filtr-maydon">
    <label for="a-from">Sanadan</label>
    <input type="date" id="a-from" name="from" value="<?= e($filters['from']) ?>">
  </div>
  <div class="filtr-maydon">
    <label for="a-to">Sanagacha</label>
    <input type="date" id="a-to" name="to" value="<?= e($filters['to']) ?>" data-after="a-from">
  </div>
  <div class="filtr-maydon">
    <label for="a-sort">Saralash</label>
    <select id="a-sort" name="sort">
      <?php foreach (News::SORTS as $key => [$label]): ?>
        <option value="<?= $key ?>"<?= selected($filters['sort'], $key) ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-tugmalar">
    <button type="submit" class="tugma">Qo‘llash</button>
    <a class="tugma tugma-oddiy" href="<?= url('/admin/yangiliklar') ?>">Tozalash</a>
  </div>
</form>

<?php if (!$items): ?>
  <p class="bosh-natija">Shartlarga mos yangilik topilmadi.</p>
<?php else: ?>
  <div class="jadval-ora">
  <table class="jadval">
    <thead>
      <tr><th>ID</th><th>Sarlavha</th><th>Rukn</th><th>Muallif</th><th>Holat</th><th>Sana</th><th>👁</th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $n): ?>
        <tr>
          <td><?= $n['id'] ?></td>
          <td><a href="<?= url('/admin/yangiliklar/' . $n['id']) ?>"><?= e($n['title']) ?></a><?= $n['is_featured'] ? ' <span title="Muharrir tanlovi">★</span>' : '' ?></td>
          <td><?= e($n['rubric_name']) ?></td>
          <td><?= e($n['author_name']) ?></td>
          <td><?php $s = $n['status']; require __DIR__ . '/../../partials/status.php'; ?></td>
          <td class="vaqt"><?= e(format_date($n['published_at'] ?? $n['created_at'])) ?></td>
          <td><?= (int) $n['views'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php require __DIR__ . '/../../partials/pagination.php'; ?>
<?php endif; ?>
