<?php
/** Yangilikni batafsil ko'rish: maʼlumot, fayllar, jarayon tugmalari va tahrir tarixi */
use App\Core\Uploader;
use App\Models\Review;
use App\Models\Workflow;
?>
<div class="sarlavha-qator">
  <h1><?= e($news['title']) ?></h1>
  <div>
    <?php if ($news['status'] === 'published'): ?>
      <a class="tugma tugma-oddiy" href="<?= url('/yangilik/' . $news['id'] . '/' . $news['slug']) ?>" target="_blank" rel="noopener">Saytda ko‘rish ↗</a>
    <?php endif; ?>
    <?php if ($canEdit): ?>
      <a class="tugma" href="<?= url('/admin/yangiliklar/' . $news['id'] . '/tahrirlash') ?>">Tahrirlash</a>
    <?php endif; ?>
    <?php if ($canDelete): ?>
      <form method="post" action="<?= url('/admin/yangiliklar/' . $news['id'] . '/ochirish') ?>" class="ichki-forma"
            data-confirm="«<?= e($news['title']) ?>» butunlay o‘chirilsinmi? Biriktirilgan fayllar ham o‘chadi.">
        <?= csrf_field() ?>
        <button type="submit" class="tugma tugma-xavf">O‘chirish</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<dl class="malumot">
  <div><dt>Holat</dt><dd><?php $s = $news['status']; require __DIR__ . '/../../partials/status.php'; ?></dd></div>
  <div><dt>Rukn</dt><dd><?= e($news['rubric_name']) ?></dd></div>
  <div><dt>Muallif</dt><dd><?= e($news['author_name']) ?></dd></div>
  <div><dt>Yaratgan</dt><dd><?= e($news['creator_name']) ?></dd></div>
  <div><dt>Yaratilgan</dt><dd><?= e(format_date($news['created_at'])) ?></dd></div>
  <div><dt>Nashr sanasi</dt><dd><?= e(format_date($news['published_at'])) ?></dd></div>
  <div><dt>Ko‘rishlar</dt><dd><?= (int) $news['views'] ?></dd></div>
  <div><dt>O‘qish vaqti</dt><dd>~<?= $minutes ?> daqiqa</dd></div>
</dl>

<!-- ===== ASOSIY JARAYON: holatni o'zgartirish ===== -->
<section class="panel jarayon" id="jarayon">
  <h2>Tahririyat jarayoni</h2>
  <ol class="bosqichlar" aria-label="Jarayon bosqichlari">
    <?php foreach (['draft' => 'Qoralama', 'review' => 'Tahrirda', 'approved' => 'Tasdiqlangan', 'published' => 'Nashr'] as $k => $label): ?>
      <li class="<?= $news['status'] === $k || ($news['status'] === 'returned' && $k === 'draft') ? 'joriy' : '' ?>"><?= $label ?></li>
    <?php endforeach; ?>
  </ol>

  <?php if (in_array($news['status'], ['draft', 'returned'], true) && $problems): ?>
    <div class="bildirish bildirish-xato">
      Tahrirga yuborishdan oldin:
      <ul><?php foreach ($problems as $p): ?><li><?= e($p) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <?php if (!$actions): ?>
    <p class="izoh">Hozirgi holatda siz uchun mavjud amal yo‘q.</p>
  <?php else: ?>
    <form method="post" action="<?= url('/admin/yangiliklar/' . $news['id'] . '/holat') ?>" class="forma jarayon-forma">
      <?= csrf_field() ?>
      <!-- Forma ochilgan paytdagi holat: takroriy yoki eskirgan so'rovni server aniqlaydi -->
      <input type="hidden" name="expected_status" value="<?= e($news['status']) ?>">
      <label for="w-comment">Izoh <small>(tuzatishga qaytarishda majburiy)</small></label>
      <textarea id="w-comment" name="comment" rows="2" maxlength="500"></textarea>
      <div class="forma-tugmalar">
        <?php foreach ($actions as $act => $label): ?>
          <button type="submit" name="action" value="<?= e($act) ?>" class="tugma tugma-<?= e($act) ?>"
            <?= in_array($act, ['return', 'archive'], true) ? 'data-confirm="«' . e($label) . '» amalini bajarasizmi?"' : '' ?>><?= e($label) ?></button>
        <?php endforeach; ?>
      </div>
    </form>
  <?php endif; ?>
</section>

<section class="panel">
  <h2>Mazmun</h2>
  <p class="qisqa"><b><?= e($news['summary']) ?></b></p>
  <div class="matn"><?= paragraphs($news['body']) ?></div>
</section>

<!-- ===== FAYLLAR ===== -->
<section class="panel" id="fayllar">
  <h2>Fayllar</h2>
  <?php if (!$files): ?>
    <p>Fayl biriktirilmagan.</p>
  <?php else: ?>
    <div class="fayllar">
      <?php foreach ($files as $f): ?>
        <div class="fayl">
          <?php if ($f['kind'] === 'image'): ?>
            <img src="<?= url('/fayl/' . $f['id']) ?>" alt="<?= e($f['title'] ?? '') ?>" loading="lazy">
          <?php elseif ($f['kind'] === 'video'): ?>
            <video src="<?= url('/fayl/' . $f['id']) ?>" controls preload="metadata"></video>
          <?php else: ?>
            <a class="pdf-belgi" href="<?= url('/fayl/' . $f['id']) ?>" target="_blank" rel="noopener">PDF</a>
          <?php endif; ?>
          <p><b><?= e(Uploader::KINDS[$f['kind']]['label']) ?>:</b> <?= e($f['title'] ?: $f['original_name']) ?><br>
            <span class="vaqt"><?= e($f['original_name']) ?> · <?= format_size((int) $f['size']) ?></span></p>
          <?php if ($canEdit): ?>
            <form method="post" enctype="multipart/form-data" action="<?= url('/admin/fayllar/' . $f['id'] . '/almashtirish') ?>" class="fayl-forma" data-validate novalidate>
              <?= csrf_field() ?>
              <input type="file" name="file" required aria-label="Almashtiriladigan fayl" data-max-kind="<?= e($f['kind']) ?>"
                     accept="<?= e(implode(',', array_map(fn($e) => '.' . $e, array_keys(Uploader::KINDS[$f['kind']]['ext'])))) ?>">
              <input type="hidden" name="title" value="">
              <button type="submit" class="tugma tugma-kichik">Almashtirish</button>
            </form>
            <form method="post" action="<?= url('/admin/fayllar/' . $f['id'] . '/ochirish') ?>" class="ichki-forma" data-confirm="Fayl olib tashlansinmi?">
              <?= csrf_field() ?>
              <button type="submit" class="tugma tugma-kichik tugma-xavf">Olib tashlash</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($canEdit): ?>
    <form method="post" enctype="multipart/form-data" action="<?= url('/admin/yangiliklar/' . $news['id'] . '/fayl') ?>" class="forma yuklash-forma" data-validate novalidate>
      <?= csrf_field() ?>
      <h3>Yangi fayl yuklash</h3>
      <p class="izoh">Rasm: JPG, PNG, WEBP — 2 MB gacha · Hujjat: PDF — 5 MB gacha · Video: MP4 — 20 MB gacha</p>
      <label for="u-file">Fayl</label>
      <input type="file" id="u-file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf,.mp4" data-max-kind="auto">
      <label for="u-title">Tavsif (ixtiyoriy)</label>
      <input type="text" id="u-title" name="title" maxlength="150">
      <button type="submit">Yuklash</button>
    </form>
  <?php endif; ?>
</section>

<!-- ===== TAHRIR TARIXI ===== -->
<section class="panel" id="tarix">
  <h2>Tahrir tarixi</h2>
  <?php if (!$history): ?>
    <p>Hali holat o‘zgarmagan (qoralama).</p>
  <?php else: ?>
    <ol class="tarix">
      <?php foreach ($history as $h): ?>
        <li>
          <span class="vaqt"><?= e(format_date($h['created_at'])) ?></span>
          <b><?= e($h['actor_name']) ?></b> (<?= e($h['actor_role']) ?>) — <?= e(Review::ACTION_LABELS[$h['action']]) ?>
          <?php if ($h['comment']): ?><blockquote><?= e($h['comment']) ?></blockquote><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
  <?php endif; ?>
</section>
