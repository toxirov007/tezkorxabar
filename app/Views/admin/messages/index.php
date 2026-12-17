<h1>Aloqa xabarlari</h1>
<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon filtr-keng">
    <label for="m-q">Qidiruv</label>
    <input type="search" id="m-q" name="q" value="<?= e($q) ?>" maxlength="100">
  </div>
  <div class="filtr-maydon">
    <label for="m-status">Pochta holati</label>
    <select id="m-status" name="status">
      <option value="">Barchasi</option>
      <option value="sent"<?= selected($status, 'sent') ?>>Yuborilgan</option>
      <option value="failed"<?= selected($status, 'failed') ?>>Xato</option>
      <option value="pending"<?= selected($status, 'pending') ?>>Kutilmoqda</option>
    </select>
  </div>
  <div class="filtr-tugmalar"><button type="submit" class="tugma">Qidirish</button></div>
</form>

<?php if (!$items): ?>
  <p class="bosh-natija">Xabar yo‘q.</p>
<?php else: ?>
<div class="jadval-ora">
<table class="jadval">
  <thead><tr><th>#</th><th>Kimdan</th><th>Xabar</th><th>Pochta</th><th>Vaqt</th></tr></thead>
  <tbody>
    <?php foreach ($items as $m): ?>
      <tr class="<?= $m['is_read'] ? '' : 'oqilmagan' ?>">
        <td><?= $m['id'] ?></td>
        <td><?= e($m['name']) ?><br><span class="vaqt"><?= e($m['email']) ?></span></td>
        <td><a href="<?= url('/admin/xabarlar/' . $m['id']) ?>"><?= e(mb_strimwidth($m['message'], 0, 90, '…')) ?></a></td>
        <td><span class="pochta pochta-<?= e($m['mail_status']) ?>"><?= e(['sent' => 'Yuborildi', 'failed' => 'Xato', 'pending' => 'Kutilmoqda'][$m['mail_status']]) ?></span></td>
        <td class="vaqt"><?= e(format_date($m['created_at'])) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require __DIR__ . '/../../partials/pagination.php'; ?>
<?php endif; ?>
