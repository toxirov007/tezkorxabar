<?php use App\Models\News; use App\Models\Review; ?>
<h1>Bosh panel</h1>
<p class="izoh">
  <?php if ($user['role_code'] === 'reporter'): ?>
    Siz <b>muxbir</b>siz: yangilik yozasiz, rasm biriktirasiz va tahrirga yuborasiz. Nashr qilishni muharrir bajaradi.
  <?php elseif ($user['role_code'] === 'editor'): ?>
    Siz <b>muharrir</b>siz: tahrir navbatidagi yangiliklarni ko‘rib chiqasiz, tasdiqlaysiz yoki qaytarasiz va nashr qilasiz.
  <?php else: ?>
    Siz <b>administrator</b>siz: barcha bo‘limlar, hisoblar va rollar sizning nazoratingizda.
  <?php endif; ?>
</p>

<div class="statistika">
  <?php foreach ($counts as $status => $count): ?>
    <a class="stat stat-<?= e($status) ?>" href="<?= url('/admin/yangiliklar?status=' . $status) ?>">
      <span class="stat-son"><?= $count ?></span>
      <span class="stat-nom"><?= e(News::STATUSES[$status]) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if ($unread > 0): ?>
  <p class="bildirish bildirish-ok"><a href="<?= url('/admin/xabarlar') ?>">Aloqa shaklidan <?= $unread ?> ta o‘qilmagan xabar bor →</a></p>
<?php endif; ?>

<div class="panel-ustunlar">
  <section class="panel">
    <h2>Mening so‘nggi yangiliklarim</h2>
    <?php if (!$mine): ?>
      <p>Hali yangilik yozmagansiz. <a href="<?= url('/admin/yangiliklar/yangi') ?>">Birinchisini yozing →</a></p>
    <?php else: ?>
      <ul class="oddiy-royxat">
        <?php foreach ($mine as $n): ?>
          <li><a href="<?= url('/admin/yangiliklar/' . $n['id']) ?>"><?= e($n['title']) ?></a> <?php $s = $n['status']; require __DIR__ . '/../partials/status.php'; ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <?php if ($user['role_code'] !== 'reporter'): ?>
  <section class="panel">
    <h2>Tahrir navbati (<?= count($queue) ?>)</h2>
    <?php if (!$queue): ?>
      <p>Navbat bo‘sh.</p>
    <?php else: ?>
      <ul class="oddiy-royxat">
        <?php foreach (array_slice($queue, 0, 6) as $q): ?>
          <li><a href="<?= url('/admin/yangiliklar/' . $q['id']) ?>"><?= e($q['title']) ?></a>
            <?php $s = $q['status']; require __DIR__ . '/../partials/status.php'; ?>
            <span class="vaqt"><?= (int) $q['waiting_hours'] ?> soat kutmoqda</span></li>
        <?php endforeach; ?>
      </ul>
      <a href="<?= url('/admin/tahrir-navbati') ?>">Butun navbat →</a>
    <?php endif; ?>
  </section>

  <section class="panel panel-keng">
    <h2>So‘nggi harakatlar</h2>
    <ul class="oddiy-royxat">
      <?php foreach ($recent as $r): ?>
        <li><span class="vaqt"><?= e(format_date($r['created_at'])) ?></span>
          <b><?= e($r['actor_name']) ?></b> — <?= e(Review::ACTION_LABELS[$r['action']]) ?>:
          <a href="<?= url('/admin/yangiliklar/' . $r['news_id']) ?>"><?= e($r['title']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endif; ?>
</div>
