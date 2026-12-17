-- =====================================================================
-- Ilova uchun alohida, cheklangan huquqli MySQL foydalanuvchisi.
-- root bilan ishlatilmaydi: ilova faqat SELECT/INSERT/UPDATE/DELETE qila oladi
-- (jadval yaratish yoki o'chirish huquqi yo'q).
-- Ishga tushirishdan oldin parolni o'zgartiring va xuddi shu parolni
-- config/config.php dagi db.pass ga yozing.
--   mysql -u root -p < database/create_user.sql
-- =====================================================================
CREATE USER IF NOT EXISTS 'tezkor_app'@'localhost' IDENTIFIED BY 'BU_YERGA_KUCHLI_PAROL';
CREATE USER IF NOT EXISTS 'tezkor_app'@'127.0.0.1' IDENTIFIED BY 'BU_YERGA_KUCHLI_PAROL';
GRANT SELECT, INSERT, UPDATE, DELETE ON tezkorxabar.* TO 'tezkor_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON tezkorxabar.* TO 'tezkor_app'@'127.0.0.1';
FLUSH PRIVILEGES;
