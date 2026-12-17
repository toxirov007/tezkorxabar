<div class="sahifa tor-forma">
  <h1 class="bolim-nomi">Tizimga kirish</h1>
  <form class="forma" method="post" action="<?= url('/kirish') ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="l-email">Elektron pochta yoki login</label>
    <input type="text" id="l-email" name="email" value="<?= e(old('email')) ?>" required maxlength="150" autocomplete="username">
    <?= error_for('email') ?>

    <label for="l-password">Parol</label>
    <input type="password" id="l-password" name="password" required maxlength="72" autocomplete="current-password">

    <button type="submit">Kirish</button>
  </form>
  <p class="forma-izoh">Hisobingiz yo‘qmi? <a href="<?= url('/royxatdan-otish') ?>">Muxbir sifatida ro‘yxatdan o‘ting</a>.</p>
</div>
