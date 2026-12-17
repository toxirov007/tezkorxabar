<?php
/** Ommaviy sahifalar maketi. @var string $content */
use App\Core\Auth;
use App\Core\Request;

$menuRubrics ??= [];
$current = Request::path();
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'TezkorXabar') ?></title>
  <meta name="description" content="<?= e($description ?? 'TezkorXabar — onlayn matbuot va yangiliklar portali.') ?>">
  <?php if (!empty($noindex)): ?>
  <meta name="robots" content="noindex, nofollow">
  <?php endif; ?>
  <meta property="og:title" content="<?= e($title ?? 'TezkorXabar') ?>">
  <meta property="og:description" content="<?= e($description ?? '') ?>">
  <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
  <?php $origin = Request::scheme() . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'); ?>
  <?php if (!empty($canonical)): ?>
  <link rel="canonical" href="<?= e($origin . $canonical) ?>">
  <meta property="og:url" content="<?= e($origin . $canonical) ?>">
  <?php endif; ?>
  <?php if (!empty($ogImage)): ?>
  <meta property="og:image" content="<?= e($origin . $ogImage) ?>">
  <?php endif; ?>
  <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body data-base="<?= e(Request::basePath()) ?>">
  <a class="otish" href="#asosiy">Asosiy mazmunga o‘tish</a>

  <!-- ===== TEPA QISM ===== -->
  <div class="tepa-chiziq">
    <div class="konteyner">
      <span id="bugun"></span>
      <span>
        <a href="<?= url('/haqida') ?>">Sayt haqida</a>
        <a href="<?= url('/aloqa') ?>">Aloqa</a>
        <?php if (Auth::check()): ?>
          <a href="<?= url('/admin') ?>">Boshqaruv paneli</a>
        <?php else: ?>
          <a href="<?= url('/kirish') ?>">Kirish</a>
        <?php endif; ?>
      </span>
    </div>
  </div>

  <header class="sarlavha-qism">
    <div class="konteyner">
      <a class="logo" href="<?= url('/') ?>">Tezkor<span>Xabar</span></a>

      <!-- Qidiruv: server tomonida /yangiliklar?q=..., JavaScript esa yozish paytida takliflar ko'rsatadi -->
      <form class="qidiruv" action="<?= url('/yangiliklar') ?>" method="get" role="search">
        <label for="sayt-qidiruv" class="korinmas">Yangilik qidirish</label>
        <input type="search" id="sayt-qidiruv" name="q" placeholder="Yangilik qidirish..." autocomplete="off"
               value="<?= e($_GET['q'] ?? '') ?>" maxlength="100" data-suggest="<?= url('/api/qidiruv') ?>"
               aria-controls="qidiruv-taklif" aria-expanded="false">
        <button type="submit">Qidirish</button>
        <ul class="takliflar" id="qidiruv-taklif" role="listbox" hidden></ul>
      </form>
    </div>
  </header>

  <!-- ===== MENYU ===== -->
  <nav class="menyu" aria-label="Asosiy menyu">
    <div class="konteyner">
      <button type="button" class="menyu-tugma" aria-expanded="false" aria-controls="asosiy-menyu">☰ Menyu</button>
      <ul id="asosiy-menyu">
        <li><a href="<?= url('/') ?>"<?= $current === '/' ? ' aria-current="page"' : '' ?>>Bosh sahifa</a></li>
        <li><a href="<?= url('/yangiliklar') ?>"<?= $current === '/yangiliklar' ? ' aria-current="page"' : '' ?>>Yangiliklar</a></li>
        <?php foreach ($menuRubrics as $r): ?>
          <li><a href="<?= url('/rukn/' . $r['slug']) ?>"<?= $current === '/rukn/' . $r['slug'] ? ' aria-current="page"' : '' ?>><?= e($r['name']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= url('/ruknlar') ?>"<?= $current === '/ruknlar' ? ' aria-current="page"' : '' ?>>Ruknlar</a></li>
        <li><a href="<?= url('/mualliflar') ?>"<?= str_starts_with($current, '/muallif') ? ' aria-current="page"' : '' ?>>Mualliflar</a></li>
      </ul>
    </div>
  </nav>

  <!-- ===== ASOSIY QISM ===== -->
  <main class="asosiy" id="asosiy">
    <div class="konteyner">
      <?php require __DIR__ . '/../partials/flash.php'; ?>
      <?= $content ?>
    </div>
  </main>

  <!-- ===== PASTKI QISM ===== -->
  <footer class="pastki">
    <div class="konteyner">
      <div>
        <h4>TezkorXabar</h4>
        <p>Onlayn matbuot va yangiliklar portali.</p>
        <p>O‘quv loyihasi sifatida tayyorlangan.</p>
      </div>
      <div>
        <h4>Sahifalar</h4>
        <a href="<?= url('/') ?>">Bosh sahifa</a>
        <a href="<?= url('/yangiliklar') ?>">Barcha yangiliklar</a>
        <a href="<?= url('/haqida') ?>">Sayt haqida</a>
        <a href="<?= url('/aloqa') ?>">Aloqa</a>
      </div>
      <div>
        <h4>Tahririyat</h4>
        <a href="<?= url('/mualliflar') ?>">Mualliflar</a>
        <a href="<?= url('/ruknlar') ?>">Ruknlar</a>
        <a href="<?= url('/royxatdan-otish') ?>">Muxbir bo‘lish</a>
      </div>
    </div>
  </footer>
  <div class="mualliflik">&copy; <?= date('Y') ?> TezkorXabar. Barcha huquqlar himoyalangan.</div>

  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
