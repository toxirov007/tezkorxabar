<h1>Profil</h1>
<dl class="malumot">
  <div><dt>Email</dt><dd><?= e($user['email']) ?></dd></div>
  <div><dt>Rol</dt><dd><?= e($user['role_name']) ?> <small>(rolni faqat administrator o‘zgartiradi)</small></dd></div>
  <div><dt>Oxirgi kirish</dt><dd><?= e(format_date($user['last_login_at'])) ?></dd></div>
</dl>
<form class="forma" method="post" action="<?= url('/profil') ?>" data-validate novalidate>
  <?= csrf_field() ?>
  <label for="p-name">F.I.Sh.</label>
  <input type="text" id="p-name" name="full_name" value="<?= e(old('full_name', $user['full_name'])) ?>" required minlength="3" maxlength="100">
  <?= error_for('full_name') ?>

  <h2>Parolni o‘zgartirish</h2>
  <label for="p-cur">Joriy parol</label>
  <input type="password" id="p-cur" name="current_password" autocomplete="current-password">
  <?= error_for('current_password') ?>
  <label for="p-new">Yangi parol</label>
  <input type="password" id="p-new" name="password" minlength="8" maxlength="72" autocomplete="new-password"
         data-pattern="^(?=.*[A-Za-z])(?=.*\d).+$" data-pattern-msg="Parolda harf va raqam bo‘lishi kerak.">
  <?= error_for('password') ?>
  <label for="p-new2">Yangi parolni takrorlang</label>
  <input type="password" id="p-new2" name="password_confirm" data-match="p-new" autocomplete="new-password">
  <?= error_for('password_confirm') ?>

  <div class="forma-tugmalar"><button type="submit">Saqlash</button></div>
</form>
