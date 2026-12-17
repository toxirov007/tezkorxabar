<?php /** Bitta yangilik sahifasi. @var array $news */ ?>
<div class="ikki-ustun">
  <article class="chap maqola" data-reading>
    <nav class="yol" aria-label="Sahifa yo‘li">
      <a href="<?= url('/') ?>">Bosh sahifa</a> ›
      <a href="<?= url('/rukn/' . $news['rubric_slug']) ?>"><?= e($news['rubric_name']) ?></a>
    </nav>
    <a class="kategoriya" href="<?= url('/rukn/' . $news['rubric_slug']) ?>"><?= e($news['rubric_name']) ?></a>
    <span class="vaqt"> | <time datetime="<?= e($news['published_at']) ?>"><?= e(format_date($news['published_at'])) ?></time></span>
    <h1><?= e($news['title']) ?></h1>
    <p class="meta">
      Muallif: <a href="<?= url('/muallif/' . $news['author_id']) ?>"><?= e($news['author_name']) ?></a>
      · 👁 <?= (int) $news['views'] ?>
      · <span>O‘qish vaqti: ~<?= $minutes ?> daqiqa</span>
    </p>
    <p class="qisqa"><?= e($news['summary']) ?></p>

    <?php if ($news['image_id']): ?>
      <img src="<?= url('/fayl/' . $news['image_id']) ?>" alt="<?= e($news['title']) ?>" width="800" height="450">
    <?php endif; ?>

    <div class="matn"><?= paragraphs($news['body']) ?></div>

    <?php foreach ($videos as $v): ?>
      <figure class="video">
        <video controls preload="metadata" src="<?= url('/fayl/' . $v['id']) ?>"></video>
        <?php if ($v['title']): ?><figcaption><?= e($v['title']) ?></figcaption><?php endif; ?>
      </figure>
    <?php endforeach; ?>

    <?php if ($pdfs): ?>
      <div class="hujjatlar">
        <h2>Biriktirilgan hujjatlar</h2>
        <?php foreach ($pdfs as $p): ?>
          <a class="hujjat" href="<?= url('/fayl/' . $p['id']) ?>" target="_blank" rel="noopener">
            📄 <?= e($p['title'] ?: $p['original_name']) ?> <span class="vaqt">(PDF, <?= format_size((int) $p['size']) ?>)</span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="ulashish">
      <button type="button" class="tugma" data-copy-link>Havolani nusxalash</button>
      <span class="nusxa-xabar" aria-live="polite"></span>
    </div>
  </article>

  <aside class="ong">
    <h2 class="bolim-nomi">Mavzuga oid</h2>
    <?php if (!$related): ?>
      <p class="vaqt">Bu ruknda boshqa yangilik yo‘q.</p>
    <?php endif; ?>
    <?php foreach ($related as $n) { require __DIR__ . '/../partials/row.php'; } ?>
  </aside>
</div>
