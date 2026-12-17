<div class="sahifa">
  <h1 class="bolim-nomi">Sayt haqida</h1>
  <p><b>TezkorXabar</b> — onlayn matbuot va yangiliklar portali. Sayt “Web dasturlashga kirish” fanidan mustaqil taʼlim loyihasi sifatida ishlab chiqilgan.</p>
  <p>Portalda yangiliklar tahririyat jarayonidan o‘tadi: muxbir qoralama yozadi va tahrirga yuboradi, muharrir uni tekshirib tasdiqlaydi yoki tuzatishga qaytaradi, so‘ngra nashr qiladi.</p>
  <p>Ruknlar:</p>
  <ul>
    <?php foreach ($rubrics as $r): ?>
      <li><a href="<?= url('/rukn/' . $r['slug']) ?>"><?= e($r['name']) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <p>Foydalanilgan texnologiyalar: HTML, CSS, JavaScript, sof PHP (MVC arxitekturasi) va MySQL.</p>
  <p>Saytdagi yangiliklar o‘quv maqsadida yozilgan namuna matnlardir.</p>
</div>
