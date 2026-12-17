<div class="sahifa">
  <h1 class="bolim-nomi">Aloqa</h1>
  <p>Taklif, fikr yoki yangilik haqidagi maʼlumotni quyidagi forma orqali yuboring. Xabaringiz tahririyatga yetkaziladi.</p>

  <form class="forma" method="post" action="<?= url('/aloqa') ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <label for="c-name">Ismingiz</label>
    <input type="text" id="c-name" name="name" value="<?= e(old('name')) ?>" required minlength="2" maxlength="100" autocomplete="name">
    <?= error_for('name') ?>

    <label for="c-email">Elektron pochta</label>
    <input type="email" id="c-email" name="email" value="<?= e(old('email')) ?>" required maxlength="150" autocomplete="email">
    <?= error_for('email') ?>

    <label for="c-message">Xabar</label>
    <textarea id="c-message" name="message" rows="6" required minlength="10" maxlength="3000" data-counter><?= e(old('message')) ?></textarea>
    <?= error_for('message') ?>

    <button type="submit">Yuborish</button>
  </form>
</div>
