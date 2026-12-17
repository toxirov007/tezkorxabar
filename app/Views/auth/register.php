<div class="sahifa tor-forma">
  <h1 class="bolim-nomi">Muxbir sifatida ro‘yxatdan o‘tish</h1>
  <p>Ro‘yxatdan o‘tgach, yangilik yozib tahririyatga yuborishingiz mumkin. Yangilik muharrir tasdig‘idan so‘ng nashr qilinadi.</p>
  <form class="forma" method="post" action="<?= url('/royxatdan-otish') ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="r-name">F.I.Sh.</label>
    <input type="text" id="r-name" name="full_name" value="<?= e(old('full_name')) ?>" required minlength="3" maxlength="100" autocomplete="name">
    <?= error_for('full_name') ?>

    <label for="r-email">Elektron pochta</label>
    <input type="email" id="r-email" name="email" value="<?= e(old('email')) ?>" required maxlength="150" autocomplete="email">
    <?= error_for('email') ?>

    <label for="r-password">Parol</label>
    <input type="password" id="r-password" name="password" required minlength="8" maxlength="72"
           data-pattern="^(?=.*[A-Za-z])(?=.*\d).+$" data-pattern-msg="Parolda harf va raqam bo‘lishi kerak." autocomplete="new-password">
    <small class="maydon-izoh">Kamida 8 ta belgi, harf va raqam.</small>
    <?= error_for('password') ?>

    <label for="r-password2">Parolni takrorlang</label>
    <input type="password" id="r-password2" name="password_confirm" required data-match="r-password" autocomplete="new-password">
    <?= error_for('password_confirm') ?>

    <button type="submit">Ro‘yxatdan o‘tish</button>
  </form>
</div>
