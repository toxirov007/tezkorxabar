# Sinov skriptlari

Hisobotning 9-bo‘limidagi sinov bayonnomasi shu skriptlar natijasi.

| Fayl | Vazifasi |
|---|---|
| `run_tests.py` | 1–13-bandlar: 69 ta funksional va xavfsizlik sinovi (Python 3 + `requests`) |
| `ui_tests.js` | 14-band: 3 ekran kengligi, klaviatura, JavaScript imkoniyatlari (Node.js + Playwright) |
| `smtp_sink.py` | Sinov uchun oddiy SMTP qabul qiluvchi (127.0.0.1:1025), xatlarni `mails/` ga yozadi |
| `tests.json`, `tests_apache.json`, `tests_ui.json` | Kuzatilgan natijalar (PHP ichki serveri / Apache / interfeys) |

Ishga tushirish (bazani avval `schema.sql` + `seed.sql` bilan yangilang — sinovlar ma’lumotlarni o‘zgartiradi):

```bash
php -S 0.0.0.0:8000 -t public public/index.php     # alohida oynada
python3 docs/sinov/run_tests.py
node docs/sinov/ui_tests.js
```
`run_tests.py` bazani tekshirish uchun `mariadb -uroot` buyrug‘idan foydalanadi (lokal sinov muhiti).
