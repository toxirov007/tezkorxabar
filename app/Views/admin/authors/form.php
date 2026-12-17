<?php
$isEdit = $author !== null;
$val = fn(string $k, $d = '') => old($k, $author[$k] ?? $d);
?>
<h1><?= $isEdit ? 'Muallifni tahrirlash' : 'Yangi muallif' ?></h1>
<form class="forma" method="post" action="<?= $isEdit ? url('/admin/mualliflar/' . $author['id'] . '/yangilash') : url('/admin/mualliflar') ?>" data-validate novalidate>
  <?= csrf_field() ?>
  <label for="au-name">F.I.Sh.</label>
  <input type="text" id="au-name" name="full_name" value="<?= e($val('full_name')) ?>" required minlength="3" maxlength="100">
  <?= error_for('full_name') ?>

  <label for="au-pos">Lavozim</label>
  <input type="text" id="au-pos" name="position" value="<?= e($val('position')) ?>" maxlength="100" placeholder="Muxbir, sharhlovchi...">
  <?= error_for('position') ?>

  <label for="au-user">Tizimdagi hisob (ixtiyoriy)</label>
  <select id="au-user" name="user_id">
    <option value="">— bog‘lanmagan —</option>
    <?php foreach ($accounts as $acc): ?>
      <option value="<?= $acc['id'] ?>"<?= selected($val('user_id'), $acc['id']) ?>><?= e($acc['full_name'] . ' (' . $acc['email'] . ')') ?></option>
    <?php endforeach; ?>
  </select>
  <small class="maydon-izoh">Muxbir hisobi bog‘langan bo‘lsa, u o‘z yangiliklarini shu muallif nomidan yozadi.</small>
  <?= error_for('user_id') ?>

  <label for="au-bio">Qisqacha maʼlumot</label>
  <textarea id="au-bio" name="bio" rows="4" maxlength="2000" data-counter><?= e($val('bio')) ?></textarea>
  <?= error_for('bio') ?>

  <label class="belgi"><input type="checkbox" name="is_active" value="1"<?= checked($val('is_active', 1)) ?>> Faol</label>

  <div class="forma-tugmalar">
    <button type="submit">Saqlash</button>
    <a class="tugma tugma-oddiy" href="<?= url('/admin/mualliflar') ?>">Bekor qilish</a>
  </div>
</form>
