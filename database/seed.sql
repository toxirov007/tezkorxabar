-- =====================================================================
-- TezkorXabar — sinov (namunaviy) maʼlumotlari
-- schema.sql dan keyin ishga tushiriladi:  mysql -u root -p tezkorxabar < database/seed.sql
-- Matnlar o‘quv maqsadida yozilgan namunalar. Shaxsiy maʼlumotlar haqiqiy emas.
--
-- SINOV HISOBLARI (parollar):
--   admin                    / admin          — Administrator
--   muharrir@tezkorxabar.uz  / Muharrir2026   — Muharrir
--   muharrir2@tezkorxabar.uz / Muharrir2026   — Muharrir (ikkinchi)
--   muxbir@tezkorxabar.uz    / Muxbir2026     — Muxbir (oddiy foydalanuvchi)
--   muxbir2@tezkorxabar.uz   / Muxbir2026     — Muxbir (oddiy foydalanuvchi)
-- =====================================================================
USE tezkorxabar;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE news_reviews; TRUNCATE files; TRUNCATE news; TRUNCATE authors; TRUNCATE rubrics;
TRUNCATE contact_messages; TRUNCATE login_attempts; TRUNCATE users;
SET FOREIGN_KEY_CHECKS = 1;

-- Foydalanuvchilar (parollar password_hash() bilan xeshlangan)
INSERT INTO users (id, role_id, full_name, email, password_hash, is_active, created_at) VALUES
  (1, 1, 'Anvar Administratorov', 'admin', '$2y$10$R555PQUJwGKcuUtKVV6xFe09Ebcp1CnYE0reWGu5NcI/jNX34dj5m', 1, '2026-11-01 09:00:00'),
  (2, 2, 'Dilnoza Karimova', 'muharrir@tezkorxabar.uz', '$2y$10$GO4Xuogt2j.Qi5nqrzcz8.bKYKiKMltX.SGSmaK6pqVNNpFNJ6yaO', 1, '2026-11-01 09:00:00'),
  (3, 2, 'Sardor Aliyev', 'muharrir2@tezkorxabar.uz', '$2y$10$GO4Xuogt2j.Qi5nqrzcz8.bKYKiKMltX.SGSmaK6pqVNNpFNJ6yaO', 1, '2026-11-01 09:00:00'),
  (4, 3, 'Jasur Toshmatov', 'muxbir@tezkorxabar.uz', '$2y$10$rlQDQ/ZelXtc8dDj79GvZuJiuzyijownoBbHnwcoecvwGRaKqoUei', 1, '2026-11-01 09:00:00'),
  (5, 3, 'Madina Rahimova', 'muxbir2@tezkorxabar.uz', '$2y$10$rlQDQ/ZelXtc8dDj79GvZuJiuzyijownoBbHnwcoecvwGRaKqoUei', 1, '2026-11-01 09:00:00');

-- Ruknlar
INSERT INTO rubrics (id, name, slug, description, sort_order, is_active) VALUES
  (1, 'O‘zbekiston', 'ozbekiston', 'Mamlakatimiz hayotidagi muhim voqealar, qurilish va ijtimoiy loyihalar.', 1, 1),
  (2, 'Jahon', 'jahon', 'Xalqaro siyosat, fan va dunyo yangiliklari.', 2, 1),
  (3, 'Iqtisodiyot', 'iqtisodiyot', 'Biznes, bozor narxlari, tadbirkorlik va moliya.', 3, 1),
  (4, 'Jamiyat', 'jamiyat', 'Taʼlim, madaniyat, shahar hayoti va ijtimoiy tashabbuslar.', 4, 1),
  (5, 'Sport', 'sport', 'Futbol, shaxmat va boshqa sport turlari bo‘yicha natijalar.', 5, 1),
  (6, 'Texnologiya', 'texnologiya', 'IT, internet, ilovalar va raqamli xizmatlar.', 6, 1);

-- Mualliflar
INSERT INTO authors (id, user_id, full_name, position, bio, is_active) VALUES
  (1, 4, 'Jasur Toshmatov', 'Muxbir', 'Poytaxt va viloyatlardagi ijtimoiy hayot haqida yozadi. Jurnalistika fakulteti bitiruvchisi.', 1),
  (2, 5, 'Madina Rahimova', 'Muxbir', 'Taʼlim, madaniyat va yoshlar mavzusidagi materiallar muallifi.', 1),
  (3, 2, 'Dilnoza Karimova', 'Bosh muharrir', 'Tahririyat ishini boshqaradi, xalqaro yangiliklarni yoritadi.', 1),
  (4, NULL, 'Bekzod Nurmatov', 'Sport sharhlovchisi', 'Futbol va shaxmat musobaqalarini 10 yildan beri yoritib keladi.', 1),
  (5, NULL, 'Nodira Yusupova', 'Iqtisodiy sharhlovchi', 'Bozor narxlari, tadbirkorlik va moliya bo‘yicha tahliliy maqolalar muallifi.', 1),
  (6, NULL, 'Akmal Qodirov', 'Texnologiya muxbiri', 'IT sohasidagi yangiliklar, ilovalar va raqamli xizmatlar haqida yozadi.', 1);

-- Yangiliklar (asosiy predmet jadvali, 23 ta yozuv)
INSERT INTO news (id, rubric_id, author_id, created_by, title, slug, summary, body, status, is_featured, views, published_at, created_at) VALUES
  (1, 1, 1, 4, 'Toshkentda yangi metro bekati foydalanishga topshirildi', 'toshkentda-yangi-metro-bekati-foydalanishga-topshirildi', 'Poytaxtda yo‘lovchilar uchun yana bir zamonaviy metro bekati ochildi.', 'Toshkent shahrida yangi metro bekati yo‘lovchilar uchun eshiklarini ochdi. Bekat zamonaviy uslubda qurilgan bo‘lib, unda eskalator va liftlar o‘rnatilgan.\n\nMutaxassislarning aytishicha, yangi bekat kuniga bir necha ming yo‘lovchiga xizmat ko‘rsatadi. Bu esa shahar ko‘chalaridagi tirbandlikni kamaytirishga yordam beradi.\n\nBekat atrofida avtobus bekatlari va piyodalar yo‘laklari ham yangilandi. Yo‘lovchilar yangi bekatdan mamnun ekanliklarini bildirishdi.', 'published', 0, 317, '2026-12-16 12:01:00', '2026-12-15 21:01:00'),
  (2, 1, 1, 4, 'Viloyatlarda 20 ta yangi maktab qurilishi boshlandi', 'viloyatlarda-20-ta-yangi-maktab-qurilishi-boshlandi', 'Yangi maktablar kelasi o‘quv yilidan o‘quvchilarni qabul qiladi.', 'Respublikaning bir nechta viloyatida 20 ta yangi maktab qurilishi boshlandi. Har bir maktab zamonaviy sinf xonalari, sport zali va kutubxona bilan jihozlanadi.\n\nQurilish ishlari kelasi yil yozida yakunlanishi rejalashtirilgan. Yangi maktablar ochilishi bilan sinflardagi o‘quvchilar soni kamayadi va dars sifati oshadi.\n\nOta-onalar bu yangilikni xursandchilik bilan kutib olishdi.', 'published', 0, 1617, '2026-12-16 08:09:00', '2026-12-15 12:09:00'),
  (3, 2, 3, 2, 'Xalqaro iqlim anjumani o‘z ishini boshladi', 'xalqaro-iqlim-anjumani-oz-ishini-boshladi', 'Anjumanda 100 dan ortiq davlat vakillari ishtirok etmoqda.', 'Bu hafta xalqaro iqlim anjumani boshlandi. Unda dunyoning 100 dan ortiq davlatidan kelgan vakillar qatnashmoqda.\n\nAnjumanda havo ifloslanishini kamaytirish, yashil energiyadan foydalanish va suvni tejash masalalari muhokama qilinadi.\n\nTadbir bir hafta davom etadi. Yakunida ishtirokchilar qo‘shma bayonot qabul qilishi kutilmoqda.', 'published', 0, 273, '2026-12-16 05:11:00', '2026-12-15 10:11:00'),
  (4, 2, 3, 2, 'Olimlar yangi sayyorani kashf etishdi', 'olimlar-yangi-sayyorani-kashf-etishdi', 'Yangi sayyora Yerdan bir necha yuz yorug‘lik yili uzoqlikda joylashgan.', 'Astronomlar kuchli teleskop yordamida yangi sayyorani topishdi. Sayyora o‘z yulduzi atrofida aylanadi va hajmi jihatidan Yerga o‘xshaydi.\n\nOlimlar endi bu sayyorada suv bor yoki yo‘qligini o‘rganishmoqchi. Buning uchun yana bir necha yil kuzatuv olib boriladi.\n\nBu kashfiyot koinotni o‘rganishda muhim qadam hisoblanadi.', 'published', 0, 1105, '2026-12-16 01:44:00', '2026-12-15 09:44:00'),
  (5, 3, 5, 2, 'Tadbirkorlar uchun yangi imtiyozlar eʼlon qilindi', 'tadbirkorlar-uchun-yangi-imtiyozlar-e-lon-qilindi', 'Kichik biznes vakillari uchun hujjat topshirish tartibi soddalashtirildi.', 'Kichik va o‘rta biznes vakillari uchun yangi imtiyozlar eʼlon qilindi. Endi tadbirkorlar ko‘pgina hujjatlarni internet orqali topshirishlari mumkin.\n\nBundan tashqari, yangi ish boshlagan tadbirkorlarga bepul maslahat xizmati yo‘lga qo‘yiladi.\n\nMutaxassislar bu o‘zgarishlar yangi ish o‘rinlari yaratilishiga yordam beradi, deb hisoblashmoqda.', 'published', 0, 627, '2026-12-15 22:09:00', '2026-12-15 06:09:00'),
  (6, 3, 5, 2, 'Bozorlarda meva-sabzavot narxlari arzonlashdi', 'bozorlarda-meva-sabzavot-narxlari-arzonlashdi', 'Hosil mo‘l bo‘lgani sababli narxlar pasaydi.', 'Kuzgi hosil yig‘im-terimi yakunlangach, bozorlarda meva va sabzavotlar narxi arzonlashdi.\n\nSotuvchilarning aytishicha, bu yil hosil mo‘l bo‘lgan. Shuning uchun kartoshka, piyoz va sabzi narxi o‘tgan oyga nisbatan pasaygan.\n\nXaridorlar narxlar arzonlashganidan mamnun.', 'published', 0, 1744, '2026-12-15 16:29:00', '2026-12-15 12:29:00'),
  (7, 4, 2, 5, 'Shaharda yangi istirohat bog‘i ochildi', 'shaharda-yangi-istirohat-bogi-ochildi', 'Bog‘da bolalar maydonchasi, velosiped yo‘lagi va ko‘l bor.', 'Shahar markazida yangi istirohat bog‘i ochildi. Bog‘ hududida bolalar maydonchasi, velosiped yo‘lagi va sunʼiy ko‘l barpo etilgan.\n\nBog‘ga kirish bepul. U har kuni ertalabdan kechgacha ishlaydi.\n\nOchilish marosimida ko‘plab oilalar ishtirok etdi.', 'published', 1, 665, '2026-12-15 14:15:00', '2026-12-15 10:15:00'),
  (8, 4, 2, 5, 'Talabalar o‘rtasida kitobxonlik tanlovi o‘tkazildi', 'talabalar-ortasida-kitobxonlik-tanlovi-otkazildi', 'Tanlov g‘oliblari qimmatbaho sovg‘alar bilan taqdirlandi.', 'Universitetda talabalar o‘rtasida kitobxonlik tanlovi bo‘lib o‘tdi. Unda 200 dan ortiq talaba qatnashdi.\n\nIshtirokchilar o‘qigan kitoblari bo‘yicha savollarga javob berishdi va sevimli asarlari haqida so‘zlab berishdi.\n\nG‘oliblar diplom va kitoblar to‘plami bilan taqdirlandi.', 'published', 0, 602, '2026-12-15 07:49:00', '2026-12-15 00:49:00'),
  (9, 5, 4, 2, 'Yoshlar terma jamoasi yirik g‘alabaga erishdi', 'yoshlar-terma-jamoasi-yirik-galabaga-erishdi', 'Futbolchilarimiz raqib darvozasiga uchta gol urishdi.', 'Futbol bo‘yicha yoshlar terma jamoasi navbatdagi o‘yinda 3:0 hisobida g‘alaba qozondi.\n\nO‘yinning birinchi bo‘limida ikkita, ikkinchi bo‘limida yana bitta gol urildi. Muxlislar jamoani olqishlar bilan kutib olishdi.\n\nJamoaning keyingi o‘yini bir haftadan so‘ng bo‘lib o‘tadi.', 'published', 0, 889, '2026-12-15 01:14:00', '2026-12-14 17:14:00'),
  (10, 5, 4, 2, 'Shaxmat bo‘yicha maktab o‘quvchilari musobaqasi yakunlandi', 'shaxmat-boyicha-maktab-oquvchilari-musobaqasi-yakunlandi', 'Musobaqada 150 nafar yosh shaxmatchi kuch sinashdi.', 'Maktab o‘quvchilari o‘rtasida shaxmat musobaqasi yakunlandi. Unda turli maktablardan 150 nafar o‘quvchi qatnashdi.\n\nMusobaqa uch kun davom etdi. G‘oliblarga medal va esdalik sovg‘alari topshirildi.\n\nTashkilotchilar bunday musobaqalarni har yili o‘tkazishni rejalashtirishgan.', 'published', 0, 377, '2026-12-14 18:08:00', '2026-12-13 22:08:00'),
  (11, 6, 6, 2, 'Talabalar yangi mobil ilova yaratishdi', 'talabalar-yangi-mobil-ilova-yaratishdi', 'Ilova dars jadvalini kuzatish va vazifalarni eslatishga yordam beradi.', 'Bir guruh talabalar o‘quvchilar uchun qulay mobil ilova yaratishdi. Ilova orqali dars jadvalini ko‘rish va uy vazifalarini yozib qo‘yish mumkin.\n\nIlova bepul bo‘lib, uni telefonga o‘rnatish oson. Hozircha undan bir nechta universitet talabalari foydalanmoqda.\n\nMualliflar kelajakda ilovaga yangi imkoniyatlar qo‘shishni rejalashtirishgan.', 'published', 1, 2297, '2026-12-14 15:29:00', '2026-12-14 06:29:00'),
  (12, 6, 6, 2, 'Internet tezligi yanada oshiriladi', 'internet-tezligi-yanada-oshiriladi', 'Yangi optik tolali liniyalar chekka hududlarga ham yetkaziladi.', 'Kelasi yildan internet tezligi oshirilishi kutilmoqda. Buning uchun yangi optik tolali liniyalar tortilmoqda.\n\nLoyiha doirasida chekka qishloqlarga ham tezkor internet yetkaziladi. Bu masofaviy taʼlim olish imkoniyatini kengaytiradi.\n\nIshlar bosqichma-bosqich amalga oshiriladi.', 'published', 0, 1976, '2026-12-14 06:40:00', '2026-12-13 17:40:00'),
  (13, 1, 1, 4, 'Andijonda yangi ko‘p tarmoqli shifoxona qurilishi boshlandi', 'andijonda-yangi-kop-tarmoqli-shifoxona-qurilishi-boshlandi', 'Shifoxona 300 o‘rinli bo‘lib, zamonaviy tibbiy uskunalar bilan jihozlanadi.', 'Andijon shahrida 300 o‘rinli ko‘p tarmoqli shifoxona qurilishiga start berildi. Bino to‘rt qavatli bo‘lib, unda jarrohlik, kardiologiya va bolalar bo‘limlari joylashadi.\n\nLoyiha mualliflarining maʼlumotiga ko‘ra, shifoxona quyosh panellari bilan jihozlanadi va o‘z elektr energiyasining bir qismini o‘zi ishlab chiqaradi. Qurilish ishlari ikki yil davom etadi.\n\nViloyat aholisi endi murakkab operatsiyalar uchun poytaxtga borishiga hojat qolmaydi. Shifoxonada 600 dan ortiq tibbiyot xodimi ishlashi rejalashtirilgan.', 'published', 0, 856, '2026-12-13 23:21:00', '2026-12-13 13:21:00'),
  (14, 4, 2, 5, 'Mahallalarda bepul kompyuter savodxonligi kurslari ochildi', 'mahallalarda-bepul-kompyuter-savodxonligi-kurslari-ochildi', 'Kurslarda keksa yoshdagilar va uy bekalari davlat xizmatlaridan onlayn foydalanishni o‘rganadi.', 'Shahar mahallalarida aholi uchun bepul kompyuter savodxonligi kurslari tashkil etildi. Mashg‘ulotlar haftasiga uch marta, kechki soatlarda o‘tkaziladi.\n\nKurs davomida tinglovchilar elektron pochta ochish, davlat xizmatlari portalidan foydalanish va internetda xavfsiz ishlash qoidalarini o‘rganadi. Har bir guruhda 15 nafargacha tinglovchi bor.\n\nTashabbuskorlarning aytishicha, birinchi oyning o‘zida 400 dan ortiq kishi kurslarga yozilgan. Kursni tamomlaganlarga sertifikat beriladi.', 'published', 0, 2147, '2026-12-13 18:16:00', '2026-12-13 06:16:00'),
  (15, 5, 4, 2, 'Futzal bo‘yicha viloyat chempionati g‘olibi aniqlandi', 'futzal-boyicha-viloyat-chempionati-golibi-aniqlandi', 'Final o‘yini qo‘shimcha vaqtda hal bo‘ldi va hisob 4:3 bilan yakunlandi.', 'Futzal bo‘yicha viloyat chempionatining final o‘yini sport majmuasida bo‘lib o‘tdi. Ikki kuchli jamoa o‘rtasidagi bahs asosiy vaqtda 3:3 hisobida tugadi.\n\nQo‘shimcha vaqtning so‘nggi daqiqasida kiritilgan gol g‘olibni aniqlab berdi. Turnirning eng yaxshi to‘purari 11 ta gol bilan 17 yoshli o‘yinchi bo‘ldi.\n\nChempion jamoa respublika bosqichida viloyat sharafini himoya qiladi. Musobaqani 2 mingdan ortiq muxlis tomosha qildi.', 'published', 0, 419, '2026-12-13 10:30:00', '2026-12-12 17:30:00'),
  (16, 6, 6, 2, 'Davlat xizmatlarining mobil ilovasi yangilandi', 'davlat-xizmatlarining-mobil-ilovasi-yangilandi', 'Yangi versiyada navbatga onlayn yozilish va hujjatlarni telefon orqali yuklash imkoniyati paydo bo‘ldi.', 'Davlat xizmatlari mobil ilovasining yangi versiyasi chiqdi. Endi foydalanuvchilar tegishli idoralarga navbatga telefon orqali yozilishi mumkin.\n\nYangilanishda hujjatlarni rasmga olib yuklash, ariza holatini kuzatish va bildirishnomalarni olish funksiyalari qo‘shildi. Ilova ko‘zi ojizlar uchun ekran o‘quvchi dasturlar bilan ham ishlaydi.\n\nIshlab chiquvchilar foydalanuvchilarning fikrlari asosida ilovani har oy yangilab borishni rejalashtirmoqda.', 'published', 0, 1521, '2026-12-13 06:58:00', '2026-12-12 14:58:00'),
  (17, 3, 5, 2, 'Eksport hajmi o‘tgan yilga nisbatan 18 foizga oshdi', 'eksport-hajmi-otgan-yilga-nisbatan-18-foizga-oshdi', 'O‘sishda to‘qimachilik, meva-sabzavot va qurilish materiallari ulushi katta bo‘ldi.', 'Yil boshidan buyon mamlakat eksporti hajmi o‘tgan yilning shu davriga nisbatan 18 foizga ko‘paydi. Eng katta o‘sish to‘qimachilik mahsulotlarida qayd etildi.\n\nMeva-sabzavot eksporti ham sezilarli darajada oshdi. Mahsulotlar 60 dan ortiq davlatga jo‘natilmoqda. Logistika xarajatlarini kamaytirish uchun yangi temir yo‘l yo‘nalishlari ochildi.\n\nIqtisodchilar yil yakuniga qadar o‘sish sur’ati saqlanib qolishini taxmin qilmoqda.', 'published', 0, 280, '2026-12-13 01:59:00', '2026-12-12 07:59:00'),
  (18, 2, 3, 2, 'Yevropa davlatlari yangi energetika kelishuvini muhokama qilmoqda', 'yevropa-davlatlari-yangi-energetika-kelishuvini-muhokama-qilmoqda', 'Kelishuv qayta tiklanuvchi energiya ulushini 2035-yilgacha ikki baravar oshirishni ko‘zda tutadi.', 'Yevropa davlatlari vakillari yangi energetika kelishuvi loyihasini muhokama qilish uchun yig‘ildi. Hujjat quyosh va shamol energiyasi ulushini keskin oshirishni nazarda tutadi.\n\nEkspertlar fikricha, kelishuv imzolansa, elektr energiyasi narxi barqarorlashadi va havoga chiqariladigan zararli gazlar miqdori kamayadi.\n\nMuhokamalar bir necha hafta davom etishi kutilmoqda. Yakuniy hujjat kelasi yil bahorida imzolanishi mumkin.', 'review', 0, 0, NULL, '2026-12-12 02:11:00'),
  (19, 4, 1, 4, 'Shahar kutubxonasida tungi o‘quv zali ishga tushdi', 'shahar-kutubxonasida-tungi-oquv-zali-ishga-tushdi', 'Zal talabalar uchun soat 23:00 gacha ochiq bo‘ladi, kirish bepul.', 'Shahar markaziy kutubxonasida talabalar uchun tungi o‘quv zali ochildi. Zal har kuni soat 23:00 gacha ishlaydi va unga kirish bepul.\n\nZalda 80 ta o‘rin, tezkor internet va kompyuterlar mavjud. Imtihon mavsumida ish vaqtini yarim tungacha uzaytirish rejalashtirilgan.\n\nTalabalar bu tashabbusni qo‘llab-quvvatlab, yotoqxonalarda tinch o‘qish sharoiti har doim ham bo‘lavermasligini taʼkidlashdi.', 'review', 0, 0, NULL, '2026-12-12 00:50:00'),
  (20, 5, 4, 2, 'Yosh shaxmatchilarimiz xalqaro turnirda ikki medal qo‘lga kiritdi', 'yosh-shaxmatchilarimiz-xalqaro-turnirda-ikki-medal-qolga-kiritdi', 'Turnirda 30 dan ortiq davlatdan 400 nafar yosh shaxmatchi ishtirok etdi.', 'Bolalar va o‘smirlar o‘rtasidagi xalqaro shaxmat turnirida vakillarimiz bir oltin va bir kumush medalni qo‘lga kiritdi.\n\n12 yoshgacha bo‘lganlar toifasida yosh shaxmatchimiz 9 turda 8 ochko to‘plab, birinchi o‘rinni egalladi. 16 yoshgacha bo‘lganlar o‘rtasida esa ikkinchi o‘rin bizniki bo‘ldi.\n\nMurabbiylarning aytishicha, g‘oliblar kelasi yil jahon chempionatiga yo‘llanma olishdi.', 'approved', 0, 0, NULL, '2026-12-11 12:13:00'),
  (21, 1, 2, 5, 'Viloyatda 50 ta maktabgacha taʼlim tashkiloti taʼmirlandi', 'viloyatda-50-ta-maktabgacha-ta-lim-tashkiloti-ta-mirlandi', 'Taʼmirdan so‘ng bog‘chalarda qo‘shimcha 2 mingta o‘rin paydo bo‘ldi.', 'Joriy yilda viloyatdagi 50 ta maktabgacha taʼlim tashkilotida kapital taʼmirlash ishlari yakunlandi. Binolarning tomlari, isitish tizimi va o‘yin maydonchalari yangilandi.\n\nTaʼmirlash natijasida bog‘chalarda 2 mingdan ortiq qo‘shimcha o‘rin yaratildi. Navbatda turgan bolalar soni sezilarli kamaydi.\n\nKelasi yil yana 30 ta bog‘chani taʼmirlash rejalashtirilgan.', 'returned', 0, 0, NULL, '2026-12-11 07:56:00'),
  (22, 6, 1, 4, 'Sun’iy intellekt yordamida o‘zbek tilidagi matnlarni tekshiruvchi dastur', 'sun-iy-intellekt-yordamida-ozbek-tilidagi-matnlarni-tekshiruvchi-dastur', 'Talabalar yaratgan dastur imlo xatolarini topadi va tuzatish variantlarini taklif qiladi.', 'Bir guruh talabalar o‘zbek tilidagi matnlarda imlo va tinish belgilari xatolarini aniqlaydigan dastur yaratdi.\n\nDastur lotin va kirill yozuvlari bilan ishlaydi hamda matnni bir yozuvdan ikkinchisiga o‘giradi. Hozircha u sinov bosqichida.', 'draft', 0, 0, NULL, '2026-12-11 10:53:00'),
  (23, 3, 5, 2, 'Yangi yil arafasida bozorlarda narxlar barqaror', 'yangi-yil-arafasida-bozorlarda-narxlar-barqaror', 'Savdogarlar bayram oldidan talab oshsa-da, narxlar keskin o‘zgarmasligini aytmoqda.', 'Yangi yil bayrami yaqinlashar ekan, bozorlarda xaridorlar soni ko‘paydi. Shunga qaramay, asosiy oziq-ovqat mahsulotlari narxi barqaror qolmoqda.\n\nSotuvchilarning aytishicha, omborlarda zaxiralar yetarli. Mandarin va boshqa sitrus mevalar narxi esa o‘tgan haftaga nisbatan biroz pasaygan.\n\nMutaxassislar xaridorlarga bayram xaridlarini oldindan rejalashtirishni maslahat bermoqda.', 'archived', 0, 1541, '2026-12-11 13:35:00', '2026-12-10 22:35:00');

-- Tahrir navbati tarixi
INSERT INTO news_reviews (news_id, actor_id, action, from_status, to_status, comment, created_at) VALUES
  (1, 4, 'submit', 'draft', 'review', NULL, '2026-12-15 22:42:00'),
  (1, 2, 'approve', 'review', 'approved', NULL, '2026-12-15 23:22:00'),
  (1, 2, 'publish', 'approved', 'published', NULL, '2026-12-16 12:01:00'),
  (2, 4, 'submit', 'draft', 'review', NULL, '2026-12-15 13:15:00'),
  (2, 2, 'approve', 'review', 'approved', NULL, '2026-12-15 13:55:00'),
  (2, 2, 'publish', 'approved', 'published', NULL, '2026-12-16 08:09:00'),
  (3, 2, 'submit', 'draft', 'review', NULL, '2026-12-15 11:24:00'),
  (3, 3, 'approve', 'review', 'approved', NULL, '2026-12-15 12:04:00'),
  (3, 3, 'publish', 'approved', 'published', NULL, '2026-12-16 05:11:00'),
  (4, 2, 'submit', 'draft', 'review', NULL, '2026-12-15 10:48:00'),
  (4, 3, 'approve', 'review', 'approved', NULL, '2026-12-15 11:28:00'),
  (4, 3, 'publish', 'approved', 'published', NULL, '2026-12-16 01:44:00'),
  (5, 2, 'submit', 'draft', 'review', NULL, '2026-12-15 07:12:00'),
  (5, 3, 'approve', 'review', 'approved', NULL, '2026-12-15 07:52:00'),
  (5, 3, 'publish', 'approved', 'published', NULL, '2026-12-15 22:09:00'),
  (6, 2, 'submit', 'draft', 'review', NULL, '2026-12-15 14:05:00'),
  (6, 3, 'approve', 'review', 'approved', NULL, '2026-12-15 14:45:00'),
  (6, 3, 'publish', 'approved', 'published', NULL, '2026-12-15 16:29:00'),
  (7, 5, 'submit', 'draft', 'review', NULL, '2026-12-15 11:50:00'),
  (7, 2, 'approve', 'review', 'approved', NULL, '2026-12-15 12:30:00'),
  (7, 2, 'publish', 'approved', 'published', NULL, '2026-12-15 14:15:00'),
  (8, 5, 'submit', 'draft', 'review', NULL, '2026-12-15 02:23:00'),
  (8, 2, 'approve', 'review', 'approved', NULL, '2026-12-15 03:03:00'),
  (8, 2, 'publish', 'approved', 'published', NULL, '2026-12-15 07:49:00'),
  (9, 2, 'submit', 'draft', 'review', NULL, '2026-12-14 18:20:00'),
  (9, 3, 'approve', 'review', 'approved', NULL, '2026-12-14 19:00:00'),
  (9, 3, 'publish', 'approved', 'published', NULL, '2026-12-15 01:14:00'),
  (10, 2, 'submit', 'draft', 'review', NULL, '2026-12-13 23:53:00'),
  (10, 3, 'approve', 'review', 'approved', NULL, '2026-12-14 00:33:00'),
  (10, 3, 'publish', 'approved', 'published', NULL, '2026-12-14 18:08:00'),
  (11, 2, 'submit', 'draft', 'review', NULL, '2026-12-14 08:00:00'),
  (11, 3, 'approve', 'review', 'approved', NULL, '2026-12-14 08:40:00'),
  (11, 3, 'publish', 'approved', 'published', NULL, '2026-12-14 15:29:00'),
  (12, 2, 'submit', 'draft', 'review', NULL, '2026-12-13 19:09:00'),
  (12, 3, 'approve', 'review', 'approved', NULL, '2026-12-13 19:49:00'),
  (12, 3, 'publish', 'approved', 'published', NULL, '2026-12-14 06:40:00'),
  (13, 4, 'submit', 'draft', 'review', NULL, '2026-12-13 15:11:00'),
  (13, 2, 'approve', 'review', 'approved', NULL, '2026-12-13 15:51:00'),
  (13, 2, 'publish', 'approved', 'published', NULL, '2026-12-13 23:21:00'),
  (14, 5, 'submit', 'draft', 'review', NULL, '2026-12-13 07:49:00'),
  (14, 2, 'approve', 'review', 'approved', NULL, '2026-12-13 08:29:00'),
  (14, 2, 'publish', 'approved', 'published', NULL, '2026-12-13 18:16:00'),
  (15, 2, 'submit', 'draft', 'review', NULL, '2026-12-12 18:48:00'),
  (15, 3, 'approve', 'review', 'approved', NULL, '2026-12-12 19:28:00'),
  (15, 3, 'publish', 'approved', 'published', NULL, '2026-12-13 10:30:00'),
  (16, 2, 'submit', 'draft', 'review', NULL, '2026-12-12 16:08:00'),
  (16, 3, 'approve', 'review', 'approved', NULL, '2026-12-12 16:48:00'),
  (16, 3, 'publish', 'approved', 'published', NULL, '2026-12-13 06:58:00'),
  (17, 2, 'submit', 'draft', 'review', NULL, '2026-12-12 09:25:00'),
  (17, 3, 'approve', 'review', 'approved', NULL, '2026-12-12 10:05:00'),
  (17, 3, 'publish', 'approved', 'published', NULL, '2026-12-13 01:59:00'),
  (18, 2, 'submit', 'draft', 'review', NULL, '2026-12-12 03:47:00'),
  (19, 4, 'submit', 'draft', 'review', NULL, '2026-12-12 02:28:00'),
  (20, 2, 'submit', 'draft', 'review', NULL, '2026-12-11 13:17:00'),
  (20, 3, 'approve', 'review', 'approved', NULL, '2026-12-11 13:57:00'),
  (21, 5, 'submit', 'draft', 'review', NULL, '2026-12-11 09:40:00'),
  (21, 2, 'return', 'review', 'returned', 'Taʼmirlangan bog‘chalar ro‘yxati va manbani (hokimlik xabari) qo‘shing, sarlavhadagi raqamni tekshiring.', '2026-12-11 11:40:00'),
  (23, 2, 'submit', 'draft', 'review', NULL, '2026-12-11 00:17:00'),
  (23, 3, 'approve', 'review', 'approved', NULL, '2026-12-11 00:57:00'),
  (23, 3, 'publish', 'approved', 'published', NULL, '2026-12-11 13:35:00'),
  (23, 3, 'archive', 'published', 'archived', 'Bayram o‘tgach dolzarbligini yo‘qotdi.', '2026-12-14 13:35:00');

-- Fayllar metamaʼlumotlari (rasmlar storage/uploads papkasida)
INSERT INTO files (news_id, kind, title, original_name, stored_name, mime, size, uploaded_by, created_at) VALUES
  (1, 'image', 'Toshkentda yangi metro bekati foydalanishga topshirildi', 'toshkentda-yangi-metro-bekati-foydalanishga-topshirildi.webp', '8d55393953bd49b1395fdff41402903a.webp', 'image/webp', 13472, 4, '2026-12-15 21:01:00'),
  (2, 'image', 'Viloyatlarda 20 ta yangi maktab qurilishi boshlandi', 'viloyatlarda-20-ta-yangi-maktab-qurilishi-boshlandi.webp', '5352744b1c9ad69bed93ce3a91c1c0af.webp', 'image/webp', 12610, 4, '2026-12-15 12:09:00'),
  (3, 'image', 'Xalqaro iqlim anjumani o‘z ishini boshladi', 'xalqaro-iqlim-anjumani-oz-ishini-boshladi.webp', 'd1ded2c64fb51e3e4f696c78f5f9717a.webp', 'image/webp', 7178, 2, '2026-12-15 10:11:00'),
  (4, 'image', 'Olimlar yangi sayyorani kashf etishdi', 'olimlar-yangi-sayyorani-kashf-etishdi.webp', 'd62a9bfe70ff86fab22b520ca5f33868.webp', 'image/webp', 6372, 2, '2026-12-15 09:44:00'),
  (5, 'image', 'Tadbirkorlar uchun yangi imtiyozlar eʼlon qilindi', 'tadbirkorlar-uchun-yangi-imtiyozlar-e-lon-qilindi.webp', '14184191a0373418d74a3223143a9a22.webp', 'image/webp', 10166, 2, '2026-12-15 06:09:00'),
  (6, 'image', 'Bozorlarda meva-sabzavot narxlari arzonlashdi', 'bozorlarda-meva-sabzavot-narxlari-arzonlashdi.webp', 'df5950866030eb64f2913016d2dafadf.webp', 'image/webp', 10124, 2, '2026-12-15 12:29:00'),
  (7, 'image', 'Shaharda yangi istirohat bog‘i ochildi', 'shaharda-yangi-istirohat-bogi-ochildi.webp', '177775c1e484dadad8443b7e87304c1c.webp', 'image/webp', 9482, 5, '2026-12-15 10:15:00'),
  (8, 'image', 'Talabalar o‘rtasida kitobxonlik tanlovi o‘tkazildi', 'talabalar-ortasida-kitobxonlik-tanlovi-otkazildi.webp', 'bbed23d1755c433e18edfb7a0c1c8956.webp', 'image/webp', 10524, 5, '2026-12-15 00:49:00'),
  (9, 'image', 'Yoshlar terma jamoasi yirik g‘alabaga erishdi', 'yoshlar-terma-jamoasi-yirik-galabaga-erishdi.webp', 'd1518d5aa8f7d3d43db18a69e73505e3.webp', 'image/webp', 9938, 2, '2026-12-14 17:14:00'),
  (10, 'image', 'Shaxmat bo‘yicha maktab o‘quvchilari musobaqasi yakunlandi', 'shaxmat-boyicha-maktab-oquvchilari-musobaqasi-yakunlandi.webp', 'cd7f29806f9fa85d990e444d984e85b8.webp', 'image/webp', 11884, 2, '2026-12-13 22:08:00'),
  (11, 'image', 'Talabalar yangi mobil ilova yaratishdi', 'talabalar-yangi-mobil-ilova-yaratishdi.webp', '2549def4d0f163279301e911f768ddae.webp', 'image/webp', 9784, 2, '2026-12-14 06:29:00'),
  (12, 'image', 'Internet tezligi yanada oshiriladi', 'internet-tezligi-yanada-oshiriladi.webp', 'cb5271e4d280016d3e52bf81dc06c214.webp', 'image/webp', 8588, 2, '2026-12-13 17:40:00'),
  (13, 'image', 'Andijonda yangi ko‘p tarmoqli shifoxona qurilishi boshlandi', 'andijonda-yangi-kop-tarmoqli-shifoxona-qurilishi-boshlandi.webp', '990eb13c781d95c438a572ba952e4c42.webp', 'image/webp', 13682, 4, '2026-12-13 13:21:00'),
  (14, 'image', 'Mahallalarda bepul kompyuter savodxonligi kurslari ochildi', 'mahallalarda-bepul-kompyuter-savodxonligi-kurslari-ochildi.webp', 'b1748ec297f11f4c5708a896bcde15e0.webp', 'image/webp', 12160, 5, '2026-12-13 06:16:00'),
  (15, 'image', 'Futzal bo‘yicha viloyat chempionati g‘olibi aniqlandi', 'futzal-boyicha-viloyat-chempionati-golibi-aniqlandi.webp', 'd1e2faa30f1103f1765b4ace31520bb7.webp', 'image/webp', 10720, 2, '2026-12-12 17:30:00'),
  (16, 'image', 'Davlat xizmatlarining mobil ilovasi yangilandi', 'davlat-xizmatlarining-mobil-ilovasi-yangilandi.webp', '803d17b281d846a76826075d4ac3e602.webp', 'image/webp', 10770, 2, '2026-12-12 14:58:00'),
  (17, 'image', 'Eksport hajmi o‘tgan yilga nisbatan 18 foizga oshdi', 'eksport-hajmi-otgan-yilga-nisbatan-18-foizga-oshdi.webp', '3aa36b1501a99238657c4f383bb93074.webp', 'image/webp', 11080, 2, '2026-12-12 07:59:00'),
  (18, 'image', 'Yevropa davlatlari yangi energetika kelishuvini muhokama qilmoqda', 'yevropa-davlatlari-yangi-energetika-kelishuvini-muhokama-qil.webp', '46702c28bcabef3d20576773f929e23c.webp', 'image/webp', 9930, 2, '2026-12-12 02:11:00'),
  (19, 'image', 'Shahar kutubxonasida tungi o‘quv zali ishga tushdi', 'shahar-kutubxonasida-tungi-oquv-zali-ishga-tushdi.webp', '47060260cac4aad50a35014104fecd1d.webp', 'image/webp', 11046, 4, '2026-12-12 00:50:00'),
  (20, 'image', 'Yosh shaxmatchilarimiz xalqaro turnirda ikki medal qo‘lga kiritdi', 'yosh-shaxmatchilarimiz-xalqaro-turnirda-ikki-medal-qolga-kir.webp', 'a7ad4a046290fea88b560f9c622eac80.webp', 'image/webp', 12076, 2, '2026-12-11 12:13:00'),
  (21, 'image', 'Viloyatda 50 ta maktabgacha taʼlim tashkiloti taʼmirlandi', 'viloyatda-50-ta-maktabgacha-ta-lim-tashkiloti-ta-mirlandi.webp', '254d02ba7333be2e61affdbbab0d33a3.webp', 'image/webp', 13364, 5, '2026-12-11 07:56:00'),
  (23, 'image', 'Yangi yil arafasida bozorlarda narxlar barqaror', 'yangi-yil-arafasida-bozorlarda-narxlar-barqaror.webp', '68b432e8b252bc4824b793c5872649f3.webp', 'image/webp', 10348, 2, '2026-12-10 22:35:00');

-- Aloqa xabarlari namunasi
INSERT INTO contact_messages (name, email, message, ip, mail_status, mail_error, is_read, created_at) VALUES
  ('Otabek', 'otabek@example.com', 'Assalomu alaykum! Mahallamizdagi yangi sport maydonchasi haqida yozib bera olasizmi?', '192.168.1.20', 'sent', NULL, 1, '2026-12-14 10:15:00'),
  ('Gulnora', 'gulnora@example.com', 'Saytingiz juda qulay. Telefonda ham yaxshi ochilyapti. Rahmat!', '192.168.1.31', 'sent', NULL, 0, '2026-12-15 18:40:00');
