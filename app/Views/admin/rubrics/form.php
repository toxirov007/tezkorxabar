<?php
$isEdit = $rubric !== null;
$val = fn(string $k, $d = '') => old($k, $rubric[$k] ?? $d);
?>
<h1><?= $isEdit ? 'Ruknni tahrirlash' : 'Yangi rukn' ?></h1>
<form class="forma" method="post" action="<?= $isEdit ? url('/admin/ruknlar/' . $rubric['id'] . '/yangilash') : url('/admin/ruknlar') ?>" data-validate novalidate>
  <?= csrf_field() ?>
  <label for="rb-name">Nomi</label>
  <input type="text" id="rb-name" name="name" value="<?= e($val('name')) ?>" required minlength="2" maxlength="60" data-slug-input="rb-slug">
  <?= error_for('name') ?>

  <label for="rb-slug">Manzil (slug)</label>
  <input type="text" id="rb-slug" name="slug" value="<?= e($val('slug')) ?>" maxlength="70"
         data-pattern="^[a-z0-9]+(-[a-z0-9]+)*$" data-pattern-msg="Faqat kichik lotin harflari, raqam va chiziqcha.">
  <small class="maydon-izoh">Bo‘sh qoldirilsa nomdan avtomatik yasaladi.</small>
  <?= error_for('slug') ?>

  <label for="rb-desc">Tavsif</label>
  <textarea id="rb-desc" name="description" rows="2" maxlength="255" data-counter><?= e($val('description')) ?></textarea>
  <?= error_for('description') ?>

  <label for="rb-order">Menyudagi tartib raqami</label>
  <input type="number" id="rb-order" name="sort_order" value="<?= e($val('sort_order', 0)) ?>" min="0" max="999" required>
  <?= error_for('sort_order') ?>

  <label class="belgi"><input type="checkbox" name="is_active" value="1"<?= checked($val('is_active', 1)) ?>> Faol (saytda ko‘rinadi)</label>

  <div class="forma-tugmalar">
    <button type="submit">Saqlash</button>
    <a class="tugma tugma-oddiy" href="<?= url('/admin/ruknlar') ?>">Bekor qilish</a>
  </div>
</form>
