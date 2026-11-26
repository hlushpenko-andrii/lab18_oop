-- Лабораторна робота №8 (18). По суті оновленна версія попередньої бази даних "hlushpenko"
USE hlushpenko;

-- Тестовий користувач: логін admin, пароль admin123 (MD5 + секретне слово)
-- логін user1, пароль user123

SET @admin_hash = '0ece517361bf3e81fbf8fb9d6c18032b';
SET @user1_hash = '2f7c9b6d7372fe490c1d5d7d33416677';
SET @vercode = 'ce30c17e304b199fcd4c5ec4d5f980f3';

DROP TABLE IF EXISTS q_articles;
DROP TABLE IF EXISTS q_sections;
DROP TABLE IF EXISTS q_menu;
DROP TABLE IF EXISTS q_users;

-- Розділи сайту (з метаданими для SEO)
CREATE TABLE q_sections (
  id          INT(11) NOT NULL AUTO_INCREMENT,
  title       VARCHAR(255) NOT NULL,
  description TEXT,
  meta_desc   VARCHAR(255),
  meta_key    VARCHAR(255),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Статті (короткий і повний текст, дата у форматі Unix-часу)
CREATE TABLE q_articles (
  id         INT(11) NOT NULL AUTO_INCREMENT,
  section_id INT(11) NOT NULL,
  title      VARCHAR(255) NOT NULL,
  intro_text TEXT,
  full_text  TEXT,
  meta_desc  VARCHAR(255),
  meta_key   VARCHAR(255),
  date       INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Пункти меню
CREATE TABLE q_menu (
  id   INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  link VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Користувачі (пароль - MD5-хеш із секретним словом)
CREATE TABLE q_users (
  id                INT(11) NOT NULL AUTO_INCREMENT,
  login             VARCHAR(20) NOT NULL,
  password          CHAR(32) NOT NULL,
  verification_code CHAR(32),
  regdate           BIGINT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ Тестові дані ============

INSERT INTO q_sections (title, description, meta_desc, meta_key) VALUES
('Стрічкові функції PHP', 'Розділ містить опис основних стрічкових функцій мови PHP.', 'Стрічкові функції PHP, робота з рядками', 'рядки, стрічкові функції, php'),
('Математичні функції PHP', 'Розділ містить опис основних математичних функцій мови PHP.', 'Математичні функції PHP', 'математика, числа, функції, php'),
('Функції роботи з масивами', 'Розділ містить опис функцій PHP для роботи з масивами.', 'Функції роботи з масивами PHP', 'масиви, функції, php');

INSERT INTO q_articles (section_id, title, intro_text, full_text, meta_desc, meta_key, date) VALUES
(1, 'Функція printf', 'Функція printf записує відформатований рядок у потік.',
'Функція printf записує відформатований рядок у потік.

Запис рядка, створеного заповненням рядка формат format, у потік, дескриптор якого передається в handle. Розряди формату складаються з нуля або більше директив: звичайні символи (за винятком %), які копіюються в результуючий рядок, і описувачі перетворень, кожен з яких запам''ятовується на один аргумент. Це стосується функцій printf(), sprintf() і fprintf().

Приклад: printf("%s п''ять по %d", "Рядок", 5);',
'Опис функції printf мови PHP', 'printf, рядки, php, формат', UNIX_TIMESTAMP('2026-11-20 10:15:00')),

(1, 'Функція sprintf', 'Функція sprintf повертає відформатований рядок, зроблений на основі формату.',
'Функція sprintf повертає відформатований рядок.

Повертає рядок, створений заповненням рядка формат format. Працює аналогічно функції printf(), але не виводить рядок на екран, а повертає його для подальшої обробки.

Приклад: $str = sprintf("%05.2f", 3.14159);',
'Опис функції sprintf мови PHP', 'sprintf, рядки, php, формат', UNIX_TIMESTAMP('2026-11-21 12:30:00')),

(1, 'Функція explode', 'Функція explode розбиває рядок на елементи масиву за роздільником.',
'Функція explode розбиває рядок на елементи масиву.

Повертає масив рядків, отриманий розбиттям рядка string за роздільником separator. Якщо передано аргумент limit, масив буде містити максимум limit елементів.

Приклад: $parts = explode(",", "один,два,три");',
'Опис функції explode мови PHP', 'explode, рядки, масив, php', UNIX_TIMESTAMP('2026-11-22 09:05:00')),

(2, 'Функція base_convert', 'Функція base_convert конвертує число між різними базами.',
'Функція base_convert конвертує число між різними базами.

Повертає рядок, що містить число number, представлене в базі tobase. Ваза, в якій знаходиться число, специфікується в frombase. І frombase, і tobase повинні бути в діапазоні від 2 до 36 включно. Цифри в числах з базою вище 10 будуть представлені буквами: a означає 10, b означає 11 і z означає 35.

Приклад: echo base_convert("ff", 16, 10); // 255',
'Опис функції base_convert мови PHP', 'base_convert, системи числення, php', UNIX_TIMESTAMP('2026-11-23 15:40:00')),

(2, 'Функція abs', 'Функція abs повертає модуль (абсолютне значення) числа.',
'Функція abs повертає абсолютне значення числа.

Якщо аргумент number є числом типу float, повертається значення типу float, інакше - типу int.

Приклад: echo abs(-7); // 7',
'Опис функції abs мови PHP', 'abs, модуль, математика, php', UNIX_TIMESTAMP('2026-11-24 11:00:00')),

(2, 'Функція round', 'Функція round виконує округлення дробового числа до заданої кількості знаків.',
'Функція round округлює дробове число до заданої кількості знаків після коми.

Другий аргумент precision задає кількість знаків після коми (за замовчуванням 0). Третій аргумент mode визначає спосіб округлення половини (PHP_ROUND_HALF_UP, PHP_ROUND_HALF_DOWN тощо).

Приклад: echo round(3.14159, 2); // 3.14',
'Опис функції round мови PHP', 'round, округлення, математика, php', UNIX_TIMESTAMP('2026-11-25 17:25:00')),

(3, 'Функція array_merge', 'Функція array_merge об''єднує два або більше масивів в один.',
'Функція array_merge об''єднує два або більше масивів в один.

Значення одного масиву приєднуються до кінця попереднього. Якщо масиви мають однакові рядкові ключі, значення останнього масиву перезаписують попередні. Для числових ключів значення не перезаписуються, а додаються в кінець.

Приклад: $result = array_merge($arr1, $arr2);',
'Опис функції array_merge мови PHP', 'array_merge, масиви, php', UNIX_TIMESTAMP('2026-11-26 08:10:00')),

(3, 'Функція in_array', 'Функція in_array перевіряє наявність значення в масиві.',
'Функція in_array перевіряє, чи присутнє задане значення в масиві.

Пошук здійснюється за значеннями масиву. Третій необов''язковий аргумент strict вимагає збігу також за типом даних.

Приклад: if (in_array("яблуко", $fruits)) echo "Знайдено";',
'Опис функції in_array мови PHP', 'in_array, масиви, пошук, php', UNIX_TIMESTAMP('2026-11-26 14:45:00')),

(3, 'Функція sort', 'Функція sort сортує масив за зростанням.',
'Функція sort сортує масив за зростанням.

Після сортування ключі масиву переозначуються з нуля. Другим аргументом можна задати прапорці сортування (SORT_REGULAR, SORT_NUMERIC, SORT_STRING тощо).

Приклад: sort($numbers);',
'Опис функції sort мови PHP', 'sort, масиви, сортування, php', UNIX_TIMESTAMP('2026-11-26 19:30:00'));

INSERT INTO q_menu (name, link) VALUES
('Головна сторінка', '.'),
('Стрічкові функції PHP', '?view=section&id=1'),
('Математичні функції PHP', '?view=section&id=2'),
('Функції роботи з масивами', '?view=section&id=3');

INSERT INTO q_users (login, password, verification_code, regdate) VALUES
('admin', @admin_hash, @vercode, UNIX_TIMESTAMP()),
('user1', @user1_hash, @vercode, UNIX_TIMESTAMP('2026-11-01 10:00:00'));
