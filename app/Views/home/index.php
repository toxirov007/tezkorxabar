<?php /** Bosh sahifa */ ?>
<h1 class="korinmas">TezkorXabar — so‘nggi yangiliklar</h1>

<?php if ($lead === null): ?>
  <div class="sahifa"><p>Hozircha nashr qilingan yangiliklar yo‘q.</p></div>
<?php else: ?>
  <!-- Bosh yangilik va yonidagi sarlavhalar -->
  <section class="bosh-blok" aria-label="Asosiy yangilik">
    <div class="bosh-yangilik">
      <a href="<?= url('/yangilik/' . $lead['id'] . '/' . $lead['slug']) ?>" tabindex="-1" aria-hidden="true">
        <?php if ($lead['image_id']): ?>
          <img src="<?= url('/fayl/' . $lead['image_id']) ?>" alt="" width="800" height="450">
        <?php endif; ?>
      </a>
      <a class="kategoriya" href="<?= url('/rukn/' . $lead['rubric_slug']) ?>"><?= e($lead['rubric_name']) ?></a>
      <span class="vaqt"> | <?= e(format_date($lead['published_at'])) ?></span>
      <h2><a href="<?= url('/yangilik/' . $lead['id'] . '/' . $lead['slug']) ?>"><?= e($lead['title']) ?></a></h2>
      <p><?= e($lead['summary']) ?></p>
    </div>
    <div class="bosh-royxat">
      <?php foreach ($headlines as $n) { require __DIR__ . '/../partials/row.php'; } ?>
    </div>
  </section>

  <div class="ikki-ustun">
    <div class="chap">
      <?php if ($featured): ?>
        <h2 class="bolim-nomi">Muharrir tanlovi</h2>
        <div class="kartalar">
          <?php foreach ($featured as $n) { require __DIR__ . '/../partials/card.php'; } ?>
        </div>
      <?php endif; ?>

      <div class="reklama">Reklama joyi</div>

      <h2 class="bolim-nomi">Boshqa yangiliklar</h2>
      <div class="kartalar">
        <?php foreach ($others as $n) { require __DIR__ . '/../partials/card.php'; } ?>
      </div>
      <p class="hammasi"><a class="tugma" href="<?= url('/yangiliklar') ?>">Barcha yangiliklar →</a></p>
    </div>

    <aside class="ong">
      <h2 class="bolim-nomi">Ko‘p o‘qilgan</h2>
      <?php foreach ($popular as $n): ?>
        <div class="qator">
          <h4><a href="<?= url('/yangilik/' . $n['id'] . '/' . $n['slug']) ?>"><?= e($n['title']) ?></a></h4>
          <span class="vaqt">👁 <?= (int) $n['views'] ?> marta o‘qilgan</span>
        </div>
      <?php endforeach; ?>

      <h2 class="bolim-nomi bolim-orasi">Ruknlar</h2>
      <ul class="rukn-royxat">
        <?php foreach ($rubrics as $r): ?>
          <li><a href="<?= url('/rukn/' . $r['slug']) ?>"><?= e($r['name']) ?></a> <span class="son"><?= (int) $r['news_count'] ?></span></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </div>
<?php endif; ?>
