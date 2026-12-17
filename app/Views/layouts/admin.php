<?php
/** Boshqaruv paneli maketi. Qidiruv tizimlari bu sahifalarni indekslamaydi. */
use App\Core\Auth;
use App\Core\Request;

$me = Auth::user();
$role = $me['role_code'] ?? '';
$path = Request::path();
$active = fn(string $p) => ($path === $p || ($p !== '/admin' && str_starts_with($path, $p))) ? ' class="faol" aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title ?? 'Boshqaruv') ?> — TezkorXabar boshqaruvi</title>
  <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="admin" data-base="<?= e(Request::basePath()) ?>">
  <a class="otish" href="#asosiy">Asosiy mazmunga o‘tish</a>
  <header class="admin-tepa">
    <div class="konteyner">
      <a class="logo logo-kichik" href="<?= url('/admin') ?>">Tezkor<span>Xabar</span> <small>boshqaruv</small></a>
      <div class="admin-foydalanuvchi">
        <?php if ($me): ?>
          <a href="<?= url('/profil') ?>"><?= e($me['full_name']) ?></a>
          <span class="rol rol-<?= e($role) ?>"><?= e($me['role_name']) ?></span>
          <a href="<?= url('/') ?>" target="_blank" rel="noopener">Saytni ochish ↗</a>
          <form method="post" action="<?= url('/chiqish') ?>" class="ichki-forma">
            <?= csrf_field() ?>
            <button type="submit" class="tugma-havola">Chiqish</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <div class="konteyner admin-tana">
    <?php if ($me): ?>
    <nav class="admin-menyu" aria-label="Boshqaruv menyusi">
      <a href="<?= url('/admin') ?>"<?= $active('/admin') ?>>Bosh panel</a>
      <a href="<?= url('/admin/yangiliklar') ?>"<?= $active('/admin/yangiliklar') ?>><?= $role === 'reporter' ? 'Mening yangiliklarim' : 'Yangiliklar' ?></a>
      <a href="<?= url('/admin/yangiliklar/yangi') ?>">+ Yangilik yozish</a>
      <?php if ($role !== 'reporter'): ?>
        <a href="<?= url('/admin/tahrir-navbati') ?>"<?= $active('/admin/tahrir-navbati') ?>>Tahrir navbati</a>
        <a href="<?= url('/admin/ruknlar') ?>"<?= $active('/admin/ruknlar') ?>>Ruknlar</a>
        <a href="<?= url('/admin/mualliflar') ?>"<?= $active('/admin/mualliflar') ?>>Mualliflar</a>
      <?php endif; ?>
      <a href="<?= url('/admin/fayllar') ?>"<?= $active('/admin/fayllar') ?>>Fayllar</a>
      <?php if ($role === 'admin'): ?>
        <a href="<?= url('/admin/foydalanuvchilar') ?>"<?= $active('/admin/foydalanuvchilar') ?>>Foydalanuvchilar</a>
        <a href="<?= url('/admin/xabarlar') ?>"<?= $active('/admin/xabarlar') ?>>Aloqa xabarlari</a>
      <?php endif; ?>
      <a href="<?= url('/profil') ?>"<?= $active('/profil') ?>>Profil</a>
    </nav>
    <?php endif; ?>

    <main class="admin-mazmun" id="asosiy">
      <?php require __DIR__ . '/../partials/flash.php'; ?>
      <?= $content ?>
    </main>
  </div>

  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
