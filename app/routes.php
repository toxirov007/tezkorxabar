<?php
/**
 * MARSHRUTLAR JADVALI: manzil -> kontroller amali.
 * O'zgartiruvchi amallar (yaratish, yangilash, o'chirish) faqat POST orqali.
 *
 * @var App\Core\Router $router
 */

use App\Controllers\Admin;
use App\Controllers\AuthController;
use App\Controllers\AuthorController;
use App\Controllers\ContactController;
use App\Controllers\FileController;
use App\Controllers\HomeController;
use App\Controllers\NewsController;
use App\Controllers\RubricController;

// ---- Ommaviy sahifalar ----
$router->get('/', [HomeController::class, 'index']);
$router->get('/haqida', [HomeController::class, 'about']);
$router->get('/sitemap.xml', [HomeController::class, 'sitemap']);

$router->get('/yangiliklar', [NewsController::class, 'index']);
$router->get('/yangilik/{id}', [NewsController::class, 'show']);
$router->get('/yangilik/{id}/{slug}', [NewsController::class, 'show']);
$router->get('/api/qidiruv', [NewsController::class, 'suggest']);

$router->get('/ruknlar', [RubricController::class, 'index']);
$router->get('/rukn/{slug}', [RubricController::class, 'show']);

$router->get('/mualliflar', [AuthorController::class, 'index']);
$router->get('/muallif/{id}', [AuthorController::class, 'show']);

$router->get('/aloqa', [ContactController::class, 'form']);
$router->post('/aloqa', [ContactController::class, 'send']);

$router->get('/fayl/{id}', [FileController::class, 'show']);

// ---- Kirish, chiqish, ro'yxatdan o'tish, profil ----
$router->get('/kirish', [AuthController::class, 'loginForm']);
$router->post('/kirish', [AuthController::class, 'login']);
$router->post('/chiqish', [AuthController::class, 'logout']);
$router->get('/royxatdan-otish', [AuthController::class, 'registerForm']);
$router->post('/royxatdan-otish', [AuthController::class, 'register']);
$router->get('/profil', [AuthController::class, 'profile']);
$router->post('/profil', [AuthController::class, 'updateProfile']);

// ---- Boshqaruv paneli ----
$router->get('/admin', [Admin\DashboardController::class, 'index']);

$router->get('/admin/yangiliklar', [Admin\NewsController::class, 'index']);
$router->get('/admin/yangiliklar/eksport', [Admin\NewsController::class, 'export']);
$router->get('/admin/yangiliklar/yangi', [Admin\NewsController::class, 'create']);
$router->post('/admin/yangiliklar', [Admin\NewsController::class, 'store']);
$router->get('/admin/yangiliklar/{id}', [Admin\NewsController::class, 'show']);
$router->get('/admin/yangiliklar/{id}/tahrirlash', [Admin\NewsController::class, 'edit']);
$router->post('/admin/yangiliklar/{id}/yangilash', [Admin\NewsController::class, 'update']);
$router->post('/admin/yangiliklar/{id}/ochirish', [Admin\NewsController::class, 'destroy']);
$router->post('/admin/yangiliklar/{id}/holat', [Admin\NewsController::class, 'transition']);
$router->post('/admin/yangiliklar/{id}/fayl', [Admin\FileController::class, 'upload']);

$router->get('/admin/tahrir-navbati', [Admin\ReviewController::class, 'index']);

$router->get('/admin/fayllar', [Admin\FileController::class, 'index']);
$router->post('/admin/fayllar/{id}/almashtirish', [Admin\FileController::class, 'replace']);
$router->post('/admin/fayllar/{id}/ochirish', [Admin\FileController::class, 'destroy']);

$router->get('/admin/ruknlar', [Admin\RubricController::class, 'index']);
$router->get('/admin/ruknlar/yangi', [Admin\RubricController::class, 'create']);
$router->post('/admin/ruknlar', [Admin\RubricController::class, 'store']);
$router->get('/admin/ruknlar/{id}/tahrirlash', [Admin\RubricController::class, 'edit']);
$router->post('/admin/ruknlar/{id}/yangilash', [Admin\RubricController::class, 'update']);
$router->post('/admin/ruknlar/{id}/ochirish', [Admin\RubricController::class, 'destroy']);

$router->get('/admin/mualliflar', [Admin\AuthorController::class, 'index']);
$router->get('/admin/mualliflar/yangi', [Admin\AuthorController::class, 'create']);
$router->post('/admin/mualliflar', [Admin\AuthorController::class, 'store']);
$router->get('/admin/mualliflar/{id}/tahrirlash', [Admin\AuthorController::class, 'edit']);
$router->post('/admin/mualliflar/{id}/yangilash', [Admin\AuthorController::class, 'update']);
$router->post('/admin/mualliflar/{id}/ochirish', [Admin\AuthorController::class, 'destroy']);

$router->get('/admin/foydalanuvchilar', [Admin\UserController::class, 'index']);
$router->get('/admin/foydalanuvchilar/yangi', [Admin\UserController::class, 'create']);
$router->post('/admin/foydalanuvchilar', [Admin\UserController::class, 'store']);
$router->get('/admin/foydalanuvchilar/{id}/tahrirlash', [Admin\UserController::class, 'edit']);
$router->post('/admin/foydalanuvchilar/{id}/yangilash', [Admin\UserController::class, 'update']);

$router->get('/admin/xabarlar', [Admin\MessageController::class, 'index']);
$router->get('/admin/xabarlar/{id}', [Admin\MessageController::class, 'show']);
