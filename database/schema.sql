-- =====================================================================
-- TezkorXabar — onlayn matbuot va yangiliklar portali
-- Maʼlumotlar bazasi tuzilmasi (MySQL 8 / MariaDB 10.4+)
-- Ishga tushirish:  mysql -u root -p < database/schema.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS tezkorxabar
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tezkorxabar;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS news_reviews, files, news, authors, rubrics,
                     contact_messages, login_attempts, users, roles;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- YORDAMCHI JADVALLAR (predmet jadvallari soniga kirmaydi)
-- ---------------------------------------------------------------------

-- Rollar: admin — administrator, editor — muharrir, reporter — muxbir
CREATE TABLE roles (
  id    TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  code  VARCHAR(20)  NOT NULL,
  name  VARCHAR(50)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_roles_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id        TINYINT UNSIGNED NOT NULL,
  full_name      VARCHAR(100) NOT NULL,
  email          VARCHAR(150) NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,           -- password_hash() natijasi, ochiq parol saqlanmaydi
  is_active      TINYINT(1)   NOT NULL DEFAULT 1,
  last_login_at  DATETIME     NULL,
  created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role_id),
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kirish urinishlari: parolni tanlab topishga (brute force) qarshi cheklov
CREATE TABLE login_attempts (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ip          VARCHAR(45)  NOT NULL,
  email       VARCHAR(150) NOT NULL,
  success     TINYINT(1)   NOT NULL DEFAULT 0,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_attempts_ip_time (ip, created_at),
  KEY idx_attempts_email_time (email, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Aloqa shaklidan kelgan xabarlar (pochta ishlamasa ham shu yerda saqlanadi)
CREATE TABLE contact_messages (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(150) NOT NULL,
  message      TEXT         NOT NULL,
  ip           VARCHAR(45)  NOT NULL,
  mail_status  ENUM('pending','sent','failed') NOT NULL DEFAULT 'pending',
  mail_error   VARCHAR(255) NULL,
  is_read      TINYINT(1)   NOT NULL DEFAULT 0,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_contact_ip_time (ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- PREDMET JADVALLARI: ruknlar, mualliflar, yangiliklar, tahrir navbati
-- ---------------------------------------------------------------------

-- 1. Ruknlar (kategoriyalar)
CREATE TABLE rubrics (
  id           SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(60)  NOT NULL,
  slug         VARCHAR(70)  NOT NULL,              -- manzilda ishlatiladi: /rukn/sport
  description  VARCHAR(255) NULL,
  sort_order   SMALLINT     NOT NULL DEFAULT 0,
  is_active    TINYINT(1)   NOT NULL DEFAULT 1,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_rubrics_name (name),
  UNIQUE KEY uq_rubrics_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Mualliflar (muxbir hisobi bilan bog'lanishi mumkin)
CREATE TABLE authors (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NULL,                    -- tizimga kiradigan muxbir bo'lsa
  full_name   VARCHAR(100) NOT NULL,
  position    VARCHAR(100) NULL,                    -- lavozimi: muxbir, sharhlovchi ...
  bio         TEXT         NULL,
  is_active   TINYINT(1)   NOT NULL DEFAULT 1,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_authors_user (user_id),             -- bitta hisob — bitta muallif profili
  KEY idx_authors_name (full_name),
  CONSTRAINT fk_authors_user FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Yangiliklar (asosiy predmet jadvali)
CREATE TABLE news (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  rubric_id     SMALLINT UNSIGNED NOT NULL,
  author_id     INT UNSIGNED NOT NULL,
  created_by    INT UNSIGNED NOT NULL,              -- yozuv egasi (qaysi hisobdan yaratilgan)
  title         VARCHAR(200) NOT NULL,
  slug          VARCHAR(220) NOT NULL,
  summary       VARCHAR(300) NOT NULL,
  body          MEDIUMTEXT   NOT NULL,
  status        ENUM('draft','review','returned','approved','published','archived')
                NOT NULL DEFAULT 'draft',
  is_featured   TINYINT(1)   NOT NULL DEFAULT 0,    -- "Muharrir tanlovi"
  views         INT UNSIGNED NOT NULL DEFAULT 0,
  published_at  DATETIME     NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_news_slug (slug),
  KEY idx_news_status_pub (status, published_at),
  KEY idx_news_rubric (rubric_id),
  KEY idx_news_author (author_id),
  KEY idx_news_created_by (created_by),
  KEY idx_news_title (title),
  CONSTRAINT fk_news_rubric FOREIGN KEY (rubric_id) REFERENCES rubrics (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,           -- yangiligi bor ruknni o'chirib bo'lmaydi
  CONSTRAINT fk_news_author FOREIGN KEY (author_id) REFERENCES authors (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_news_creator FOREIGN KEY (created_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tahrir navbati: yangilik holatining har bir o'zgarishi tarixi
CREATE TABLE news_reviews (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  news_id      INT UNSIGNED NOT NULL,
  actor_id     INT UNSIGNED NOT NULL,
  action       ENUM('submit','approve','return','publish','archive','restore') NOT NULL,
  from_status  VARCHAR(20)  NOT NULL,
  to_status    VARCHAR(20)  NOT NULL,
  comment      VARCHAR(500) NULL,                   -- muharrir izohi (qaytarishda majburiy)
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_reviews_news (news_id, created_at),
  KEY idx_reviews_actor (actor_id),
  CONSTRAINT fk_reviews_news FOREIGN KEY (news_id) REFERENCES news (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_reviews_actor FOREIGN KEY (actor_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fayllar metamaʼlumotlari (fayllarning o'zi storage/uploads papkasida)
CREATE TABLE files (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  news_id        INT UNSIGNED NULL,
  kind           ENUM('image','pdf','video') NOT NULL,
  title          VARCHAR(150) NULL,                 -- tavsif (qidiruvda ishlatiladi)
  original_name  VARCHAR(200) NOT NULL,             -- foydalanuvchi yuborgan nom (faqat maʼlumot)
  stored_name    VARCHAR(64)  NOT NULL,             -- server bergan tasodifiy nom
  mime           VARCHAR(50)  NOT NULL,
  size           INT UNSIGNED NOT NULL,
  uploaded_by    INT UNSIGNED NOT NULL,
  created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_files_stored (stored_name),
  KEY idx_files_news (news_id, kind),
  KEY idx_files_name (original_name),
  CONSTRAINT fk_files_news FOREIGN KEY (news_id) REFERENCES news (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_files_user FOREIGN KEY (uploaded_by) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (id, code, name) VALUES
  (1, 'admin',    'Administrator'),
  (2, 'editor',   'Muharrir'),
  (3, 'reporter', 'Muxbir');
