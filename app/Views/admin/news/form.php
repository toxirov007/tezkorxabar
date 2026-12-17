<?php
/** Yangilik yaratish/tahrirlash formasi. @var ?array $news */
$isEdit = $news !== null;
$action = $isEdit ? url('/admin/yangiliklar/' . $news['id'] . '/yangilash') : url('/admin/yangiliklar');
$val = fn(string $k, $d = '') => old($k, $news[$k] ?? $d);
?>
<h1><?= $isEdit ? 'Yangilikni tahrirlash' : 'Yangi yangilik' ?></h1>
<?php if ($isEdit && $news['status'] === 'returned'): ?>
  <p class="bildirish bildirish-xato">Bu yangilik tuzatishga qaytarilgan. Muharrir izohini <a href="<?= url('/admin/yangiliklar/' . $news['id']) ?>#tarix">tarixda</a> ko‘ring.</p>
<?php endif; ?>

<form class="forma forma-keng" method="post" action="<?= $action ?>" data-validate novalidate>
  <?= csrf_field() ?>

  <label for="n-title">Sarlavha</label>
  <input type="text" id="n-title" name="title" value="<?= e($val('title')) ?>" required minlength="10" maxlength="200" data-counter data-slug-target="n-slug">
  <small class="maydon-izoh">Manzil: <code id="n-slug"><?= e($news['slug'] ?? '') ?></code></small>
  <?= error_for('title') ?>

  <label for="n-summary">Qisqa mazmun (lid)</label>
  <textarea id="n-summary" name="summary" rows="2" required minlength="20" maxlength="300" data-counter><?= e($val('summary')) ?></textarea>
  <?= error_for('summary') ?>

  <div class="ikki-maydon">
    <div>
      <label for="n-rubric">Rukn</label>
      <select id="n-rubric" name="rubric_id" required>
        <option value="">— tanlang —</option>
        <?php foreach ($rubrics as $r): ?>
          <option value="<?= $r['id'] ?>"<?= selected($val('rubric_id'), $r['id']) ?>><?= e($r['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= error_for('rubric_id') ?>
    </div>
    <?php if ($user['role_code'] !== 'reporter'): ?>
    <div>
      <label for="n-author">Muallif</label>
      <select id="n-author" name="author_id" required>
        <option value="">— tanlang —</option>
        <?php foreach ($authors as $a): ?>
          <option value="<?= $a['id'] ?>"<?= selected($val('author_id'), $a['id']) ?>><?= e($a['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= error_for('author_id') ?>
    </div>
    <?php endif; ?>
  </div>

  <label for="n-body">Matn</label>
  <textarea id="n-body" name="body" rows="14" required minlength="100" maxlength="60000" data-reading-time="n-reading"><?= e($val('body')) ?></textarea>
  <small class="maydon-izoh">Xatboshilar orasida bo‘sh qator qoldiring. HTML teglar oddiy matn sifatida ko‘rsatiladi. <span id="n-reading" aria-live="polite"></span></small>
  <?= error_for('body') ?>

  <?php if ($user['role_code'] !== 'reporter'): ?>
    <label class="belgi"><input type="checkbox" name="is_featured" value="1"<?= checked($val('is_featured', 0)) ?>> “Muharrir tanlovi” blokida ko‘rsatish</label>
  <?php endif; ?>

  <div class="forma-tugmalar">
    <button type="submit"><?= $isEdit ? 'Saqlash' : 'Qoralama sifatida saqlash' ?></button>
    <a class="tugma tugma-oddiy" href="<?= $isEdit ? url('/admin/yangiliklar/' . $news['id']) : url('/admin/yangiliklar') ?>">Bekor qilish</a>
  </div>
</form>
