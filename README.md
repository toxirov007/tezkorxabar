# TezkorXabar — onlayn matbuot va yangiliklar portali

«Web dasturlashga kirish» fanidan mustaqil ish (1-mavzu: *Onlayn matbuot va yangiliklar portali*).
Toza PHP (MVC, freymvorksiz) + MySQL/MariaDB (PDO) + HTML/CSS/JavaScript.

| Bo‘lim | Tarkibi |
|---|---|
| Yangiliklar | ro‘yxat (qidiruv, rukn va muallif filtrlari, saralash, sahifalash; boshqaruvda — holat va sana filtrlari, CSV eksport), batafsil sahifa, o‘xshash yangiliklar |
| Ruknlar | O‘zbekiston, Jahon, Iqtisodiyot, Jamiyat, Sport, Texnologiya |
| Mualliflar | muxbirlar profili va ularning maqolalari |
| Tahrir navbati | muxbir → muharrir → nashr jarayoni (asosiy jarayon, tranzaksiyada) |

Rollar: **Administrator**, **Muharrir** (operator), **Muxbir** (oddiy foydalanuvchi).

---

## 1. Talablar

| Dastur | Versiya | Izoh |
|---|---|---|
| PHP | 8.1 yoki yangi (8.3 da sinalgan) | kengaytmalar: `pdo_mysql`, `mbstring`, `fileinfo`, `openssl` |
| MySQL / MariaDB | MySQL 8 yoki MariaDB 10.4+ (MariaDB 10.11 da sinalgan) | utf8mb4 |
| Veb-server | Apache 2.4 (`mod_rewrite`) yoki PHP ichki serveri | XAMPP 8.2+ mos keladi |
| Brauzer | Chrome, Firefox, Edge — oxirgi versiyalar | JavaScript yoqilgan |

Tashqi kutubxonalar, Composer paketlari, CDN ishlatilmagan. SMTP mijozi ham loyihaning o‘zida yozilgan (`app/Core/Mailer.php`).

## 2. O‘rnatish (XAMPP, Windows)

1. Arxivni `C:\xampp\htdocs\tezkorxabar\` papkasiga oching.
2. XAMPP Control Panel’da **Apache** va **MySQL** ni ishga tushiring.
3. Bazani yarating (buyruq satrida, loyiha papkasida):
   ```bat
   C:\xampp\mysql\bin\mysql.exe -u root -p < database\schema.sql
   C:\xampp\mysql\bin\mysql.exe -u root -p --default-character-set=utf8mb4 < database\seed.sql
   ```
   (yoki phpMyAdmin → *Import* → avval `schema.sql`, keyin `seed.sql`).
4. Ilova uchun cheklangan foydalanuvchi: `database\create_user.sql` dagi parolni o‘zgartiring va bajaring:
   ```bat
   C:\xampp\mysql\bin\mysql.exe -u root -p < database\create_user.sql
   ```
5. `config\config.example.php` ni `config\config.php` nomi bilan nusxalang va `db.pass` ga 4-qadamdagi parolni yozing.
6. Brauzerda oching: **http://localhost/tezkorxabar/**

### Domen bilan ochish (yangilik-bormi.uz)

Shu kompyuterda sayt **http://yangilik-bormi.uz** manzilida ochiladi:

1. `C:\Windows\System32\drivers\etc\hosts` fayliga: `127.0.0.1  yangilik-bormi.uz` va `127.0.0.1  www.yangilik-bormi.uz`.
2. `D:\xampp\apache\conf\extra\httpd-vhosts.conf` ga VirtualHost: `ServerName yangilik-bormi.uz`,
   `DocumentRoot "D:/xampp/htdocs/tezkorxabar/public"`, `AllowOverride All`.
3. XAMPP Control Panel'da Apache'ni qayta ishga tushiring.

GitHub: https://github.com/toxirov007/tezkorxabar

`base_path` avtomatik aniqlanadi; ildizdagi `.htaccess` so‘rovlarni `public/` ga yo‘naltiradi va
`app/`, `config/`, `storage/`, `database/`, `tools/` papkalarini yopadi (403).

## 3. O‘rnatish (PHP ichki serveri, Linux/macOS/Windows)

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p --default-character-set=utf8mb4 < database/seed.sql
mysql -u root -p < database/create_user.sql        # parolni avval o‘zgartiring
cp config/config.example.php config/config.php     # db.pass ni yozing
php -d upload_max_filesize=21M -d post_max_size=24M -S 0.0.0.0:8000 -t public public/index.php
```
Brauzerda: **http://localhost:8000/**

## 4. Boshqa qurilmadan ochish (lokal tarmoq)

1. Kompyuterning IP manzilini aniqlang: Windows — `ipconfig`, Linux/macOS — `ip a` / `ifconfig` (masalan `192.168.1.25`).
2. Server barcha interfeyslarda tinglashi kerak: XAMPP Apache sukut bo‘yicha shunday; ichki server — `-S 0.0.0.0:8000`.
3. Windows Defender Firewall’da Apache (80-port) yoki PHP (8000-port) uchun ruxsat bering.
4. Telefon/boshqa kompyuter **shu Wi-Fi tarmog‘ida** bo‘lsin va oching:
   `http://192.168.1.25/tezkorxabar/` (XAMPP) yoki `http://192.168.1.25:8000/` (ichki server).

Sessiya cookie’si HTTPS bo‘lganda avtomatik `Secure` bo‘ladi; HTTP da (lokal tarmoq) ham kirish ishlaydi.

## 5. Sinov hisoblari (seed.sql)

| Rol | Elektron pochta | Parol |
|---|---|---|
| Administrator | admin | `admin` |
| Muharrir | muharrir@tezkorxabar.uz | `Muharrir2026` |
| Muharrir (2) | muharrir2@tezkorxabar.uz | `Muharrir2026` |
| Muxbir | muxbir@tezkorxabar.uz | `Muxbir2026` |
| Muxbir (2) | muxbir2@tezkorxabar.uz | `Muxbir2026` |

Parollar bazada faqat `password_hash()` (bcrypt) ko‘rinishida saqlanadi. Himoyadan keyin parollarni almashtiring.

## 6. Pochta (aloqa formasi)

Aloqa xabari avval bazaga (`contact_messages`) yoziladi, so‘ng SMTP orqali yuboriladi; natija (`sent`/`failed`) va xato matni
saqlanadi — SMTP ishlamasa ham xabar yo‘qolmaydi va administrator uni panelda ko‘radi.

* **Lokal sinov — Mailpit** (bepul, bitta fayl): https://mailpit.axllent.org → ishga tushiring →
  SMTP `127.0.0.1:1025`, veb-qutisi `http://localhost:8025`. `config.php` da: `host 127.0.0.1`, `port 1025`, `encryption none`.
* **Haqiqiy pochta — Gmail**: `smtp.gmail.com`, `587`, `tls`, `username` — pochta manzili,
  `password` — Google hisobidagi 16 belgili «ilova paroli» (oddiy parol emas).

## 7. Zaxira nusxa va tiklash

Zaxiraga baza (`mysqldump`) va yuklangan fayllar (`storage/uploads`) birga olinadi, `backups/<sana_vaqt>/` ga yoziladi.

| | Windows (XAMPP) | Linux/macOS |
|---|---|---|
| Zaxira | `tools\backup.bat` | `bash tools/backup.sh` |
| Tiklash | `tools\restore.bat backups\20261217_120000` | `bash tools/restore.sh backups/20261217_120000` |

Tiklash tekshirilgan: yangilik va uning fayli o‘chirildi → `restore` → 23 yangilik, 61 tarix yozuvi, 22 fayl qayta tiklandi, sahifa va fayl ochildi.
Ma’lumotlarni boshlang‘ich holatga qaytarish: `schema.sql` + `seed.sql` ni qayta import qiling.

## 8. Loyiha tuzilmasi

```
public/            yagona ochiq papka: index.php (front controller), assets/, robots.txt, .htaccess
app/Core/          yadro: Router, Request, Database (PDO), Session, Csrf, Auth, Validator, Paginator,
                   Uploader, Mailer (SMTP), Csv, View, ErrorHandler, helpers.php, bootstrap.php
app/Controllers/   ommaviy sahifalar va Admin/ (boshqaruv paneli) kontrollerlari
app/Models/        News, Rubric, Author, User, File, Review, Workflow, ContactMessage, LoginAttempt, NewsPolicy
app/Views/         shablonlar: layouts/, partials/, sahifalar, admin/
app/routes.php     barcha marshrutlar ro‘yxati
config/            config.example.php (config.php arxivga kiritilmaydi)
database/          schema.sql, seed.sql, create_user.sql
storage/uploads/   yuklangan fayllar (public/ tashqarisida, faqat /fayl/{id} orqali beriladi)
storage/logs/      xatolar jurnali (app.log)
tools/             zaxira va tiklash skriptlari
samples/           fayl yuklashni sinash uchun namuna fayllar
docs/              hisobot, diagrammalar, skrinshotlar
```

## 9. Sinov uchun namuna fayllar (`samples/`)

| Fayl | Kutilgan natija |
|---|---|
| `namuna-rasm.jpg`, `namuna-hujjat.pdf`, `namuna-video.mp4` | qabul qilinadi |
| `katta-rasm-5mb.jpg` | rad etiladi — rasm 2 MB dan katta |
| `soxta-rasm.jpg` | rad etiladi — kengaytmasi .jpg, lekin ichida PHP kod (MIME `text/x-php`) |
| istalgan `.exe` fayl | rad etiladi — ruxsat etilmagan tur (arxivga .exe qo‘shilmagan) |

## 10. Xavfsizlik — qisqacha

PDO tayyorlangan so‘rovlar (`EMULATE_PREPARES=false`); barcha chiqish `htmlspecialchars` (`e()`); har bir POST da CSRF token;
`password_hash`/`password_verify`; kirishda `session_regenerate_id`; cookie `HttpOnly`, `SameSite=Lax`, HTTPS da `Secure`;
30 daqiqa harakatsizlikdan keyin sessiya tugaydi; kirish cheklovi (15 daqiqada email bo‘yicha 5, IP bo‘yicha 10 xato);
aloqa formasi cheklovi (10 daqiqada IP dan 3 xabar); rol va egalik har bir amalda serverda tekshiriladi;
fayl turi `finfo` (MIME) bilan tekshiriladi, nomi tasodifiy, `public/` dan tashqarida saqlanadi;
CSV eksportda formula inyeksiyasidan himoya; CSP, `X-Frame-Options`, `X-Content-Type-Options` sarlavhalari.
