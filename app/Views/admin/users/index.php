<div class="sarlavha-qator">
  <h1>Foydalanuvchilar</h1>
  <a class="tugma" href="<?= url('/admin/foydalanuvchilar/yangi') ?>">+ Yangi hisob</a>
</div>
<form class="filtr" method="get" data-auto-submit>
  <div class="filtr-maydon filtr-keng">
    <label for="us-q">Ism yoki email</label>
    <input type="search" id="us-q" name="q" value="<?= e($q) ?>" maxlength="100">
  </div>
  <div class="filtr-maydon">
    <label for="us-role">Rol</label>
    <select id="us-role" name="role">
      <option value="">Barchasi</option>
      <?php foreach ($roles as $r): ?>
        <option value="<?= e($r['code']) ?>"<?= selected($role, $r['code']) ?>><?= e($r['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filtr-tugmalar"><button type="submit" class="tugma">Qidirish</button></div>
</form>

<div class="jadval-ora">
<table class="jadval">
  <thead><tr><th>ID</th><th>F.I.Sh.</th><th>Email</th><th>Rol</th><th>Faol</th><th>Oxirgi kirish</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($items as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= e($u['full_name']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><span class="rol rol-<?= e($u['role_code']) ?>"><?= e($u['role_name']) ?></span></td>
        <td><?= $u['is_active'] ? 'Ha' : 'Bloklangan' ?></td>
        <td class="vaqt"><?= e(format_date($u['last_login_at'])) ?></td>
        <td><a class="tugma tugma-kichik" href="<?= url('/admin/foydalanuvchilar/' . $u['id'] . '/tahrirlash') ?>">Tahrirlash</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require __DIR__ . '/../../partials/pagination.php'; ?>
