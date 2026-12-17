<?php
$isEdit = $account !== null;
$val = fn(string $k, $d = '') => old($k, $account[$k] ?? $d);
?>
<h1><?= $isEdit ? 'Hisobni tahrirlash' : 'Yangi hisob' ?></h1>
<form class="forma" method="post" action="<?= $isEdit ? url('/admin/foydalanuvchilar/' . $account['id'] . '/yangilash') : url('/admin/foydalanuvchilar') ?>" data-validate novalidate>
  <?= csrf_field() ?>
  <label for="us-name">F.I.Sh.</label>
  <input type="text" id="us-name" name="full_name" value="<?= e($val('full_name')) ?>" required minlength="3" maxlength="100">
  <?= error_for('full_name') ?>

  <label for="us-email">Elektron pochta</label>
  <input type="email" id="us-email" name="email" value="<?= e($val('email')) ?>" required maxlength="150">
  <?= error_for('email') ?>

  <label for="us-role">Rol</label>
  <select id="us-role" name="role_id" required>
    <?php foreach ($roles as $r): ?>
      <option value="<?= $r['id'] ?>"<?= selected($val('role_id', 3), $r['id']) ?>><?= e($r['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <?= error_for('role_id') ?>

  <label for="us-pass">Parol<?= $isEdit ? ' (o‘zgartirmaslik uchun bo‘sh qoldiring)' : '' ?></label>
  <input type="password" id="us-pass" name="password" <?= $isEdit ? '' : 'required' ?> minlength="8" maxlength="72" autocomplete="new-password"
         data-pattern="^(?=.*[A-Za-z])(?=.*\d).+$" data-pattern-msg="Parolda harf va raqam bo‘lishi kerak.">
  <?= error_for('password') ?>

  <label for="us-pass2">Parolni takrorlang</label>
  <input type="password" id="us-pass2" name="password_confirm" data-match="us-pass" autocomplete="new-password">
  <?= error_for('password_confirm') ?>

  <label class="belgi"><input type="checkbox" name="is_active" value="1"<?= checked($val('is_active', 1)) ?>> Faol (tizimga kira oladi)</label>

  <div class="forma-tugmalar">
    <button type="submit">Saqlash</button>
    <a class="tugma tugma-oddiy" href="<?= url('/admin/foydalanuvchilar') ?>">Bekor qilish</a>
  </div>
</form>
