<?php
/**
 * SOZLAMALAR NAMUNASI.
 * 1) Ushbu faylni config/config.php nomi bilan nusxalang.
 * 2) Baza va pochta parollarini yozing.
 * config/config.php topshiriladigan arxivga va repozitoriyga KIRITILMAYDI.
 */
return [
    'app' => [
        'debug' => false,                 // true — faqat ishlab chiqishda (xato tafsilotlari ko'rinadi)
        'timezone' => 'Asia/Tashkent',
        'base_path' => null,              // null — avtomatik aniqlanadi; masalan '/tezkorxabar/public'
        'csv_delimiter' => ';',           // Excel (o'zbek/rus hudud sozlamasi) uchun ';'
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'tezkorxabar',
        'user' => 'tezkor_app',
        'pass' => 'BU_YERGA_BAZA_PAROLI',
    ],
    'mail' => [
        // Lokal sinov: Mailpit (http://localhost:8025) — host 127.0.0.1, port 1025, encryption 'none'
        // Gmail: host smtp.gmail.com, port 587, encryption 'tls', username — pochta, password — "ilova paroli"
        'host' => '127.0.0.1',
        'port' => 1025,
        'encryption' => 'none',           // none | tls | ssl
        'username' => '',
        'password' => '',
        'from_email' => 'noreply@tezkorxabar.local',
        'from_name' => 'TezkorXabar',
        'admin_to' => 'tahririyat@tezkorxabar.local',   // aloqa xabarlari shu manzilga boradi
    ],
];
