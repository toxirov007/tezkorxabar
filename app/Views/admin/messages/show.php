<h1>Xabar #<?= (int) $message['id'] ?></h1>
<dl class="malumot">
  <div><dt>Kimdan</dt><dd><?= e($message['name']) ?></dd></div>
  <div><dt>Email</dt><dd><?= e($message['email']) ?></dd></div>
  <div><dt>Vaqt</dt><dd><?= e(format_date($message['created_at'])) ?></dd></div>
  <div><dt>IP</dt><dd><?= e($message['ip']) ?></dd></div>
  <div><dt>Pochta</dt><dd><?= e($message['mail_status']) ?><?= $message['mail_error'] ? ' — ' . e($message['mail_error']) : '' ?></dd></div>
</dl>
<section class="panel">
  <h2>Xabar matni</h2>
  <div class="matn"><?= paragraphs($message['message']) ?></div>
</section>
<p><a href="<?= url('/admin/xabarlar') ?>">← Barcha xabarlar</a></p>
