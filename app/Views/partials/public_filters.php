<?php
/**
 * Ommaviy ro'yxat filtri: matn, rukn, muallif, saralash.
 * @var array $filters
 */
use App\Models\News;

$rubrics ??= [];
$authors ??= [];
$hideRubric ??= false;
?>
<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon filtr-keng">
    <label for="f-q">Qidiruv</label>
    <input type="search" id="f-q" name="q" value="<?= e($filters['q']) ?>" placeholder="Sarlavha yoki mazmundan..." maxlength="100">
  </div>
  <?php if (!$hideRubric): ?>
  <div class="filtr-maydon">
    <label for="f-rubric">Rukn</label>
    <select id="f-rubric" name="rubric">
      <option value="">Barchasi</option>
      <?php foreach ($rubrics as $r): ?>
        <option value="<?= $r['id'] ?>"<?= selected($filters['rubric'], $r['id']) ?>><?= e($r['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php endif; ?>
  <div class="filtr-maydon">
    <label for="f-author">Muallif</label>
    <select id="f-author" name="author">
      <option value="">Barchasi</option>
      <?php foreach ($authors as $a): ?>
        <option value="<?= $a['id'] ?>"<?= selected($filters['author'], $a['id']) ?>><?= e($a['full_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-maydon">
    <label for="f-sort">Saralash</label>
    <select id="f-sort" name="sort">
      <?php foreach (News::SORTS as $key => [$label]): ?>
        <option value="<?= $key ?>"<?= selected($filters['sort'], $key) ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-tugmalar">
    <button type="submit" class="tugma">Qo‘llash</button>
    <a class="tugma tugma-oddiy" href="<?= url(App\Core\Request::path()) ?>">Tozalash</a>
  </div>
</form>
