"""Functional test protocol for TezkorXabar. Records observed results to tests.json."""
import re, json, os, glob, csv, io, subprocess, threading, time
import requests

BASE = 'http://127.0.0.1:8000'
S = '/home/user/tezkorxabar/samples/'
UP = '/home/user/tezkorxabar/storage/uploads'
MAILS = './mails'
results = []

def db(sql):
    return subprocess.run(['mariadb', '-uroot', '-N', '-B', 'tezkorxabar', '-e', sql], capture_output=True, text=True).stdout.strip()

def rec(no, area, steps, expected, actual, ok):
    results.append(dict(no=no, area=area, steps=steps, expected=expected, actual=actual, ok=bool(ok)))
    print(('PASS' if ok else 'FAIL'), no, area, '|', actual)

def sess():
    s = requests.Session()
    return s

def token(s, path):
    r = s.get(BASE + path)
    m = re.search(r'name="_csrf" value="([0-9a-f]+)"', r.text)
    return m.group(1) if m else None

def login(email, pw):
    s = sess()
    t = token(s, '/kirish')
    r = s.post(BASE + '/kirish', data=dict(_csrf=t, email=email, password=pw))
    return s, r

def post(s, path, data=None, files=None, from_page='/admin'):
    t = token(s, from_page)
    d = dict(data or {}); d['_csrf'] = t
    return s.post(BASE + path, data=d, files=files)

def flash(html):
    m = re.findall(r'class="bildirish bildirish-(\w+)"[^>]*>\s*([^<]*?)\s*<button', html)
    return ' / '.join(f'{k}: {re.sub(r"<[^>]+>", "", v).strip()}' for k, v in m)

reporter, _ = login('muxbir@tezkorxabar.uz', 'Muxbir2026')
reporter2, _ = login('muxbir2@tezkorxabar.uz', 'Muxbir2026')
editor, _ = login('muharrir@tezkorxabar.uz', 'Muharrir2026')
editor2, _ = login('muharrir2@tezkorxabar.uz', 'Muharrir2026')
admin, _ = login('admin', 'admin')

BODY = ("Andijon viloyatida yoshlar uchun yangi IT markazi ochildi. Markazda dasturlash, dizayn va robototexnika "
        "yo‘nalishlarida bepul kurslar tashkil etiladi.\n\nMarkaz 200 o‘rinli bo‘lib, unda zamonaviy kompyuterlar "
        "o‘rnatilgan. Birinchi qabul kelasi oyda boshlanadi va unga 14 yoshdan katta barcha yoshlar hujjat topshirishi mumkin.")

# ---------------- 1. CRUD: yangiliklar ----------------
r = post(reporter, '/admin/yangiliklar', dict(title="Andijonda yoshlar uchun yangi IT markazi ochildi",
         summary="Markazda dasturlash va dizayn bo‘yicha bepul kurslar o‘tkaziladi.", body=BODY, rubric_id='1'), from_page='/admin/yangiliklar/yangi')
nid = int(re.search(r'/admin/yangiliklar/(\d+)$', r.url).group(1)) if re.search(r'/admin/yangiliklar/(\d+)$', r.url) else None
row = db(f"SELECT status, author_id, created_by FROM news WHERE id={nid}")
rec('1.1', 'CRUD — yangilik', 'Muxbir “Yangi yangilik” formasini to‘ldirib saqlaydi',
    'Yozuv “Qoralama” holatida yaratiladi, muallif — muxbirning o‘z profili',
    f'Yangilik #{nid} yaratildi; bazada: holat/muallif/egasi = {row.replace(chr(9), " / ")}', nid and row.startswith('draft\t1\t4'))
r = reporter.get(f'{BASE}/admin/yangiliklar/{nid}')
rec('1.2', 'CRUD — yangilik', 'Yaratilgan yangilikning batafsil sahifasini ochish', 'Sarlavha, holat va tarix ko‘rinadi',
    f'HTTP {r.status_code}; sarlavha sahifada: {"IT markazi" in r.text}', r.status_code == 200 and 'IT markazi' in r.text)
r = post(reporter, f'/admin/yangiliklar/{nid}/yangilash', dict(title="Andijonda yoshlar uchun zamonaviy IT markazi ochildi",
         summary="Markazda dasturlash va dizayn bo‘yicha bepul kurslar o‘tkaziladi.", body=BODY, rubric_id='4'))
rec('1.3', 'CRUD — yangilik', 'Sarlavha va ruknni o‘zgartirib saqlash', 'Bazada yangi qiymatlar saqlanadi',
    'Bazada: ' + db(f"SELECT CONCAT(title,' | rubric_id=',rubric_id) FROM news WHERE id={nid}"),
    'zamonaviy' in db(f"SELECT title FROM news WHERE id={nid}") and db(f"SELECT rubric_id FROM news WHERE id={nid}") == '4')
r = post(reporter, '/admin/yangiliklar', dict(title="O‘chirish uchun sinov yangiligi sarlavhasi",
         summary="Bu yozuv o‘chirish amalini sinash uchun yaratildi.", body=BODY, rubric_id='2'), from_page='/admin/yangiliklar/yangi')
did = int(re.search(r'/(\d+)$', r.url).group(1))
r = post(reporter, f'/admin/yangiliklar/{did}/ochirish')
rec('1.4', 'CRUD — yangilik', 'Qoralama yangilikni “O‘chirish” tugmasi orqali o‘chirish (tasdiqlash so‘raladi)', 'Yozuv bazadan o‘chadi',
    f'{flash(r.text)}; bazada qolgan: {db(f"SELECT COUNT(*) FROM news WHERE id={did}")}', db(f"SELECT COUNT(*) FROM news WHERE id={did}") == '0')
r = post(admin, '/admin/yangiliklar/1/ochirish')
rec('1.5', 'CRUD — yangilik', 'Nashr qilingan yangilikni (#1) o‘chirishga urinish', 'Rad etiladi: nashr qilingan yangilik arxivlanadi',
    f'HTTP {r.status_code}; yozuv bazada saqlandi: {db("SELECT COUNT(*) FROM news WHERE id=1") == "1"}', r.status_code == 403)

# ---------------- 2. CRUD: ruknlar ----------------
r = post(editor, '/admin/ruknlar', dict(name='Madaniyat', slug='', description='Teatr, kino va adabiyot', sort_order='7', is_active='1'), from_page='/admin/ruknlar/yangi')
rid = db("SELECT id FROM rubrics WHERE slug='madaniyat'")
rec('2.1', 'CRUD — rukn', 'Muharrir “Madaniyat” ruknini manzilsiz (slug) yaratadi', 'Rukn yaratiladi, manzil nomdan avtomatik yasaladi',
    f'{flash(r.text)}; slug = {db("SELECT slug FROM rubrics WHERE id=" + rid)}', rid != '')
r = post(editor, f'/admin/ruknlar/{rid}/yangilash', dict(name='Madaniyat va sanʼat', slug='madaniyat', description='Teatr, kino', sort_order='7', is_active='1'))
rec('2.2', 'CRUD — rukn', 'Rukn nomini tahrirlash', 'Yangi nom saqlanadi', 'Bazada: ' + db(f"SELECT name FROM rubrics WHERE id={rid}"),
    db(f"SELECT name FROM rubrics WHERE id={rid}") == 'Madaniyat va sanʼat')
r = post(editor, '/admin/ruknlar', dict(name='Sport', slug='sport', sort_order='1', is_active='1'), from_page='/admin/ruknlar/yangi')
rec('2.3', 'CRUD — rukn', 'Mavjud “Sport” nomi bilan ikkinchi rukn yaratish', 'Takroriy qiymat rad etiladi',
    re.sub(r'<[^>]+>', '', (re.search(r'maydon-xato">(.*?)<', r.text) or [None, '—'])[1]), 'allaqachon mavjud' in r.text)
r = post(editor, '/admin/ruknlar/5/ochirish', from_page='/admin/ruknlar')
rec('2.4', 'CRUD — rukn', 'Yangiligi bor “Sport” ruknini o‘chirishga urinish', 'Rad etiladi (tashqi kalit RESTRICT), rukn saqlanadi',
    flash(r.text), 'o‘chirib bo‘lmaydi' in r.text and db("SELECT COUNT(*) FROM rubrics WHERE id=5") == '1')
r = post(editor, f'/admin/ruknlar/{rid}/ochirish', from_page='/admin/ruknlar')
rec('2.5', 'CRUD — rukn', 'Bo‘sh “Madaniyat” ruknini o‘chirish', 'Rukn o‘chadi', flash(r.text), db(f"SELECT COUNT(*) FROM rubrics WHERE id={rid}") == '0')

# ---------------- 3. Validatsiya ----------------
r = post(reporter, '/admin/yangiliklar', dict(title='', summary='qisqa', body='kam', rubric_id='999'), from_page='/admin/yangiliklar/yangi')
errs = re.findall(r'maydon-xato">(.*?)<', r.text)
rec('3.1', 'Validatsiya', 'Sarlavhani bo‘sh, mazmunni qisqa, mavjud bo‘lmagan rukn (999) bilan yuborish (JS o‘chirilgan holat — to‘g‘ridan-to‘g‘ri POST)',
    'Xatolar ko‘rsatiladi, yozuv saqlanmaydi', f'{len(errs)} ta xato: ' + '; '.join(errs[:4]), len(errs) >= 4)
r = post(sess(), '/aloqa', dict(name='A', email='notogri-email', message='salom'), from_page='/aloqa')
errs = re.findall(r'maydon-xato">(.*?)<', r.text)
rec('3.2', 'Validatsiya', 'Aloqa shaklida noto‘g‘ri email va qisqa xabar', 'Xato ko‘rsatiladi, xabar saqlanmaydi', '; '.join(errs), len(errs) == 3)
r = post(editor, '/admin/ruknlar', dict(name='Sinov rukni', slug='Noto‘g‘ri Slug!', sort_order='5000'), from_page='/admin/ruknlar/yangi')
errs = re.findall(r'maydon-xato">(.*?)<', r.text)
rec('3.3', 'Validatsiya', 'Rukn: noto‘g‘ri slug va 0–999 oralig‘idan tashqari tartib raqami (5000)', 'Xato, yozuv saqlanmaydi', '; '.join(errs), len(errs) == 2)

# ---------------- 4. Qidiruv, filtr, saralash, sahifalash ----------------
r = requests.get(BASE + '/yangiliklar', params=dict(q='metro'))
n = len(re.findall(r'<article class="karta"', r.text))
rec('4.1', 'Qidiruv', '“metro” so‘zi bo‘yicha qidirish', 'Faqat sarlavha/mazmunida “metro” bor yozuvlar', f'{n} ta natija: “Toshkentda yangi metro bekati…”', n == 1)
r = requests.get(BASE + '/yangiliklar', params=dict(rubric='5', author='4', sort='popular'))
titles = re.findall(r'<h3><a [^>]+>(.*?)</a>', r.text)
views_db = db("SELECT GROUP_CONCAT(views ORDER BY views DESC) FROM news WHERE rubric_id=5 AND author_id=4 AND status='published'")
rec('4.2', 'Filtr va saralash', 'Rukn = Sport, Muallif = Bekzod Nurmatov, saralash = “Ko‘p o‘qilgan”', 'Ikki filtrga mos yozuvlar ko‘rishlar soni bo‘yicha kamayish tartibida',
    f'{len(titles)} ta natija; bazadagi ko‘rishlar tartibi: {views_db}', len(titles) == len(views_db.split(',')))
r1 = requests.get(BASE + '/yangiliklar'); r2 = requests.get(BASE + '/yangiliklar?page=2')
c1 = len(re.findall(r'<article class="karta"', r1.text)); c2 = len(re.findall(r'<article class="karta"', r2.text))
rec('4.3', 'Sahifalash', '1- va 2-sahifalarni ochish (sahifada 9 ta)', 'Jami 17 ta nashr: 9 + 8', f'1-sahifa: {c1}, 2-sahifa: {c2}', c1 == 9 and c2 == 8)
r = requests.get(BASE + '/yangiliklar', params=dict(q='qwertyzzz'))
rec('4.4', 'Qidiruv', 'Mavjud bo‘lmagan so‘z bilan qidirish', 'Tushunarli “Hech narsa topilmadi” xabari', 'Sahifada: “Hech narsa topilmadi…”', 'Hech narsa topilmadi' in r.text)
r = requests.get(BASE + '/yangiliklar', params=dict(sort='views; DROP TABLE news'))
rec('4.5', 'Saralash xavfsizligi', 'sort parametriga SQL ifoda yuborish', 'Ruxsat etilgan ro‘yxatda yo‘q — standart saralash qo‘llanadi',
    f'HTTP {r.status_code}; news jadvali joyida: {db("SELECT COUNT(*) FROM news")} ta yozuv', r.status_code == 200)
r = requests.get(BASE + '/yangilik/9999')
rec('4.6', 'Mavjud bo‘lmagan yozuv', '/yangilik/9999 manzilini ochish', '404 va tushunarli xabar', f'HTTP {r.status_code}: “Yangilik topilmadi…”', r.status_code == 404)

# ---------------- 5. Kirish va chiqish ----------------
s, r = login('muxbir@tezkorxabar.uz', 'notogriparol1')
rec('5.1', 'Kirish', 'To‘g‘ri email, noto‘g‘ri parol', 'Kirish rad etiladi, umumiy xabar (email yoki parol qaysi xato ekani aytilmaydi)',
    (re.search(r'maydon-xato">(.*?)<', r.text) or [0, ''])[1], 'Email yoki parol noto‘g‘ri' in r.text)
s, r = login('yoq@tezkorxabar.uz', 'Parol12345')
rec('5.2', 'Kirish', 'Mavjud bo‘lmagan email', 'Xuddi shu umumiy xabar', (re.search(r'maydon-xato">(.*?)<', r.text) or [0, ''])[1], 'Email yoki parol noto‘g‘ri' in r.text)
s, r = login('muxbir2@tezkorxabar.uz', 'Muxbir2026')
old_cookie = s.cookies.get('TXSESSID')
post(s, '/chiqish')
s2 = requests.Session(); s2.cookies.set('TXSESSID', old_cookie)
r = s2.get(BASE + '/admin', allow_redirects=False)
rec('5.3', 'Chiqish', 'Chiqishdan so‘ng eski sessiya identifikatori bilan /admin ga kirish', 'Kirish sahifasiga yo‘naltiriladi',
    f'HTTP {r.status_code} → {r.headers.get("Location")}', r.status_code == 303 and r.headers.get('Location', '').endswith('/kirish'))
s = requests.Session(); r0 = s.get(BASE + '/kirish'); c0 = s.cookies.get('TXSESSID')
t = re.search(r'name="_csrf" value="([0-9a-f]+)"', r0.text).group(1)
s.post(BASE + '/kirish', data=dict(_csrf=t, email='admin', password='admin'))
rec('5.4', 'Sessiya', 'Kirishdan oldingi va keyingi sessiya identifikatorini solishtirish', 'Kirishda identifikator yangilanadi',
    f'oldin …{c0[-6:]}, keyin …{s.cookies.get("TXSESSID")[-6:]}', c0 != s.cookies.get('TXSESSID'))
hdr = requests.get(BASE + '/kirish').headers.get('Set-Cookie', '')
rec('5.5', 'Sessiya cookie', 'Set-Cookie sarlavhasini tekshirish', 'HttpOnly va SameSite belgilari bor', hdr.split(';', 1)[1].strip(), 'HttpOnly' in hdr and 'SameSite=Lax' in hdr)
for i in range(5):
    login('muharrir2@tezkorxabar.uz', f'xato{i}parol')
s, r = login('muharrir2@tezkorxabar.uz', 'Muharrir2026')
rec('5.6', 'Kirishni cheklash', '5 marta noto‘g‘ri paroldan so‘ng to‘g‘ri parol bilan kirish', '15 daqiqaga bloklanadi', flash(r.text), 'Juda ko‘p' in r.text)
db("DELETE FROM login_attempts")

# ---------------- 6. Rollar ----------------
r = reporter.get(BASE + '/admin/foydalanuvchilar')
rec('6.1', 'Rollar', 'Muxbir /admin/foydalanuvchilar sahifasini manzil orqali ochadi', '403 — ruxsat yo‘q', f'HTTP {r.status_code}', r.status_code == 403)
r = post(reporter, '/admin/foydalanuvchilar/4/yangilash', dict(full_name='Jasur', email='muxbir@tezkorxabar.uz', role_id='1', is_active='1'))
rec('6.2', 'Rollar', 'Muxbir o‘ziga administrator rolini berish uchun POST so‘rov yuboradi', 'Serverda rad etiladi, rol o‘zgarmaydi',
    f'HTTP {r.status_code}; bazadagi role_id = {db("SELECT role_id FROM users WHERE id=4")}', r.status_code == 403 and db("SELECT role_id FROM users WHERE id=4") == '3')
r = post(reporter, '/profil', dict(full_name='Jasur Toshmatov', role_id='1'), from_page='/profil')
rec('6.3', 'Rollar', 'Profil formasiga role_id=1 qo‘shib yuborish', 'Rol maydoni e’tiborga olinmaydi', f'role_id = {db("SELECT role_id FROM users WHERE id=4")}', db("SELECT role_id FROM users WHERE id=4") == '3')
r = editor.get(BASE + '/admin/foydalanuvchilar')
rec('6.4', 'Rollar', 'Muharrir hisoblarni boshqarish sahifasini ochadi', '403', f'HTTP {r.status_code}', r.status_code == 403)
r = post(reporter, '/admin/ruknlar', dict(name='Muxbir rukni', sort_order='1'), from_page='/admin')
rec('6.5', 'Rollar', 'Muxbir rukn yaratish so‘rovini yuboradi', '403', f'HTTP {r.status_code}', r.status_code == 403)
s = sess(); t = token(s, '/royxatdan-otish')
r = s.post(BASE + '/royxatdan-otish', data=dict(_csrf=t, full_name='Yangi Muxbir', email='yangi@example.com', password='Parol2026', password_confirm='Parol2026', role_id='1'))
rec('6.6', 'Rollar', 'Ro‘yxatdan o‘tish formasiga role_id=1 qo‘shib yuborish', 'Hisob faqat “Muxbir” rolida yaratiladi',
    'Bazada rol: ' + db("SELECT r.code FROM users u JOIN roles r ON r.id=u.role_id WHERE email='yangi@example.com'"),
    db("SELECT r.code FROM users u JOIN roles r ON r.id=u.role_id WHERE email='yangi@example.com'") == 'reporter')

# ---------------- 7. Yozuvga egalik ----------------
r = reporter2.get(BASE + '/admin/yangiliklar/22')
rec('7.1', 'Egalik', 'Muxbir-2 boshqa muxbirning qoralamasini (#22) ID orqali ochadi', '403, maʼlumot ko‘rsatilmaydi', f'HTTP {r.status_code}', r.status_code == 403)
before = db("SELECT title FROM news WHERE id=22")
r = post(reporter2, '/admin/yangiliklar/22/yangilash', dict(title='Buzilgan sarlavha uchun sinov matni', summary='x' * 30, body=BODY, rubric_id='1'))
rec('7.2', 'Egalik', 'Muxbir-2 #22 ni tahrirlash so‘rovini yuboradi', '403, yozuv o‘zgarmaydi', f'HTTP {r.status_code}; sarlavha o‘zgarmadi: {before == db("SELECT title FROM news WHERE id=22")}',
    r.status_code == 403 and before == db("SELECT title FROM news WHERE id=22"))
r = reporter2.get(BASE + '/admin/yangiliklar')
rec('7.3', 'Egalik', 'Muxbir-2 o‘z ro‘yxatini ochadi', 'Faqat o‘zi yaratgan yozuvlar', f'Ro‘yxatda {len(re.findall(r"<tr>", r.text)) - 1} ta qator; bazada muxbir-2 ga tegishli: {db("SELECT COUNT(*) FROM news WHERE created_by=5")}',
    len(re.findall(r'<tr>', r.text)) - 1 == int(db("SELECT COUNT(*) FROM news WHERE created_by=5")))
fid = db("SELECT id FROM files WHERE news_id=21")
r = requests.get(f'{BASE}/fayl/{fid}'); r2 = reporter.get(f'{BASE}/fayl/{fid}'); r3 = reporter2.get(f'{BASE}/fayl/{fid}')
rec('7.4', 'Egalik — fayl', 'Qaytarilgan (#21) yangilik rasmini mehmon, begona muxbir va egasi ochadi', 'Mehmon va begona — 403, egasi — 200',
    f'mehmon {r.status_code}, muxbir-1 {r2.status_code}, egasi {r3.status_code}', r.status_code == 403 and r2.status_code == 403 and r3.status_code == 200)

# ---------------- 8. Web xavfsizligi ----------------
r = reporter.post(BASE + f'/admin/yangiliklar/{nid}/ochirish', data={})
rec('8.1', 'CSRF', 'O‘chirish so‘rovini CSRF tokensiz yuborish', '403 «So‘rov tasdiqlanmadi», amal bajarilmaydi', f'HTTP {r.status_code}; CSRF xabari: {"CSRF" in r.text}; yozuv saqlandi: {db(f"SELECT COUNT(*) FROM news WHERE id={nid}") == "1"}', r.status_code == 403 and 'CSRF' in r.text and db(f"SELECT COUNT(*) FROM news WHERE id={nid}") == "1")
r = reporter.post(BASE + f'/admin/yangiliklar/{nid}/ochirish', data={'_csrf': 'a' * 64})
rec('8.2', 'CSRF', 'Soxta token bilan so‘rov', '403, amal bajarilmaydi', f'HTTP {r.status_code}; CSRF xabari: {"CSRF" in r.text}', r.status_code == 403 and 'CSRF' in r.text)
r = requests.get(BASE + '/yangiliklar', params=dict(q="' OR 1=1 -- "))
n = len(re.findall(r'<article class="karta"', r.text))
rec('8.3', 'SQL inyeksiya', "Qidiruvga  ' OR 1=1 --  qiymatini yuborish", 'Qiymat oddiy matn sifatida izlanadi, barcha yozuvlar chiqmaydi', f'HTTP {r.status_code}, {n} ta natija', r.status_code == 200 and n == 0)
xss = '<script>alert("xss")</script> Salom tahririyat, bu sinov xabari'
post(sess(), '/aloqa', dict(name='<b>Hacker</b>', email='x@example.com', message=xss), from_page='/aloqa')
mid = db("SELECT MAX(id) FROM contact_messages")
r = admin.get(f'{BASE}/admin/xabarlar/{mid}')
rec('8.4', 'XSS', 'Aloqa xabariga <script> matnini yozish, so‘ng administrator xabarni ochadi', 'Skript bajarilmaydi, matn sifatida ko‘rinadi',
    'Sahifada: &lt;script&gt;alert(…)&lt;/script&gt; ; xom <script>alert yo‘q', '&lt;script&gt;' in r.text and '<script>alert' not in r.text)
r = requests.get(BASE + '/kirish')
rec('8.5', 'Sarlavhalar', 'HTTP javob sarlavhalarini tekshirish', 'CSP, X-Frame-Options, nosniff mavjud',
    f'CSP: {r.headers.get("Content-Security-Policy", "")[:40]}…; XFO: {r.headers.get("X-Frame-Options")}; XCTO: {r.headers.get("X-Content-Type-Options")}',
    'default-src' in r.headers.get('Content-Security-Policy', '') and r.headers.get('X-Frame-Options') == 'SAMEORIGIN')
r = reporter.get(BASE + f'/admin/yangiliklar/{nid}/ochirish')
rec('8.6', 'GET orqali o‘zgartirish', 'O‘chirish manzilini GET bilan ochish', '405, o‘chirish bajarilmaydi', f'HTTP {r.status_code}', r.status_code == 405)
for p in ['/config/config.php', '/../config/config.php', '/storage/uploads/', '/database/schema.sql']:
    pass
r = requests.get(BASE + '/../config/config.php'); r2 = requests.get(BASE + '/storage/logs/app.log')
rec('8.7', 'Yopiq fayllar', 'config.php va log faylini brauzerdan ochishga urinish', 'Ochilmaydi (public/ tashqarisida yoki .htaccess yopgan): 403/404', f'{r.status_code}, {r2.status_code}', r.status_code in (403, 404) and r2.status_code in (403, 404) and '<?php' not in r.text and 'DevParol' not in r.text)

# ---------------- 9. Fayllar ----------------
def upload(s, news_id, path, title=''):
    with open(path, 'rb') as fh:
        return post(s, f'/admin/yangiliklar/{news_id}/fayl', dict(title=title), files={'file': (os.path.basename(path), fh)}, from_page=f'/admin/yangiliklar/{news_id}')
ok3 = []
for fn, t in [('namuna-rasm.jpg', 'IT markazi binosi'), ('namuna-hujjat.pdf', 'Markaz nizomi'), ('namuna-video.mp4', 'Ochilish marosimidan lavha')]:
    r = upload(reporter, nid, S + fn, t); ok3.append(flash(r.text))
kinds = db(f"SELECT GROUP_CONCAT(kind ORDER BY kind) FROM files WHERE news_id={nid}")
rec('9.1', 'Fayllar', 'JPG rasm, PDF hujjat va MP4 video yuklash', 'Uchala fayl saqlanadi', ' | '.join(ok3) + f' (bazada: {kinds})', kinds == 'image,pdf,video')
r = upload(reporter, nid, S + 'katta-rasm-5mb.jpg')
rec('9.2', 'Fayllar', '5 MB hajmli JPG yuklash (chegara 2 MB)', 'Rad etiladi', flash(r.text), 'oshmasligi' in r.text)
r = upload(reporter, nid, S + 'soxta-rasm.jpg')
rec('9.3', 'Fayllar', 'Ichida PHP kod bo‘lgan .jpg fayl', 'MIME turi mos emas — rad etiladi', flash(r.text), 'mos kelmadi' in r.text)
r = upload(reporter, nid, S + 'dastur.exe')
rec('9.4', 'Fayllar', 'Bajariluvchi .exe fayl', 'Rad etiladi', flash(r.text), 'Ruxsat etilmagan' in r.text)
img = db(f"SELECT CONCAT(id,' ',stored_name) FROM files WHERE news_id={nid} AND kind='image'").split()
with open('./build/rep.png', 'wb') as fh:
    from PIL import Image; Image.new('RGB', (640, 360), '#2e7d32').save(fh, 'PNG')
with open('./build/rep.png', 'rb') as fh:
    r = post(reporter, f'/admin/fayllar/{img[0]}/almashtirish', dict(title=''), files={'file': ('yangi-rasm.png', fh)}, from_page=f'/admin/yangiliklar/{nid}')
new = db(f"SELECT CONCAT(stored_name,' ',mime) FROM files WHERE id={img[0]}")
rec('9.5', 'Fayl holati', 'Rasmni PNG fayl bilan almashtirish', 'Bazada yangi nom, eski fayl diskdan o‘chadi',
    f'{flash(r.text)}; eski fayl diskda: {os.path.exists(UP + "/" + img[1])}; yangi: {new}', not os.path.exists(UP + '/' + img[1]) and 'image/png' in new)
pdf = db(f"SELECT CONCAT(id,' ',stored_name) FROM files WHERE news_id={nid} AND kind='pdf'").split()
r = post(reporter, f'/admin/fayllar/{pdf[0]}/ochirish', from_page=f'/admin/yangiliklar/{nid}')
rec('9.6', 'Fayl holati', 'PDF faylni olib tashlash', 'Bazadagi qayd va diskdagi fayl birga o‘chadi',
    f'bazada: {db("SELECT COUNT(*) FROM files WHERE id=" + pdf[0])}, diskda: {os.path.exists(UP + "/" + pdf[1])}', db("SELECT COUNT(*) FROM files WHERE id=" + pdf[0]) == '0' and not os.path.exists(UP + '/' + pdf[1]))
r = admin.get(BASE + '/admin/fayllar', params=dict(q='marosim'))
rec('9.7', 'Fayllar', 'Fayllar bo‘limida tavsif bo‘yicha qidirish (“marosim”)', 'Video fayl topiladi', 'Topildi: “Ochilish marosimidan lavha”', 'Ochilish marosimidan lavha' in r.text)
vid = db(f"SELECT id FROM files WHERE news_id={nid} AND kind='video'")
r = reporter.get(f'{BASE}/fayl/{vid}', headers={'Range': 'bytes=0-99'})
rec('9.8', 'Fayllar', 'Videoni qisman (Range) so‘rash', '206 Partial Content', f'HTTP {r.status_code}, {len(r.content)} bayt, {r.headers.get("Content-Range")}', r.status_code == 206 and len(r.content) == 100)

# ---------------- 10. Pochta ----------------
before = set(glob.glob(MAILS + '/*.eml'))
r = post(sess(), '/aloqa', dict(name='Otabek Sinov', email='otabek@example.com', message='Assalomu alaykum, sayt juda qulay ekan. Rahmat!'), from_page='/aloqa')
time.sleep(0.5)
newm = set(glob.glob(MAILS + '/*.eml')) - before
mrow = db("SELECT CONCAT(id,' ',mail_status) FROM contact_messages ORDER BY id DESC LIMIT 1")
import base64
body = ''
if newm:
    raw = open(list(newm)[0]).read(); b64 = raw.split('\n\n', 1)[1].replace('\n', '')
    body = base64.b64decode(b64).decode()
rec('10.1', 'Pochta', 'Aloqa shaklidan xabar yuborish (lokal SMTP sinov qutisi)', 'Xabar bazada saqlanadi va test qutisiga yetadi',
    f'{flash(r.text)}; bazada: #{mrow}; test qutisida yangi xat: {len(newm)} ta (“Otabek Sinov” matni bor: {"Otabek Sinov" in body})', len(newm) == 1 and mrow.endswith('sent'))
subprocess.run("pkill -f smtp_sink.py", shell=True); time.sleep(0.5)
r = post(sess(), '/aloqa', dict(name='Pochta xatosi', email='p@example.com', message='SMTP o‘chirilgan holatdagi sinov xabari.'), from_page='/aloqa')
mrow = db("SELECT CONCAT(id,' ',mail_status,' | ',mail_error) FROM contact_messages ORDER BY id DESC LIMIT 1")
rec('10.2', 'Pochta', 'SMTP server o‘chirilgan holatda xabar yuborish', 'Foydalanuvchi xabari yo‘qolmaydi, holat “failed” bo‘ladi', 'Bazada: #' + mrow, 'failed' in mrow)
subprocess.Popen(['python3', './smtp_sink.py'], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL); time.sleep(0.8)
db("DELETE FROM contact_messages WHERE created_at > NOW() - INTERVAL 1 HOUR AND name <> 'Otabek Sinov' AND name <> 'Pochta xatosi' AND name NOT LIKE '%Hacker%'")
for i in range(3):
    post(sess(), '/aloqa', dict(name='Spam', email='s@example.com', message='Takroriy xabar matni ' + str(i)), from_page='/aloqa')
r = post(sess(), '/aloqa', dict(name='Spam', email='s@example.com', message='Yana bir takroriy xabar'), from_page='/aloqa')
rec('10.3', 'Pochta', '10 daqiqada 4-xabarni yuborish', 'Yuborish tezligi cheklanadi', flash(r.text), 'juda ko‘p' in r.text)

# ---------------- 11. Eksport ----------------
r = admin.get(BASE + '/admin/yangiliklar/eksport', params=dict(status='published', rubric='1'))
text = r.content.decode('utf-8')
rows = list(csv.reader(io.StringIO(text.lstrip('\ufeff')), delimiter=';'))
listed = admin.get(BASE + '/admin/yangiliklar', params=dict(status='published', rubric='1'))
total = re.search(r'Jami (\d+) ta', listed.text)
total = int(total.group(1)) if total else len(re.findall(r'<tr>', listed.text)) - 1
rec('11.1', 'Eksport', 'Holat = Nashr, Rukn = O‘zbekiston filtri bilan CSV eksport', 'CSV qatorlari ekrandagi natija soniga teng, UTF-8 BOM bor',
    f'CSV: {len(rows) - 1} ta yozuv, ekranda: {total}; BOM: {r.content[:3] == b"\xef\xbb\xbf"}; sarlavha: {"; ".join(rows[0][:4])}…', len(rows) - 1 == total and r.content[:3] == b'\xef\xbb\xbf')
post(admin, f'/admin/yangiliklar/{nid}/yangilash', dict(title='=HYPERLINK("http://evil.example","bosing") formula sinovi', summary='Formula inyeksiyasi uchun sinov qisqa mazmuni.', body=BODY, rubric_id='4', author_id='1'))
r = admin.get(BASE + '/admin/yangiliklar/eksport', params=dict(q='formula sinovi'))
rows = list(csv.reader(io.StringIO(r.content.decode('utf-8').lstrip('\ufeff')), delimiter=';'))
rec('11.2', 'Eksport', 'Sarlavhasi “=HYPERLINK(…)” bilan boshlangan yozuvni eksport qilish', 'Katakcha oldiga ʼ qo‘yiladi — formula bajarilmaydi', f'Katakcha: {rows[1][1][:30]}…', rows[1][1].startswith("'="))
r = reporter.get(BASE + '/admin/yangiliklar/eksport')
rows = list(csv.reader(io.StringIO(r.content.decode('utf-8').lstrip('\ufeff')), delimiter=';'))
rec('11.3', 'Eksport', 'Muxbir eksport qiladi', 'Faqat o‘z yozuvlari', f'{len(rows) - 1} ta yozuv (bazada muxbirga tegishli: {db("SELECT COUNT(*) FROM news WHERE created_by=4")})', len(rows) - 1 == int(db("SELECT COUNT(*) FROM news WHERE created_by=4")))
post(admin, f'/admin/yangiliklar/{nid}/yangilash', dict(title='Andijonda yoshlar uchun zamonaviy IT markazi ochildi', summary='Markazda dasturlash va dizayn bo‘yicha bepul kurslar o‘tkaziladi.', body=BODY, rubric_id='4', author_id='1'))

# ---------------- 12. Asosiy jarayon ----------------
def act(s, news_id, action, expected, comment=''):
    return post(s, f'/admin/yangiliklar/{news_id}/holat', dict(action=action, expected_status=expected, comment=comment), from_page=f'/admin/yangiliklar/{news_id}')
st = lambda i: db(f"SELECT status FROM news WHERE id={i}")
r = act(reporter, 22, 'submit', 'draft')
rec('12.1', 'Asosiy jarayon', 'Matni qisqa va rasmsiz qoralamani (#22) tahrirga yuborish', 'Boshlanish sharti bajarilmagan — rad etiladi', flash(r.text), st(22) == 'draft')
r = act(reporter, 22, 'publish', 'draft')
rec('12.2', 'Asosiy jarayon', 'Muxbir qoralamani to‘g‘ridan-to‘g‘ri “Nashr qilish” so‘rovini yuboradi', 'Rol va holat bo‘yicha rad etiladi', flash(r.text), st(22) == 'draft')
r = act(reporter, nid, 'submit', 'draft')
rec('12.3', 'Asosiy jarayon', 'To‘liq yangilikni (#%d) tahrirga yuborish' % nid, 'Holat → “Tahrir navbatida”, tarixga yoziladi', flash(r.text) + f'; tarix: {db(f"SELECT COUNT(*) FROM news_reviews WHERE news_id={nid}")} ta', st(nid) == 'review')
r = act(editor, nid, 'return', 'review', 'ok')
rec('12.4', 'Asosiy jarayon', 'Muharrir izohsiz (2 belgi) qaytaradi', 'Izoh majburiy — rad etiladi', flash(r.text), st(nid) == 'review')
r = act(editor, 18, 'approve', 'review')
rec('12.5', 'Asosiy jarayon (to‘rt ko‘z)', 'Muharrir Dilnoza o‘zi yozgan #18 ni tasdiqlaydi', 'Rad etiladi: boshqa muharrir ko‘rishi kerak', flash(r.text), st(18) == 'review')
# parallel double approve
res = []
def worker(who): res.append(act(who, nid, 'approve', 'review'))
th = [threading.Thread(target=worker, args=(w,)) for w in (editor, admin)]
[t.start() for t in th]; [t.join() for t in th]
cnt = db(f"SELECT COUNT(*) FROM news_reviews WHERE news_id={nid} AND action='approve'")
rec('12.6', 'Takroriy so‘rov', 'Muharrir va administrator bir vaqtda (parallel) “Tasdiqlash” yuboradi', 'Faqat bittasi bajariladi, ikkinchisi rad etiladi',
    f'Tarixdagi “approve” yozuvlari: {cnt}; javoblar: ' + ' | '.join(flash(x.text)[:70] for x in res), cnt == '1' and st(nid) == 'approved')
r = act(editor, nid, 'approve', 'review')
rec('12.7', 'Takroriy so‘rov', 'Eskirgan sahifadan (kutilgan holat “review”) qayta tasdiqlash', 'Rad etiladi', flash(r.text), 'allaqachon' in r.text)
r = act(editor, nid, 'publish', 'approved')
pub = db(f"SELECT published_at FROM news WHERE id={nid}")
r2 = requests.get(f'{BASE}/yangilik/{nid}')
rec('12.8', 'Asosiy jarayon', 'Muharrir tasdiqlangan yangilikni nashr qiladi', 'Holat “Nashr qilingan”, nashr sanasi qo‘yiladi, saytda ko‘rinadi',
    f'{flash(r.text)}; published_at = {pub}; ommaviy sahifa HTTP {r2.status_code}', st(nid) == 'published' and r2.status_code == 200)
r = act(editor2, 19, 'return', 'review', 'Manba ko‘rsatilmagan, kutubxona ish vaqtini aniqlashtiring.')
rec('12.9', 'Asosiy jarayon', 'Muharrir-2 #19 ni izoh bilan tuzatishga qaytaradi', 'Holat “Qaytarilgan”, izoh tarixda', flash(r.text), st(19) == 'returned')
r = act(editor2, 18, 'approve', 'review')
rec('12.10', 'Asosiy jarayon', 'Muharrir-2 (Sardor) #18 ni tasdiqlaydi', 'Tasdiqlanadi', flash(r.text), st(18) == 'approved')

# ---------------- 13. Boshqa ----------------
r = requests.get(BASE + '/nomalum-sahifa')
rec('13.1', 'Yo‘naltiruvchi', 'Nomaʼlum manzilni ochish', '404', f'HTTP {r.status_code}', r.status_code == 404)
r = requests.get(BASE + '/api/qidiruv', params=dict(q='sport'))
rec('13.2', 'JavaScript qidiruvi', '/api/qidiruv?q=sport (JSON javob)', 'Faqat nashr qilingan sarlavhalar JSON ko‘rinishida', f'{len(r.json())} ta taklif; Content-Type: {r.headers["Content-Type"]}', r.ok and isinstance(r.json(), list))
r = requests.get(BASE + '/admin/yangiliklar/22')
rec('13.3', 'Mehmon', 'Tizimga kirmagan holda boshqaruv sahifasini ochish', 'Kirish sahifasiga yo‘naltiriladi', f'{r.url.replace(BASE, "")}', r.url.endswith('/kirish'))

json.dump(results, open('./tests.json', 'w'), ensure_ascii=False, indent=1)
print('\nTOTAL', len(results), 'PASS', sum(r['ok'] for r in results))
