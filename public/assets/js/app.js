/*
 * TezkorXabar — brauzer tomonidagi interaktiv imkoniyatlar.
 *
 * 1) Forma qiymatlarini tekshirish (data-validate) — foydalanuvchiga tez xabar berish uchun.
 *    Asosiy nazorat baribir serverda: JavaScript o'chirilsa ham server tekshiradi.
 * 2) Interaktiv qidiruv: yozish paytida sarlavha takliflari (fetch + JSON)
 *    va jadval ichida tezkor filtrlash (data-live-filter).
 * 3) Mavzuga oid hisoblash: matnning so'zlar soni va o'qish vaqtini hisoblash,
 *    belgilar hisoblagichi, sarlavhadan manzil (slug) yasash.
 *
 * Xavfsizlik: serverdan kelgan matn DOMga faqat textContent orqali qo'yiladi (XSS bo'lmaydi).
 */
(function () {
  'use strict';

  // ---------------------------------------------------------------
  // Umumiy: bugungi sana
  // ---------------------------------------------------------------
  var oylar = ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun',
               'iyul', 'avgust', 'sentabr', 'oktabr', 'noyabr', 'dekabr'];
  var bugun = document.getElementById('bugun');
  if (bugun) {
    var d = new Date();
    bugun.textContent = 'Bugun: ' + d.getDate() + '-' + oylar[d.getMonth()] + ', ' + d.getFullYear() + '-yil';
  }

  // Mobil menyu tugmasi
  var menyuTugma = document.querySelector('.menyu-tugma');
  if (menyuTugma) {
    menyuTugma.addEventListener('click', function () {
      var ochiq = menyuTugma.getAttribute('aria-expanded') === 'true';
      menyuTugma.setAttribute('aria-expanded', String(!ochiq));
      document.getElementById('asosiy-menyu').classList.toggle('ochiq', !ochiq);
    });
  }

  // Bildirishnomani yopish
  document.querySelectorAll('.bildirish-yop').forEach(function (btn) {
    btn.addEventListener('click', function () { btn.parentElement.remove(); });
  });

  // O'chirish kabi amallardan oldin tasdiqlash
  document.addEventListener('submit', function (e) {
    var form = e.target;
    var msg = form.getAttribute('data-confirm');
    var btn = e.submitter;
    if (btn && btn.hasAttribute('data-confirm')) {
      msg = btn.getAttribute('data-confirm');
    }
    if (msg && !window.confirm(msg)) {
      e.preventDefault();
    }
  }, true);

  // Filtr tanlanganda forma avtomatik yuboriladi
  document.querySelectorAll('form[data-auto-submit] select').forEach(function (sel) {
    sel.addEventListener('change', function () { sel.form.requestSubmit ? sel.form.requestSubmit() : sel.form.submit(); });
  });

  // ---------------------------------------------------------------
  // 1. FORMA QIYMATLARINI TEKSHIRISH
  // ---------------------------------------------------------------
  var LIMITLAR = { image: 2, pdf: 5, video: 20 }; // MB
  var TURLAR = { jpg: 'image', jpeg: 'image', png: 'image', webp: 'image', pdf: 'pdf', mp4: 'video' };

  function maydonXatosi(el) {
    var v = el.value.trim();
    var nomi = (document.querySelector('label[for="' + el.id + '"]') || {}).textContent || 'Maydon';
    nomi = nomi.replace(/\(.*\)/, '').trim();

    if (el.type === 'file') {
      if (!el.files.length) { return el.required ? 'Fayl tanlang.' : ''; }
      var f = el.files[0];
      var ext = f.name.split('.').pop().toLowerCase();
      var tur = TURLAR[ext];
      if (!tur) { return 'Faqat JPG, PNG, WEBP, PDF yoki MP4 fayl yuklash mumkin.'; }
      var kutilgan = el.getAttribute('data-max-kind');
      if (kutilgan && kutilgan !== 'auto' && kutilgan !== tur) { return 'Faylni faqat shu turdagi fayl bilan almashtirish mumkin.'; }
      if (f.size > LIMITLAR[tur] * 1024 * 1024) { return 'Fayl hajmi ' + LIMITLAR[tur] + ' MB dan oshmasligi kerak.'; }
      return '';
    }
    if (v === '') { return el.required ? '«' + nomi + '» to‘ldirilishi shart.' : ''; }
    if (el.minLength > 0 && v.length < el.minLength) { return '«' + nomi + '» kamida ' + el.minLength + ' ta belgi bo‘lishi kerak (hozir ' + v.length + ').'; }
    if (el.maxLength > 0 && v.length > el.maxLength) { return '«' + nomi + '» ko‘pi bilan ' + el.maxLength + ' ta belgi.'; }
    if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) { return 'Elektron pochta manzili noto‘g‘ri.'; }
    if (el.type === 'number') {
      var n = Number(v);
      if (!Number.isInteger(n) || (el.min !== '' && n < Number(el.min)) || (el.max !== '' && n > Number(el.max))) {
        return '«' + nomi + '» ' + el.min + ' dan ' + el.max + ' gacha butun son bo‘lishi kerak.';
      }
    }
    var naqsh = el.getAttribute('data-pattern');
    if (naqsh && !new RegExp(naqsh).test(v)) { return el.getAttribute('data-pattern-msg') || 'Qiymat shakli noto‘g‘ri.'; }
    var mos = el.getAttribute('data-match');
    if (mos && v !== document.getElementById(mos).value) { return 'Parol tasdig‘i mos kelmadi.'; }
    var keyin = el.getAttribute('data-after');
    if (keyin) {
      var boshi = document.getElementById(keyin).value;
      if (boshi && v < boshi) { return 'Tugash sanasi boshlanish sanasidan oldin bo‘lishi mumkin emas.'; }
    }
    return '';
  }

  function xatoniKorsat(el, xabar) {
    var joy = el.parentElement.querySelector('.js-xato[data-for="' + el.name + '"]');
    if (!joy) {
      joy = document.createElement('span');
      joy.className = 'maydon-xato js-xato';
      joy.setAttribute('data-for', el.name);
      el.insertAdjacentElement('afterend', joy);
    }
    joy.textContent = xabar;
    el.classList.toggle('xato-maydon', xabar !== '');
    el.setAttribute('aria-invalid', xabar !== '' ? 'true' : 'false');
  }

  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    var maydonlar = form.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), textarea, select');
    maydonlar.forEach(function (el) {
      el.addEventListener('blur', function () { xatoniKorsat(el, maydonXatosi(el)); });
      el.addEventListener('change', function () { xatoniKorsat(el, maydonXatosi(el)); });
    });
    form.addEventListener('submit', function (e) {
      var birinchi = null;
      maydonlar.forEach(function (el) {
        var x = maydonXatosi(el);
        xatoniKorsat(el, x);
        if (x && !birinchi) { birinchi = el; }
      });
      if (birinchi) {
        e.preventDefault();
        e.stopImmediatePropagation();
        birinchi.focus();
      }
    });
  });

  // Sanalar filtri: tugash sanasi boshlanishdan oldin bo'lmasin
  document.querySelectorAll('input[data-after]').forEach(function (el) {
    var boshi = document.getElementById(el.getAttribute('data-after'));
    function yangila() { el.min = boshi.value; }
    boshi.addEventListener('change', yangila);
    yangila();
  });

  // ---------------------------------------------------------------
  // 2. INTERAKTIV QIDIRUV
  // ---------------------------------------------------------------
  // 2a) Sarlavha takliflari (serverdan JSON)
  var qidiruv = document.querySelector('input[data-suggest]');
  if (qidiruv && window.fetch) {
    var royxat = document.getElementById('qidiruv-taklif');
    var taymer = null;
    var oxirgi = '';

    function yopish() { royxat.hidden = true; qidiruv.setAttribute('aria-expanded', 'false'); }

    qidiruv.addEventListener('input', function () {
      clearTimeout(taymer);
      var q = qidiruv.value.trim();
      if (q.length < 2) { yopish(); return; }
      taymer = setTimeout(function () {
        oxirgi = q;
        fetch(qidiruv.getAttribute('data-suggest') + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } })
          .then(function (r) { return r.ok ? r.json() : []; })
          .then(function (items) {
            if (q !== oxirgi) { return; }
            royxat.innerHTML = '';
            if (!items.length) {
              var bosh = document.createElement('li');
              bosh.className = 'taklif-bosh';
              bosh.textContent = 'Mos sarlavha topilmadi';
              royxat.appendChild(bosh);
            }
            items.forEach(function (it) {
              var li = document.createElement('li');
              var a = document.createElement('a');
              a.href = it.url;
              a.textContent = it.title;           // textContent — XSS xavfsiz
              var s = document.createElement('small');
              s.textContent = it.rubric;
              a.appendChild(s);
              li.appendChild(a);
              royxat.appendChild(li);
            });
            royxat.hidden = false;
            qidiruv.setAttribute('aria-expanded', 'true');
          })
          .catch(yopish);
      }, 250);
    });
    qidiruv.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { yopish(); }
      if (e.key === 'ArrowDown' && !royxat.hidden) {
        var birinchi = royxat.querySelector('a');
        if (birinchi) { e.preventDefault(); birinchi.focus(); }
      }
    });
    royxat.addEventListener('keydown', function (e) {
      var joriy = document.activeElement.closest('li');
      if (e.key === 'ArrowDown' && joriy && joriy.nextElementSibling) { e.preventDefault(); joriy.nextElementSibling.querySelector('a').focus(); }
      if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (joriy && joriy.previousElementSibling) { joriy.previousElementSibling.querySelector('a').focus(); } else { qidiruv.focus(); }
      }
      if (e.key === 'Escape') { yopish(); qidiruv.focus(); }
    });
    document.addEventListener('click', function (e) { if (!qidiruv.form.contains(e.target)) { yopish(); } });
  }

  // 2b) Jadval qatorlarini yozish paytida filtrlash
  document.querySelectorAll('input[data-live-filter]').forEach(function (inp) {
    var jadval = document.getElementById(inp.getAttribute('data-live-filter'));
    if (!jadval) { return; }
    var izoh = document.createElement('p');
    izoh.className = 'izoh';
    izoh.setAttribute('aria-live', 'polite');
    jadval.parentElement.insertAdjacentElement('afterend', izoh);
    inp.addEventListener('input', function () {
      var q = inp.value.trim().toLowerCase();
      var korinadi = 0;
      var qatorlar = jadval.tBodies[0].rows;
      for (var i = 0; i < qatorlar.length; i++) {
        var mos = qatorlar[i].textContent.toLowerCase().indexOf(q) !== -1;
        qatorlar[i].hidden = !mos;
        if (mos) { korinadi++; }
      }
      izoh.textContent = q ? 'Ko‘rsatilmoqda: ' + korinadi + ' / ' + qatorlar.length : '';
    });
  });

  // ---------------------------------------------------------------
  // 3. MAVZUGA OID HISOBLASH
  // ---------------------------------------------------------------
  // 3a) Belgilar hisoblagichi (sarlavha, lid, xabar)
  document.querySelectorAll('[data-counter]').forEach(function (el) {
    var max = el.maxLength;
    var c = document.createElement('small');
    c.className = 'hisoblagich';
    c.setAttribute('aria-live', 'polite');
    el.insertAdjacentElement('afterend', c);
    function yangila() {
      var n = el.value.length;
      c.textContent = n + ' / ' + max + ' belgi';
      c.classList.toggle('kop', n > max * 0.9);
    }
    el.addEventListener('input', yangila);
    yangila();
  });

  // 3b) So'zlar soni va o'qish vaqti: o'rtacha 180 so'z/daqiqa (serverdagi formula bilan bir xil)
  document.querySelectorAll('[data-reading-time]').forEach(function (el) {
    var joy = document.getElementById(el.getAttribute('data-reading-time'));
    function hisobla() {
      var matn = el.value.trim();
      var sozlar = matn ? matn.split(/\s+/).length : 0;
      var xatbosh = matn ? matn.split(/\n\s*\n/).length : 0;
      var daqiqa = Math.max(1, Math.ceil(sozlar / 180));
      joy.textContent = sozlar + ' so‘z, ' + xatbosh + ' xatboshi, ' + el.value.length + ' belgi · o‘qish vaqti ~' + daqiqa + ' daqiqa' +
        (el.value.length < 300 ? ' · tahrirga yuborish uchun kamida 300 belgi kerak' : '');
    }
    el.addEventListener('input', hisobla);
    hisobla();
  });

  // 3c) Sarlavhadan manzil (slug) yasash — serverdagi qoidaga o'xshash
  function slugify(t) {
    var map = { 'oʻ': 'o', 'gʻ': 'g', "o'": 'o', "g'": 'g', 'o‘': 'o', 'g‘': 'g', 'o’': 'o', 'g’': 'g' };
    t = t.toLowerCase();
    Object.keys(map).forEach(function (k) { t = t.split(k).join(map[k]); });
    return t.replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 180);
  }
  document.querySelectorAll('[data-slug-target]').forEach(function (el) {
    var joy = document.getElementById(el.getAttribute('data-slug-target'));
    el.addEventListener('input', function () { joy.textContent = slugify(el.value) || '—'; });
    if (!joy.textContent) { joy.textContent = slugify(el.value) || '—'; }
  });
  document.querySelectorAll('[data-slug-input]').forEach(function (el) {
    var slug = document.getElementById(el.getAttribute('data-slug-input'));
    var qolda = slug.value !== '';
    slug.addEventListener('input', function () { qolda = slug.value !== ''; });
    el.addEventListener('input', function () { if (!qolda) { slug.value = slugify(el.value); } });
  });

  // Maqola sahifasi: havolani nusxalash
  document.querySelectorAll('[data-copy-link]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var xabar = btn.nextElementSibling;
      if (navigator.clipboard) {
        navigator.clipboard.writeText(window.location.href).then(function () { xabar.textContent = 'Havola nusxalandi!'; });
      } else {
        xabar.textContent = window.location.href;
      }
    });
  });
})();
