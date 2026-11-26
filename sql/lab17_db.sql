-- Лабораторна робота №7 (17). Робота з шаблонами в PHP
-- Скрипт створення бази даних "hlushpenko" з тестовими даними.
-- Виконувати в phpMyAdmin (Laragon -> кнопка "Database" -> Import) або через MySQL-консоль.

CREATE DATABASE IF NOT EXISTS hlushpenko CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hlushpenko;

-- Розділи сайту
CREATE TABLE IF NOT EXISTS q_sections (
  id   INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Статті
CREATE TABLE IF NOT EXISTS q_articles (
  id         INT(11) NOT NULL AUTO_INCREMENT,
  section_id INT(11) NOT NULL,
  title      VARCHAR(255) NOT NULL,
  body       TEXT,
  date       DATE,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Банери
CREATE TABLE IF NOT EXISTS q_banners (
  id   INT(11) NOT NULL AUTO_INCREMENT,
  code TEXT,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Пункти меню
CREATE TABLE IF NOT EXISTS q_menu (
  id   INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  link VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Користувачі (пароль зберігається як MD5-хеш з 32 символів)
CREATE TABLE IF NOT EXISTS q_users (
  id       INT(11) NOT NULL AUTO_INCREMENT,
  login    VARCHAR(20) NOT NULL,
  password CHAR(32) NOT NULL,
  regdate  BIGINT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ Тестові дані ============

INSERT INTO q_sections (name) VALUES
('Головна'),
('Новини');

INSERT INTO q_articles (section_id, title, body, date) VALUES
(1, 'Перша стаття', 'Це текст першої статті. Він зберігається в базі даних і підставляється в шаблон article.tpl за допомогою str_replace.', '2026-11-10'),
(1, 'Друга стаття', 'Друга стаття демонструє роботу циклу: всі записи з таблиці q_articles обробляються послідовно.', '2026-11-18'),
(2, 'Новина про лабораторну', 'Ми створили власний шаблонізатор: логіка в класах lib, а вигляд - у .tpl-файлах папки temp.', '2026-11-25'),
(2, 'Ще одна новина', 'Шаблонізатор дозволяє міняти вигляд сайту, не чіпаючи PHP-код. Це головна перевага такого підходу.', '2026-11-26');

INSERT INTO q_banners (code) VALUES
('Банер №1 - місце для вашої реклами'),
('Банер №2 - місце для вашої реклами');

INSERT INTO q_menu (name, link) VALUES
('Головна', 'index.php'),
('Розділ 1', 'index.php?section=1'),
('Розділ 2', 'index.php?section=2');

-- Тестовий користувач: логін admin, пароль admin123 (MD5-хеш)
INSERT INTO q_users (login, password, regdate) VALUES
('admin', '0192023a7bbd73250516f069df18b500', UNIX_TIMESTAMP());
